<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
public function register(): void
{
    $this->app->instance(
        \Laravel\Fortify\Contracts\LogoutResponse::class,
        new class implements \Laravel\Fortify\Contracts\LogoutResponse {
            public function toResponse($request)
            {
                return redirect('/gegar-login');
            }
        }
    );
}

    /**
     * Bootstrap any application services.
     */

public function boot(): void
{
    $this->configureActions();
    $this->configureViews();
    $this->configureRateLimiting();

    Fortify::authenticateUsing(function (Request $request) {

        $username = $request->input('username');
        $password = $request->input('password');

        if (preg_match('/\s/u', $username)) {
            throw ValidationException::withMessages([
                'username' => 'El nombre de usuario no puede contener espacios.',
            ]);
        }

        if (! preg_match('/\A[A-Za-z0-9]+\z/', $username)) {
            throw ValidationException::withMessages([
                'username' => 'El nombre de usuario solo puede contener letras y números.',
            ]);
        }

        if (strlen($username) < 4 || strlen($username) > 30) {
            throw ValidationException::withMessages([
                'username' => 'El nombre de usuario debe tener entre 4 y 30 caracteres.',
            ]);
        }

        $user = User::where('username', $username)->first();

        if (
            $user === null ||
            $user->username !== $username ||
            $user->username !== 'Camila' ||
            ! Hash::check($password, $user->password)
        ) {
            return null;
        }

        return $user;
    });
}


    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::createUsersUsing(CreateNewUser::class);
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
    Fortify::loginView(fn () => redirect()->route('gegar.login'));

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/reset-password', [
            'email' => $request->email,
            'token' => $request->route('token'),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/forgot-password', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/verify-email', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::registerView(fn () => Inertia::render('auth/register', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));

        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/two-factor-challenge'));

        Fortify::confirmPasswordView(fn () => Inertia::render('auth/confirm-password'));
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('passkeys', function (Request $request) {
            return Limit::perMinute(10)->by(
                ($request->input('credential.id') ?: $request->session()->getId()).'|'.$request->ip(),
            );
        });
    }
}
