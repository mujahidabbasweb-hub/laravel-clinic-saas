<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show(Request $request)
    {
        $role = in_array($request->query('role'), ['admin', 'doctor', 'patient'], true) ? $request->query('role') : 'patient';

        return view('auth.login', compact('role'));
    }

    public function store(LoginRequest $request)
    {
        $data = $request->validated();
        $key = Str::lower($data['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages(['email' => "Too many sign-in attempts. Try again in {$seconds} seconds."]);
        }

        // The chosen role is part of the credential check, so a doctor cannot enter through the Admin door (or vice versa).
        $ok = Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'is_active' => 1,
        ], $request->boolean('remember'));

        if (! $ok) {
            RateLimiter::hit($key, 60);

            // Generic message: never reveal whether the email exists or which part was wrong.
            throw ValidationException::withMessages(['email' => 'These details do not match an active '.$data['role'].' account.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate(); // prevents session fixation
        $request->user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
