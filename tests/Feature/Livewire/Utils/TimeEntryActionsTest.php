<?php

namespace Tests\Feature\Livewire\Utils;

use App\Livewire\Utils\TimeEntryActions;
use App\Models\TimeEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('time_entries')]
class TimeEntryActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_deleted_entry_can_be_restored_once(): void
    {
        $entry = $this->entryFor($this->createLoggedUser(), ['description' => 'Precious']);

        $test = Livewire::test(TimeEntryActions::class)
            ->dispatch('deleteTimeEntry', id: $entry->id)
            ->assertDispatched('timeEntriesUpdated')
            ->assertDispatched('notify');
        $this->assertModelMissing($entry);

        $test->dispatch('restoreTimeEntry', id: $entry->id)->assertDispatched('timeEntriesUpdated');
        $this->assertSame($entry->getAttributes(), $entry->fresh()->getAttributes());

        $test->dispatch('restoreTimeEntry', id: $entry->id);
        $this->assertSame(1, TimeEntry::count());
    }

    public function test_nothing_is_restored_for_an_entry_deleted_by_somebody_else(): void
    {
        $this->createLoggedUser();

        Livewire::test(TimeEntryActions::class)->dispatch('restoreTimeEntry', id: 42);

        $this->assertSame(0, TimeEntry::count());
    }
}
