<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class VerifyEmailClient
{
    public function handle($request, Closure $next, $redirectToRoute = null)
    {
        $user = $request->user();
        if (
            $user->level == 16 &&
            $user->created_at->greaterThanOrEqualTo(Carbon::parse('2024-11-19')) &&
            $user instanceof MustVerifyEmail &&
            !$user->hasVerifiedEmail()
        ) {
            return $request->expectsJson()
                ? abort(403, 'Your email address is not verified.')
                : Redirect::route($redirectToRoute ?: 'verification.notice');
        }

        return $next($request);
    }
}
