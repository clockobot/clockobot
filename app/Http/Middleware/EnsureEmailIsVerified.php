<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Does nothing unless APP_VERIFY_EMAIL is on.
 */
class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.verify_email') && ! $request->user()?->hasVerifiedEmail()) {
            abort_if($request->is('api/*'), 403, __('ui.verify_email_first'));

            return redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
