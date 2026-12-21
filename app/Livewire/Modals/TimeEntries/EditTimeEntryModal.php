<?php

namespace App\Livewire\Modals\TimeEntries;

use App\Livewire\Concerns\HasTimeEntryForm;
use App\Models\TimeEntry;
use Illuminate\Support\Facades\Auth;
use LivewireUI\Modal\ModalComponent;

class EditTimeEntryModal extends ModalComponent
{
    use HasTimeEntryForm;

    public TimeEntry $timeEntry;

    public function mount($id): void
    {
        $this->timeEntry = TimeEntry::findOrFail($id);
        $this->authorizeEntry();
        $this->fillFrom($this->timeEntry);
    }

    public function save(): void
    {
        $this->authorizeEntry();
        $this->validate();

        $this->timeEntry->update([
            ...$this->attributes(),
            // Only admins can hand an entry over to somebody else.
            'user_id' => Auth::user()->is_admin && $this->user_id ? $this->user_id : $this->timeEntry->user_id,
        ]);

        $this->dispatch('timeEntriesUpdated');
        $this->dispatch('notify', ['type' => 'success', 'message' => __('notifications.time_entry_edit_success')]);
        $this->closeModal();
    }

    public function delete(): void
    {
        $this->dispatch('deleteTimeEntry', id: $this->timeEntry->id);
        $this->closeModal();
    }

    private function authorizeEntry(): void
    {
        abort_unless($this->timeEntry->canBeManagedBy(Auth::user()), 403);
    }

    public function render()
    {
        return view('livewire.modals.time-entries.time-entry-form', [
            'title' => __('ui.entry'),
            'canDelete' => true,
        ]);
    }
}
