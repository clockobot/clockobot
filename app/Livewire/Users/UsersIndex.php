<?php

namespace App\Livewire\Users;

use App\Livewire\Concerns\RequiresAdmin;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UsersIndex extends Component
{
    use RequiresAdmin, WithPagination;

    #[Url(except: '')]
    public string $query = '';

    #[On('refreshUsersList')]
    public function refresh(): void {}

    public function updatedQuery(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function users()
    {
        return User::when($this->query !== '', fn ($query) => $query->whereAny(['name', 'email'], 'like', '%'.$this->query.'%'))
            ->orderBy('name')
            ->paginate(15);
    }

    public function render()
    {
        return view('livewire.users.users-index');
    }
}
