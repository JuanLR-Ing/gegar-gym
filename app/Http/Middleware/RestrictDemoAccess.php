<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RestrictDemoAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->username !== 'Camila') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('gegar.login');
        }

        if ($request->routeIs(
            'register',
            'register.store',
            'password.request',
            'password.email',
            'password.reset',
            'password.update',
            'passkey.*',
            'well-known.passkeys',
            'user-password.update',
            'profile.destroy'
        )) {
            return redirect()->route(
                Auth::check() ? 'gegar.inicio' : 'gegar.login'
            );
        }

        return $next($request);
    }
}
