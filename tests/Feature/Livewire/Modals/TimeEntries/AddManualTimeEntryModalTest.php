<?php

namespace Tests\Feature\Livewire\Modals\TimeEntries;

use App\Livewire\Modals\TimeEntries\AddManualTimeEntryModal;
use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('time_entries')]
class AddManualTimeEntryModalTest extends TestCase
{
    use RefreshDatabase;

    private Project $project;

    private WorkType $workType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->project = Project::factory()->create(['client_id' => Client::factory()->create()->id]);
        $this->workType = WorkType::factory()->create();
    }

    public function test_an_entry_can_be_added_and_the_client_follows_the_project(): void
    {
        $user = $this->createLoggedUser();

        Livewire::test(AddManualTimeEntryModal::class, ['date' => '2026-03-11', 'start' => '10:00', 'end' => '11:30'])
            ->assertSet('duration', '1 h 30')
            ->set('project_id', $this->project->id)
            ->set('work_type_id', $this->workType->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('timeEntriesUpdated')
            ->assertDispatched('notify');

        $entry = TimeEntry::sole();
        $this->assertSame([$user->id, $this->project->client_id], [$entry->user_id, $entry->client_id]);
        $this->assertSame('2026-03-11 10:00 11:30', $entry->start->format('Y-m-d H:i').$entry->end->format(' H:i'));
    }

    public function test_an_end_before_the_start_means_the_next_day(): void
    {
        $this->createLoggedUser();

        Livewire::test(AddManualTimeEntryModal::class, ['date' => '2026-03-11', 'start' => '22:00', 'end' => '23:00'])
            ->set('end_time', '01:00')
            ->assertSet('duration', '3 h 00')
            ->set('project_id', $this->project->id)
            ->set('work_type_id', $this->workType->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('2026-03-12 01:00', TimeEntry::sole()->end->format('Y-m-d H:i'));
    }

    public function test_missing_or_wrong_values_are_refused(): void
    {
        $this->createLoggedUser();

        Livewire::test(AddManualTimeEntryModal::class)
            ->set('date', '')
            ->assertSet('duration', null)
            ->set('start_time', '10:00')
            ->set('end_time', '10:00')
            ->set('link', 'javascript:alert(1)')
            ->call('save')
            ->assertHasErrors(['date', 'end_time' => 'different', 'project_id', 'work_type_id', 'link']);
    }

    public function test_only_admins_can_log_time_for_somebody_else(): void
    {
        $other = User::factory()->create();

        foreach ([$this->createLoggedUser(...), $this->createLoggedAdminUser(...)] as $login) {
            $login();
            Livewire::test(AddManualTimeEntryModal::class, ['start' => '10:00', 'end' => '11:00'])
                ->set('user_id', $other->id)
                ->set('project_id', $this->project->id)
                ->set('work_type_id', $this->workType->id)
                ->call('save')
                ->assertHasNoErrors();
        }

        $this->assertCount(1, TimeEntry::where('user_id', $other->id)->get());
    }
}
