<?php

namespace Tests;

use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * An entry of two hours that ends now, with its own client, project and task.
     */
    protected function entryFor(User $user, array $attributes = []): TimeEntry
    {
        $client = Client::factory()->create();

        return TimeEntry::create([
            'user_id' => $user->id,
            'client_id' => $client->id,
            'project_id' => Project::factory()->create(['client_id' => $client->id])->id,
            'work_type_id' => WorkType::factory()->create()->id,
            'start' => now()->subHours(2),
            'end' => now(),
            ...$attributes,
        ])->fresh();
    }

    public function createLoggedUser()
    {
        $user = User::factory()->create(['is_admin' => 0, 'locale' => 'en']);

        auth()->guard('web')->logout();
        auth()->shouldUse('web');
        auth()->forgetGuards();
        $this->followingRedirects()->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        return $user;
    }

    public function createLoggedAdminUser()
    {
        $user = User::factory()->create(['is_admin' => 1]);

        auth()->guard('web')->logout();
        auth()->shouldUse('web');
        auth()->forgetGuards();
        $this->followingRedirects()->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();

        return $user;
    }
}
