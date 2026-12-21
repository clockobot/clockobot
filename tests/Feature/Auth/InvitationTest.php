<?php

namespace Tests\Feature\Auth;

use App\Livewire\Modals\Users\AddUserModal;
use App\Models\User;
use App\Notifications\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('auth')]
class InvitationTest extends TestCase
{
    use RefreshDatabase;

    private function invite(): array
    {
        Notification::fake();
        $host = $this->createLoggedAdminUser();
        Livewire::test(AddUserModal::class)
            ->set(['name' => 'Emma', 'email' => 'emma@example.com', 'locale' => 'fr'])
            ->call('addUser')
            ->assertHasNoErrors();
        $this->post('/logout');

        $user = User::where('email', 'emma@example.com')->sole();
        $invitation = Notification::sent($user, Invitation::class)->sole();

        return [$user, $invitation, $host];
    }

    private function accept(User $user, string $token, string $url = '/invitation')
    {
        return $this->post($url, [
            'token' => $token, 'email' => $user->email, 'password' => 'new-password', 'password_confirmation' => 'new-password',
        ]);
    }

    public function test_an_invitation_lasts_seven_days(): void
    {
        [$user, $invitation, $host] = $this->invite();

        $mail = $invitation->toMail($user);
        $this->assertStringContainsString($host->name, $mail->subject);
        $this->assertStringContainsString('7', $mail->viewData['note']);
        $this->get($mail->viewData['url'])->assertOk()->assertSee('emma@example.com');

        $this->travel(6)->days();
        $this->accept($user, $invitation->token)->assertSessionHasNoErrors()->assertRedirect('/login');

        $user->refresh();
        $this->assertTrue(Hash::check('new-password', $user->password));
        $this->assertTrue($user->hasVerifiedEmail());
    }

    public function test_an_expired_invitation_is_refused(): void
    {
        [$user, $invitation] = $this->invite();

        $this->travel(8)->days();
        $this->accept($user, $invitation->token)->assertSessionHasErrors('email');
    }

    public function test_an_invitation_cannot_be_used_as_a_password_reset(): void
    {
        [$user, $invitation] = $this->invite();

        $this->accept($user, $invitation->token, '/reset-password')->assertSessionHasErrors('email');
    }
}
