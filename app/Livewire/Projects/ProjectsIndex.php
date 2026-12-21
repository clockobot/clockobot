<?php

namespace App\Livewire\Projects;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectsIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $query = '';

    #[Url(except: '')]
    public string $client_id = '';

    #[Url(except: 'title')]
    public string $sort = 'title';

    #[On('refreshProjectsList')]
    #[On('timeEntriesUpdated')]
    public function refresh(): void {}

    public function updated(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function clients(): Collection
    {
        return Client::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function projects()
    {
        return Project::with(['client', 'time_entries:id,project_id,start,end'])
            ->when($this->query !== '', fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('title', 'like', '%'.$this->query.'%')
                    ->orWhereHas('client', fn ($query) => $query->where('name', 'like', '%'.$this->query.'%'))
            ))
            ->when($this->client_id !== '', fn ($query) => $query->where('client_id', (int) $this->client_id))
            // Projects without a deadline come last.
            ->when($this->sort === 'deadline', fn ($query) => $query->orderByRaw('deadline IS NULL')->orderBy('deadline'))
            ->orderBy('title')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.projects.projects-index');
    }
}
