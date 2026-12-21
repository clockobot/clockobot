<?php

namespace Tests\Feature;

use App\Livewire\Modals\TimeEntries\DeleteTimeEntryModal;
use App\Livewire\Modals\TimeEntries\EditTimeEntryModal;
use App\Livewire\Modals\Users\AddUserModal;
use App\Livewire\Modals\Users\DeleteUserModal;
use App\Livewire\Modals\Users\EditUserModal;
use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('security')]
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function entryFor(User $user, array $attributes = []): TimeEntry
    {
        $client = Client::factory()->create();

        return TimeEntry::create(array_merge([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'project_id' => Project::factory()->create(['client_id' => $client->id])->id,
            'work_type_id' => WorkType::factory()->create()->id,
            'start' => now()->subHours(2),
            'end' => now(),
        ], $attributes));
    }

    public function test_api_registration_cannot_create_an_admin(): void
    {
        User::factory()->create();

        $this->postJson('/api/register', [
            'name' => 'Eve', 'email' => 'eve@example.com', 'password' => 'secret', 'c_password' => 'secret', 'is_admin' => 1,
        ])->assertOk();

        $user = User::where('email', 'eve@example.com')->first();
        $this->assertFalse((bool) $user->is_admin);
        $this->postJson('/api/login', ['email' => 'eve@example.com', 'password' => 'secret'])->assertOk();
    }

    public function test_only_the_first_registered_account_is_an_admin(): void
    {
        foreach (['first', 'second'] as $name) {
            $this->post('/register', [
                'name' => $name, 'email' => $name.'@example.com', 'password' => 'password', 'password_confirmation' => 'password',
            ])->assertRedirect('/dashboard');
            $this->post('/logout');
        }

        $this->assertTrue(User::where('name', 'first')->first()->is_admin);
        $this->assertFalse(User::where('name', 'second')->first()->is_admin);
    }

    public function test_api_registration_follows_the_registration_setting(): void
    {
        config(['app.allow_registration' => false]);

        $this->postJson('/api/register', [
            'name' => 'Eve', 'email' => 'eve@example.com', 'password' => 'secret', 'c_password' => 'secret',
        ])->assertNotFound();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_exports_route_needs_a_signature_and_refuses_path_traversal(): void
    {
        $this->get('/storage/exports/report.xlsx')->assertForbidden();
        $this->get('/storage/exports/..%2f..%2f..%2f.env')->assertNotFound();

        $url = URL::temporarySignedRoute('exports.download', now()->addMinute(), ['filename' => 'missing.xlsx']);
        $this->get($url)->assertNotFound();
    }

    public function test_user_modals_are_reserved_to_admins(): void
    {
        $user = $this->createLoggedUser();

        Livewire::test(AddUserModal::class)->assertForbidden();
        Livewire::test(EditUserModal::class, ['id' => $user->id])->assertForbidden();
        Livewire::test(DeleteUserModal::class, ['id' => $user->id])->assertForbidden();
    }

    public function test_users_cannot_change_someone_elses_entry(): void
    {
        $owner = User::factory()->create(['is_admin' => 0]);
        $entry = $this->entryFor($owner);
        $this->createLoggedUser();

        Livewire::test(EditTimeEntryModal::class, ['id' => $entry->id])->assertForbidden();
        Livewire::test(DeleteTimeEntryModal::class, ['id' => $entry->id])->assertForbidden();
        $this->postJson("/api/time-entries/{$entry->id}/update", [])->assertForbidden();
        $this->postJson("/api/time-entries/{$entry->id}/delete")->assertForbidden();

        $this->assertModelExists($entry);
    }

    public function test_an_admin_edit_keeps_the_owner_of_the_entry(): void
    {
        $owner = User::factory()->create(['is_admin' => 0]);
        $entry = $this->entryFor($owner)->fresh();
        $this->createLoggedAdminUser();

        Livewire::test(EditTimeEntryModal::class, ['id' => $entry->id])
            ->set('description', 'Checked')
            ->call('editManualTimeEntry')
            ->assertHasNoErrors();

        $this->assertSame($owner->id, $entry->fresh()->user_id);
        $this->assertSame('Checked', $entry->fresh()->description);
    }

    public function test_api_users_can_only_update_themselves_unless_admin(): void
    {
        $other = User::factory()->create(['is_admin' => 0]);
        $payload = ['name' => 'New name', 'email' => 'new@example.com'];

        $this->createLoggedUser();
        $this->postJson("/api/users/{$other->id}", $payload)->assertForbidden();
    }

    public function test_entry_links_are_escaped_on_the_dashboard(): void
    {
        $user = $this->createLoggedUser();
        $this->entryFor($user, ['link' => '"><script>alert(1)</script>']);

        $this->get('/dashboard')->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }
}
