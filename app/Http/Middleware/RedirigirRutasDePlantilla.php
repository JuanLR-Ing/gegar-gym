<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirigirRutasDePlantilla
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if ($request->routeIs(
            'register',
            'register.store',
            'password.request',
            'password.email',
            'password.reset',
            'password.update',
            'verification.*',
            'passkey.*',
            'well-known.passkeys',
            'user-password.update',
            'profile.edit',
            'profile.update',
            'profile.destroy'
        )) {
            return redirect()->route(
                Auth::check() ? 'gegar.inicio' : 'gegar.login'
            );
        }

        return $next($request);
    }
}
