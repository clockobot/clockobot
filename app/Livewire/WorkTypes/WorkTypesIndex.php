<?php

namespace App\Livewire\WorkTypes;

use App\Models\WorkType;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class WorkTypesIndex extends Component
{
    use WithPagination;

    public string $query = '';

    public string $work_type_title = '';

    public ?int $editing = null;

    public string $title = '';

    #[On('refreshWorkTypesList')]
    public function refresh(): void {}

    public function updatedQuery(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function work_types()
    {
        return WorkType::when($this->query !== '', fn ($query) => $query->where('title', 'like', '%'.$this->query.'%'))
            ->orderBy('title')
            ->paginate(15);
    }

    public function addWorkType(): void
    {
        $this->validateOnly('work_type_title');

        WorkType::create(['title' => $this->work_type_title]);

        $this->reset('work_type_title');
        $this->dispatch('refreshTimeTrigger');
        $this->dispatch('notify', ['type' => 'success', 'message' => __('notifications.work_type_add_success')]);
    }

    public function edit(int $id): void
    {
        $this->resetValidation();
        $this->editing = $id;
        $this->title = WorkType::findOrFail($id)->title;
    }

    public function save(): void
    {
        $this->validateOnly('title');

        WorkType::findOrFail($this->editing)->update(['title' => $this->title]);

        $this->reset('editing', 'title');
        $this->dispatch('refreshTimeTrigger');
        $this->dispatch('notify', ['type' => 'success', 'message' => __('notifications.work_type_edit_success')]);
    }

    public function rules(): array
    {
        return [
            'work_type_title' => 'required|string|max:120',
            'title' => 'required|string|max:120',
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => __('validation.title_required'),
            '*.max' => __('validation.title_max', ['max' => 120]),
        ];
    }

    public function render()
    {
        return view('livewire.work-types.work-types-index');
    }
}
