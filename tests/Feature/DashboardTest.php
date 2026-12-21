<?php

namespace Tests\Feature;

use App\Livewire\Dashboard\Today;
use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('dashboard')]
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // A Wednesday, late enough for a full day of work.
        $this->travelTo('2026-03-11 16:00:00');
    }

    public function test_the_day_shows_the_entries_of_the_user(): void
    {
        $user = $this->createLoggedUser();
        $entry = $this->entryFor($user, ['description' => 'Wireframes', 'start' => '2026-03-11 09:00', 'end' => '2026-03-11 10:14']);
        $this->entryFor(User::factory()->create(), ['description' => 'Not mine']);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee(['Wireframes', '1 h 14', $entry->client->name, $entry->project->title])
            ->assertDontSee('Not mine');
    }

    public function test_holes_in_the_day_can_be_filled_in(): void
    {
        $user = $this->createLoggedUser();
        $this->entryFor($user, ['start' => '2026-03-11 08:00', 'end' => '2026-03-11 10:00']);
        $this->entryFor($user, ['start' => '2026-03-11 10:10', 'end' => '2026-03-11 11:00']);
        $this->entryFor($user, ['start' => '2026-03-11 13:00', 'end' => null]);

        $segments = Livewire::test(Today::class)->segments;

        // Ten minutes is a break, two hours is a hole.
        $this->assertSame([false, false, true, false], $segments->pluck('gap')->all());
        $this->assertSame(120, $segments[2]->minutes);
        $this->assertSame([0.0, 20.0], [$segments[0]->left, $segments[0]->width]);
    }

    public function test_the_timeline_stretches_with_the_day(): void
    {
        $user = $this->createLoggedUser();
        $this->assertSame([8, 18], Livewire::test(Today::class)->hours);

        $this->entryFor($user, ['start' => '2026-03-10 06:30', 'end' => '2026-03-10 07:00']);
        $this->entryFor($user, ['start' => '2026-03-10 22:00', 'end' => '2026-03-11 01:00']);
        $this->assertSame([6, 24], Livewire::test(Today::class, ['date' => '2026-03-10'])->hours);
    }

    public function test_another_day_can_be_opened(): void
    {
        $user = $this->createLoggedUser();
        $this->entryFor($user, ['description' => 'Yesterday', 'start' => '2026-03-10 09:00', 'end' => '2026-03-10 10:00']);
        $this->entryFor($user, ['start' => '2026-03-14 09:00', 'end' => '2026-03-14 10:00']);

        $test = Livewire::test(Today::class)->assertDontSee('Yesterday')->call('showDay', '2026-03-10')->assertSee('Yesterday');

        // The Saturday is listed because somebody worked, the Sunday is not.
        $this->assertCount(6, $test->weekDays);

        Livewire::test(Today::class, ['date' => 'nonsense'])->assertOk()->assertSet('isToday', true);
    }

    public function test_the_team_view_is_for_admins_only(): void
    {
        $member = User::factory()->create(['name' => 'Emma Rochat', 'is_admin' => 0]);
        $this->entryFor($member, ['start' => '2026-03-11 15:00', 'end' => null]);

        $this->createLoggedUser();
        Livewire::test(Today::class)->call('showView', 'team')->assertSet('isTeam', false)->assertDontSee('Emma Rochat');

        $this->createLoggedAdminUser();
        $test = Livewire::test(Today::class)->call('showView', 'team')->assertSet('isTeam', true)->assertSee('Emma Rochat');

        $row = $test->team->firstWhere('user.id', $member->id);
        $this->assertNotNull($row->running);
        $this->assertSame([60, 60], [$row->day, $row->week]);
    }

    public function test_budgets_list_the_projects_close_to_their_estimate(): void
    {
        $user = $this->createLoggedUser();
        $this->entryFor($user)->project->update(['title' => 'Over', 'hour_estimate' => 1]);
        $this->entryFor($user)->project->update(['title' => 'Close', 'hour_estimate' => 2.5]);
        $this->entryFor($user)->project->update(['title' => 'Early', 'hour_estimate' => 100]);

        $test = Livewire::test(Today::class)->dispatch('timeEntriesUpdated');

        $this->assertSame(['Over', 'Close'], $test->budgets->pluck('title')->all());
        $this->assertSame('1 h over, 2 h logged for 1 h', $test->budgets[0]->budgetSummary());
    }

    public function test_a_new_instance_lists_what_is_missing(): void
    {
        $this->createLoggedUser();
        $this->assertNull(Livewire::test(Today::class)->setup->client);

        $client = Client::factory()->create();
        $test = Livewire::test(Today::class);
        $this->assertSame($client->id, $test->setup->client->id);
        $this->assertNull($test->setup->project);

        Project::factory()->create(['client_id' => $client->id]);
        WorkType::factory()->create();
        $this->assertNull(Livewire::test(Today::class)->setup);
    }
}
