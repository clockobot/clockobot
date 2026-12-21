<?php

namespace Tests\Feature;

use App\Exports\ReportExport;
use App\Livewire\Modals\TimeEntries\EditTimeEntryModal;
use App\Livewire\Modals\Users\AddUserModal;
use App\Livewire\Modals\Users\DeleteUserModal;
use App\Livewire\Modals\Users\EditUserModal;
use App\Livewire\Utils\AvatarUpload;
use App\Livewire\Utils\TimeEntryActions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('security')]
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_registration_cannot_create_an_admin(): void
    {
        User::factory()->create();

        $this->postJson('/api/register', [
            'name' => 'Eve', 'email' => 'eve@example.com', 'password' => 'long-secret', 'c_password' => 'long-secret', 'is_admin' => 1,
        ])->assertOk();

        $user = User::where('email', 'eve@example.com')->first();
        $this->assertFalse((bool) $user->is_admin);
        $this->postJson('/api/login', ['email' => 'eve@example.com', 'password' => 'long-secret'])->assertOk();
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
            'name' => 'Eve', 'email' => 'eve@example.com', 'password' => 'long-secret', 'c_password' => 'long-secret',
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
        Livewire::test(TimeEntryActions::class)->call('delete', $entry->id)->assertForbidden();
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
            ->call('save')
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

    public function test_api_entries_always_belong_to_the_caller_unless_admin(): void
    {
        $other = User::factory()->create(['is_admin' => 0]);
        $running = $this->entryFor($other, ['end' => null, 'description' => 'Private']);
        $payload = [...$running->only(['client_id', 'project_id', 'work_type_id']), 'start' => '2026-03-11 09:00', 'end' => '2026-03-11 10:00', 'user_id' => $other->id];

        $user = $this->createLoggedUser();
        $this->postJson('/api/time-entries/init', $payload)->assertOk()->assertDontSee('Private')->assertJsonPath('success.user_id', $user->id);
        $this->postJson('/api/time-entries/create', $payload)->assertOk()->assertJsonPath('success.user_id', $user->id);

        $this->createLoggedAdminUser();
        $this->postJson('/api/time-entries/create', $payload)->assertOk()->assertJsonPath('success.user_id', $other->id);
    }

    public function test_api_totals_and_exports_leave_out_the_hours_of_others(): void
    {
        Excel::fake();
        $other = $this->entryFor(User::factory()->create());
        $mine = $this->entryFor($this->createLoggedUser());

        $this->assertEquals(2, $this->getJson('/api/dashboard/hours')->json('success.weekly_count'));

        $this->travelTo('2026-03-11 10:00:00');
        Str::createRandomStringsUsing(fn () => 'random');
        $this->postJson('/api/reporting/export', ['data' => json_encode([['id' => $other->id], ['id' => $mine->id]])])->assertOk();
        Str::createRandomStringsNormally();

        Excel::assertStored('exports/report-2026-03-11_10-00-00-random.xlsx', 'local', fn ($export) => $export->data->pluck('id')->all() === [$mine->id]);
    }

    public function test_api_hides_the_details_of_other_users(): void
    {
        $other = User::factory()->create(['email' => 'private@example.com']);

        $user = $this->createLoggedUser();
        $this->getJson('/api/users/list')->assertOk()->assertSee($user->email)->assertSee($other->name)->assertDontSee('private@example.com');
        $this->getJson("/api/users/{$other->id}")->assertOk()->assertDontSee('private@example.com');

        $this->createLoggedAdminUser();
        $this->getJson('/api/users/list')->assertSee('private@example.com');
    }

    public function test_api_login_is_rate_limited(): void
    {
        foreach (range(1, 10) as $attempt) {
            $this->postJson('/api/login', ['email' => 'a@example.com', 'password' => 'wrong'])->assertUnauthorized();
        }

        $this->postJson('/api/login', ['email' => 'a@example.com', 'password' => 'wrong'])->assertTooManyRequests();
    }

    public function test_api_follows_the_email_verification_setting(): void
    {
        config(['app.verify_email' => true]);
        $user = User::factory()->create();

        $this->actingAs($user)->postJson("/api/users/{$user->id}", ['name' => 'New', 'email' => 'new@example.com'])->assertOk();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->actingAs($user->fresh())->getJson('/api/clients/list')->assertForbidden();
    }

    public function test_a_new_password_revokes_api_tokens(): void
    {
        $user = User::factory()->create();
        $user->createToken('api-token');

        $user->update(['name' => 'Same tokens']);
        $this->assertSame(1, $user->tokens()->count());

        $user->update(['password' => 'something-else']);
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_avatars_cannot_be_svg_files(): void
    {
        $user = $this->createLoggedUser();
        $file = UploadedFile::fake()->createWithContent('avatar.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        Livewire::test(AvatarUpload::class, ['user' => $user])->set('photo', $file)->assertHasErrors('photo');
        $this->assertNull($user->fresh()->avatar);
    }

    public function test_formulas_stay_plain_text_in_exports(): void
    {
        $entry = $this->entryFor($this->createLoggedUser(), ['description' => '=1+1', 'billable' => true]);

        $file = tempnam(sys_get_temp_dir(), 'report');
        file_put_contents($file, Excel::raw(new ReportExport(collect([$entry])), \Maatwebsite\Excel\Excel::XLSX));
        $sheet = IOFactory::createReader('Xlsx')->load($file)->getActiveSheet();
        unlink($file);

        $cell = collect($sheet->getCoordinates())->map(fn ($at) => $sheet->getCell($at))->first(fn ($cell) => $cell->getValue() === '=1+1');
        $this->assertSame('s', $cell?->getDataType());
    }
}
