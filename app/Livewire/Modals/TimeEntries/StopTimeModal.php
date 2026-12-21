<?php

namespace App\Livewire\Modals\TimeEntries;

use App\Livewire\Concerns\HasTimeEntryForm;
use App\Models\TimeEntry;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use LivewireUI\Modal\ModalComponent;

/**
 * Shown when the running timer still misses something, or was left on for hours.
 */
class StopTimeModal extends ModalComponent
{
    use HasTimeEntryForm;

    #[Locked]
    public ?int $entryId = null;

    public function mount(): void
    {
        $entry = $this->runningEntry();

        // Already stopped in another tab or on another device.
        if (is_null($entry)) {
            $this->dispatch('timeEntriesUpdated');
            $this->closeModal();

            return;
        }

        $this->entryId = $entry->id;
        $this->fillFrom($entry);
    }

    public function save(): void
    {
        $this->validate();

        $this->runningEntry()?->update($this->attributes());

        $this->dispatch('timeEntriesUpdated');
        $this->dispatch('notify', ['type' => 'success', 'message' => __('notifications.time_entry_add_success')]);
        $this->closeModal();
    }

    public function delete(): void
    {
        $this->dispatch('deleteTimeEntry', id: $this->entryId);
        $this->closeModal();
    }

    private function runningEntry(): ?TimeEntry
    {
        return TimeEntry::where('user_id', Auth::id())->whereNull('end')->first();
    }

    public function render()
    {
        return view('livewire.modals.time-entries.time-entry-form', [
            'title' => __('ui.stop_timer'),
            'canDelete' => true,
        ]);
    }
}
