<?php

namespace App\Livewire\Modals\TimeEntries;

use App\Livewire\Concerns\HasTimeEntryForm;
use App\Models\TimeEntry;
use Illuminate\Support\Facades\Auth;
use LivewireUI\Modal\ModalComponent;

class AddManualTimeEntryModal extends ModalComponent
{
    use HasTimeEntryForm;

    /**
     * Opened from a hole in the timeline, the times are already filled in.
     */
    public function mount(?string $date = null, ?string $start = null, ?string $end = null): void
    {
        $this->date = $date ?? now()->toDateString();
        $this->start_time = $start ?? now()->subHour()->format('H:i');
        $this->end_time = $end ?? now()->format('H:i');
        $this->days = $this->end_time < $this->start_time ? 1 : 0;
        $this->user_id = Auth::id();
    }

    public function save(): void
    {
        $this->validate();

        TimeEntry::create([...$this->attributes(), 'user_id' => $this->owner()]);

        $this->dispatch('timeEntriesUpdated');
        $this->dispatch('notify', ['type' => 'success', 'message' => __('notifications.time_entry_add_success')]);
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.modals.time-entries.time-entry-form', ['title' => __('timer.add_time_entries')]);
    }
}
