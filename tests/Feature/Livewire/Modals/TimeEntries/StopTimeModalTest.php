<?php

namespace Tests\Feature\Livewire\Modals\TimeEntries;

use App\Livewire\Modals\TimeEntries\StopTimeModal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('time_entries')]
class StopTimeModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_running_entry_can_be_completed_and_stopped(): void
    {
        $this->travelTo('2026-03-11 18:20:00');
        $entry = $this->entryFor($this->createLoggedUser(), ['start' => now()->subHours(10), 'end' => null]);

        Livewire::test(StopTimeModal::class)
            ->assertSet('start_time', '08:20')
            ->assertSet('end_time', '18:20')
            ->set('end_time', '12:00')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('timeEntriesUpdated')
            ->assertDispatched('notify');

        $this->assertSame('2026-03-11 12:00', $entry->fresh()->end->format('Y-m-d H:i'));
    }

    public function test_the_running_entry_can_be_dropped(): void
    {
        $entry = $this->entryFor($this->createLoggedUser(), ['end' => null]);

        Livewire::test(StopTimeModal::class)->call('delete')->assertDispatched('deleteTimeEntry', id: $entry->id);
    }

    public function test_it_closes_when_the_timer_was_stopped_elsewhere(): void
    {
        $this->createLoggedUser();

        Livewire::test(StopTimeModal::class)
            ->assertOk()
            ->assertDispatched('timeEntriesUpdated')
            ->assertDispatched('closeModal');
    }
}
