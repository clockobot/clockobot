<?php

namespace App\Livewire\Utils;

use App\Models\TimeEntry;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Lives in the layout: deleting an entry is immediate, with a way back.
 */
class TimeEntryActions extends Component
{
    private const SESSION_KEY = 'deleted_time_entries';

    #[On('deleteTimeEntry')]
    public function delete(int $id): void
    {
        $entry = TimeEntry::findOrFail($id);

        abort_unless($entry->canBeManagedBy(Auth::user()), 403);

        // Kept in the session, so nobody can forge what gets restored.
        session()->put(self::SESSION_KEY.'.'.$id, $entry->getRawOriginal());
        $entry->delete();

        $this->dispatch('timeEntriesUpdated');
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => __('ui.entry_deleted'),
            'action' => ['label' => __('timer.cancel'), 'event' => 'restoreTimeEntry', 'params' => ['id' => $id]],
        ]);
    }

    #[On('restoreTimeEntry')]
    public function restore(int $id): void
    {
        $attributes = session()->pull(self::SESSION_KEY.'.'.$id);

        if ($attributes) {
            (new TimeEntry)->setRawAttributes($attributes)->save();
        }

        $this->dispatch('timeEntriesUpdated');
    }

    public function render()
    {
        return '<div class="hidden"></div>';
    }
}
