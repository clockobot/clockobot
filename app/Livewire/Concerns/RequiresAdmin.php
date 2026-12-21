<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\Auth;

/**
 * Modals can be opened by any authenticated user through the browser console,
 * so the "admin" route middleware is not enough to protect them.
 */
trait RequiresAdmin
{
    public function bootRequiresAdmin(): void
    {
        abort_unless((bool) Auth::user()?->is_admin, 403);
    }
}
