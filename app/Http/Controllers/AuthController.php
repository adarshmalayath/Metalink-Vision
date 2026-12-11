<?php

namespace App\Http\Controllers;

use App\Auth\JwtService;
use App\Auth\UserDirectory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    private const OFFLINE = 'Our account service is offline right now. Please try again in a moment.';

    public function __construct(private UserDirectory $users, private JwtService $jwt) {}

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'company' => ['nullable', 'string', 'max:160'],
            'password' => ['required', 'confirmed', 'max:128', Password::min(8)->letters()->mixedCase()->numbers()],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'Please accept the terms to start your free trial.',
        ]);

        try {
            $result = $this->users->register($data['full_name'], $data['email'], $data['company'] ?? null, $data['password']);
        } catch (Throwable $e) {
            Log::error('Register failed', ['error' => $e->getMessage()]);

            return back()->withInput($request->except('password', 'password_confirmation'))->withErrors(['email' => self::OFFLINE]);
        }

        if ($result['status'] === 'EMAIL_TAKEN') {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'An account with this email already exists. Try logging in.']);
        }

        $token = $this->jwt->issue($result['user_id'], $data['full_name']);

        return redirect()->route('dashboard')
            ->with('welcome', 'Your free trial has started.')
            ->withCookie($this->jwt->cookie($token));
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:128'],
        ]);
        $remember = $request->boolean('remember');

        try {
            $result = $this->users->login($data['email'], $data['password']);
        } catch (Throwable $e) {
            Log::error('Login failed', ['error' => $e->getMessage()]);

            return back()->withInput($request->only('email', 'remember'))->withErrors(['email' => self::OFFLINE]);
        }

        if ($result['status'] !== 'OK') {
            return back()->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'That email and password don’t match an account.']);
        }

        $token = $this->jwt->issue($result['user_id'], (string) $result['full_name'], $remember);

        return redirect()->intended(route('dashboard'))->withCookie($this->jwt->cookie($token, $remember));
    }

    public function logout(): RedirectResponse
    {
        return redirect()->route('login')->with('status', 'You’ve been logged out.')->withCookie($this->jwt->forget());
    }
}
