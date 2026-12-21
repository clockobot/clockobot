<?php

namespace Tests\Feature\Livewire\TimeEntries;

use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Maatwebsite\Excel\Facades\Excel;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

class TimeEntriesIndexTest extends TestCase
{
    use RefreshDatabase;

    #[Group('time_entries')]
    public function test_that_it_renders_time_entries_index_component(): void
    {
        $user = $this->createLoggedUser();
        $client = Client::factory()->create();
        $project = Project::factory()->create(['client_id' => $client->id]);
        $workType = WorkType::factory()->create();
        $timeEntry = TimeEntry::factory()->create([
            'client_id' => $client->id,
            'project_id' => $project->id,
            'end' => now(),
            'work_type_id' => $workType->id,
            'user_id' => $user->id,
        ]);

        Livewire::test('time-entries.time-entries-index')
            ->assertSee($timeEntry->id)
            ->assertSee($client->name)
            ->assertSee($project->name)
            ->assertSee($workType->name);
    }

    #[Group('time_entries')]
    public function test_that_it_paginates_time_entries_correctly(): void
    {
        $user = $this->createLoggedUser();
        $client = Client::factory()->create();
        $project = Project::factory()->create(['client_id' => $client->id]);
        $workType = WorkType::factory()->create();

        TimeEntry::factory()->count(20)->create([
            'client_id' => $client->id,
            'project_id' => $project->id,
            'end' => now(),
            'work_type_id' => $workType->id,
            'user_id' => $user->id,
        ]);

        Livewire::test('time-entries.time-entries-index')
            ->assertSee($client->name)
            ->assertSee($project->name)
            ->assertSee($workType->name)
            ->assertCount('time_entries', 15)
            ->call('nextPage')
            ->assertSee($client->name)
            ->assertSee($project->name)
            ->assertSee($workType->name);
    }

    #[Group('time_entries')]
    public function test_that_it_refreshes_time_entries_list_when_event_dispatched(): void
    {
        $user = $this->createLoggedUser();
        $client = Client::factory()->create();
        $project = Project::factory()->create(['client_id' => $client->id]);
        $workType = WorkType::factory()->create();
        $timeEntry = TimeEntry::factory()->create([
            'client_id' => $client->id,
            'project_id' => $project->id,
            'end' => now(),
            'work_type_id' => $workType->id,
            'user_id' => $user->id,
        ]);

        Livewire::test('time-entries.time-entries-index')
            ->assertSee($timeEntry->id)
            ->dispatch('timeEntriesUpdated')
            ->assertSee($timeEntry->id);
    }

    #[Group('time_entries')]
    public function test_filters_narrow_the_list(): void
    {
        $this->travelTo('2026-03-11 16:00:00');
        $user = $this->createLoggedAdminUser();
        $entry = $this->entryFor($user, ['description' => 'Wireframes', 'billable' => true]);
        $this->entryFor($user, ['start' => '2026-03-03 09:00', 'end' => '2026-03-03 10:00', 'billable' => false]);
        $this->entryFor($user, ['start' => '2026-02-20 09:00', 'end' => '2026-02-20 10:00', 'billable' => false]);
        $this->entryFor(User::factory()->create());

        $count = fn (array $filters) => Livewire::test('time-entries.time-entries-index')->set($filters)->time_entries->total();

        $this->assertSame(3, $count([]));
        $this->assertSame(4, $count(['user_id' => '']));
        $this->assertSame([1, 1, 2, 1], array_map(fn ($period) => $count(['period' => $period]), ['week', 'last_week', 'month', 'last_month']));
        $this->assertSame(1, $count(['query' => 'wire']));
        $this->assertSame(1, $count(['project_id' => (string) $entry->project_id]));
        $this->assertSame(2, $count(['billable' => '0']));

        Livewire::test('time-entries.time-entries-index')
            ->set('query', 'nothing like this')
            ->assertSet('isFiltered', true)
            ->assertCount('time_entries', 0)
            ->call('resetFilters')
            ->assertSet('isFiltered', false)
            ->assertCount('time_entries', 3);
    }

    #[Group('time_entries')]
    public function test_totals_follow_the_filters_and_split_billable_hours(): void
    {
        $user = $this->createLoggedUser();
        $this->entryFor($user, ['start' => '2026-03-03 09:00', 'end' => '2026-03-03 10:00', 'billable' => true]);
        $this->entryFor($user, ['start' => '2026-03-03 11:00', 'end' => '2026-03-03 11:30', 'billable' => false]);
        $this->entryFor(User::factory()->create(), ['start' => '2026-03-03 09:00', 'end' => '2026-03-03 11:00']);

        $totals = fn (array $filters) => (array) Livewire::test('time-entries.time-entries-index')->set($filters)->totals;

        $this->assertSame(['total' => 90, 'billable' => 60, 'free' => 30], $totals([]));
        $this->assertSame(['total' => 30, 'billable' => 0, 'free' => 30], $totals(['billable' => '0']));
        $this->assertSame(['total' => 90, 'billable' => 60, 'free' => 30], $totals(['user_id' => '']));

        Livewire::test('time-entries.time-entries-index')->assertSee('1 h 30')->assertSee('67%');
    }

    #[Group('time_entries')]
    public function test_users_cannot_list_or_export_the_hours_of_others(): void
    {
        Excel::fake();
        $other = User::factory()->create();
        $this->entryFor($other);
        $this->entryFor($this->createLoggedUser());

        Livewire::test('time-entries.time-entries-index')
            ->set('user_id', '')
            ->assertCount('time_entries', 1)
            ->set('user_id', (string) $other->id)
            ->assertCount('time_entries', 0)
            ->call('export');

        Excel::assertDownloaded('report.xlsx', fn ($export) => $export->view()->getData()['time_entries']->isEmpty());
    }
}
