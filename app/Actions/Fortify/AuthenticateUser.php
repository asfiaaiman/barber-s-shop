<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LoginResponse;

class AuthenticateUser
{
    /**
     * The guard implementation.
     *
     * @var \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected $guard;

    /**
     * Create a new controller instance.
     *
     * @param  \Illuminate\Contracts\Auth\StatefulGuard  $guard
     * @return void
     */
    public function __construct(StatefulGuard $guard)
    {
        $this->guard = $guard;
    }

    /**
     * Attempt to authenticate a user using the given credentials.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function authenticate($request)
    {
        $user = User::where('phone', $request->input(Fortify::username()))->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                Fortify::username() => [__('The provided credentials are incorrect.')],
            ]);
        }

        // Bypass two-factor authentication in local environment
        if (app()->environment('local') && $user->hasEnabledTwoFactorAuthentication()) {
            // Log the user in directly, bypassing 2FA
            $this->guard->login($user, $request->boolean('remember'));
            // Return the user - Fortify will see they're already logged in and redirect to dashboard
            return $user;
        }

        // Return the user - Fortify will handle login or two-factor flow automatically
        return $user;
    }
}

