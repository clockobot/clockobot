<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ClientsIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $query = '';

    #[On('refreshClientsList')]
    public function refresh(): void {}

    public function updatedQuery(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function clients()
    {
        return Client::withCount('projects')
            ->when($this->query !== '', fn ($query) => $query->whereAny(['name', 'contact_name', 'contact_email'], 'like', '%'.$this->query.'%'))
            ->orderBy('name')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.clients.clients-index');
    }
}
