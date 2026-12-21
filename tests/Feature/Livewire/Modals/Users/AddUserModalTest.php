<?php

namespace Tests\Feature\Livewire\Modals\Users;

use App\Livewire\Modals\Users\AddUserModal;
use App\Models\User;
use App\Notifications\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

class AddUserModalTest extends TestCase
{
    use RefreshDatabase;

    #[Group('users')]
    public function test_it_can_add_a_new_user(): void
    {
        $this->createLoggedAdminUser();

        Livewire::test(AddUserModal::class)
            ->set('name', 'John Doe')
            ->set('email', 'john@example.com')
            ->set('locale', 'en')
            ->set('is_admin', true)
            ->call('addUser')
            ->assertHasNoErrors()
            ->assertDispatched('refreshUsersList')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'locale' => 'en',
            'is_admin' => true,
        ]);
    }

    #[Group('users')]
    public function test_that_it_validates_required_fields(): void
    {
        $this->createLoggedAdminUser();

        Livewire::test(AddUserModal::class)
            ->set('name', '')
            ->set('email', 'not-an-email')
            ->set('locale', '')
            ->set('is_admin', 'not-a-boolean')
            ->call('addUser')
            ->assertHasErrors([
                'name' => 'required',
                'email' => 'email',
                'locale' => 'required',
            ]);
    }

    #[Group('users')]
    public function test_that_it_sends_an_invitation_on_user_creation(): void
    {
        $this->createLoggedAdminUser();

        Notification::fake();

        Livewire::test(AddUserModal::class)
            ->set('name', 'John Doe')
            ->set('email', 'john@example.com')
            ->set('locale', 'en')
            ->set('is_admin', false)
            ->call('addUser')
            ->assertHasNoErrors()
            ->assertDispatched('refreshUsersList')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'is_admin' => false,
        ]);
        Notification::assertSentTo(User::where('email', 'john@example.com')->first(), Invitation::class);
    }

    #[Group('users')]
    public function test_that_it_handles_an_invitation_that_cannot_be_sent(): void
    {
        $this->createLoggedAdminUser();

        Password::shouldReceive('broker->sendResetLink')
            ->once()
            ->andReturn(Password::INVALID_USER);

        Livewire::test(AddUserModal::class)
            ->set('name', 'John Doe')
            ->set('email', 'john@example.com')
            ->set('locale', 'en')
            ->set('is_admin', false)
            ->call('addUser')
            ->assertHasNoErrors()
            ->assertDispatched('refreshUsersList')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
    }
}
