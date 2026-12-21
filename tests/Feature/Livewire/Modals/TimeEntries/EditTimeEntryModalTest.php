<?php

namespace Tests\Feature\Livewire\Modals\TimeEntries;

use App\Livewire\Modals\TimeEntries\EditTimeEntryModal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('time_entries')]
class EditTimeEntryModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_edit_their_entry(): void
    {
        $entry = $this->entryFor($this->createLoggedUser(), ['start' => '2026-03-11 22:00', 'end' => '2026-03-12 01:00']);

        Livewire::test(EditTimeEntryModal::class, ['id' => $entry->id])
            ->assertSet('days', 1)
            ->assertSet('duration', '3 h 00')
            ->set('description', 'Test 1')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('timeEntriesUpdated')
            ->assertDispatched('notify');

        $this->assertSame('Test 1', $entry->fresh()->description);
        $this->assertEquals($entry->end, $entry->fresh()->end);
    }

    public function test_deleting_is_left_to_the_layout_so_that_it_can_be_undone(): void
    {
        $entry = $this->entryFor($this->createLoggedUser());

        Livewire::test(EditTimeEntryModal::class, ['id' => $entry->id])
            ->call('delete')
            ->assertDispatched('deleteTimeEntry', id: $entry->id);
    }

    public function test_only_admins_can_hand_an_entry_over(): void
    {
        $other = User::factory()->create();
        $entry = $this->entryFor($user = $this->createLoggedUser());

        $edit = fn () => Livewire::test(EditTimeEntryModal::class, ['id' => $entry->id])->set('user_id', $other->id)->call('save')->assertHasNoErrors();

        $edit();
        $this->assertSame($user->id, $entry->fresh()->user_id);

        $this->createLoggedAdminUser();
        $edit();
        $this->assertSame($other->id, $entry->fresh()->user_id);
    }
}
