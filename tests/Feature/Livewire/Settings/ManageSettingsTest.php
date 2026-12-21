<?php

namespace Tests\Feature\Livewire\Settings;

use App\Livewire\Settings\ManageSettings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

class ManageSettingsTest extends TestCase
{
    use RefreshDatabase;

    #[Group('settings')]
    public function test_manage_settings_component(): void
    {
        $user = $this->createLoggedUser();

        Livewire::test(ManageSettings::class)
            ->assertHasNoErrors()
            ->assertSet('name', $user->name)
            ->assertSet('email', $user->email);
    }

    #[Group('settings')]
    public function test_users_can_edit_settings(): void
    {
        $this->createLoggedUser();

        Livewire::test(ManageSettings::class)
            ->set('name', 'Strangebots')
            ->set('email', 'hello@strangebots.ch')
            ->call('save')
            ->assertHasNoErrors();
    }

    #[Group('settings')]
    public function test_locale_change_redirects_to_referer()
    {
        $user = $this->createLoggedUser();

        Livewire::test(ManageSettings::class, ['user' => $user])
            ->set('name', 'Strangebots')
            ->set('email', 'hello@strangebots.ch')
            ->set('locale', 'fr') // default is "en" for createLoggedUser
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue($user->fresh()->locale === 'fr');
    }

    #[Group('settings')]
    public function test_users_can_change_their_password_and_stay_logged_in(): void
    {
        $user = $this->createLoggedUser();

        Livewire::test(ManageSettings::class)
            ->set('password', 'brand-new-password')
            ->call('save')
            ->assertHasErrors('current_password')
            ->set('current_password', 'wrong')
            ->call('save')
            ->assertHasErrors('current_password')
            ->set('current_password', 'password')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('password', '');

        $this->assertTrue(Hash::check('brand-new-password', $user->fresh()->password));
        $this->get('/settings')->assertOk();
    }

    #[Group('settings')]
    public function test_a_new_address_is_unique_and_confirmed_again_when_asked(): void
    {
        $user = $this->createLoggedUser();
        User::factory()->create(['email' => 'taken@example.com']);

        $test = Livewire::test(ManageSettings::class)->set('email', 'taken@example.com')->call('save')->assertHasErrors('email');

        config(['app.verify_email' => true]);
        $test->set('email', 'free@example.com')->call('save')->assertHasNoErrors();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
