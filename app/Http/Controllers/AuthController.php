<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $result = $this->auth->attempt(
            $data['email'],
            $data['password'],
            (bool) ($data['remember'] ?? false),
            $request->ip()
        );

        return match ($result) {
            AuthService::RESULT_OK => $this->loggedIn($request),
            AuthService::RESULT_THROTTLED => back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.']),
            default => back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => AuthService::GENERIC_ERROR]),
        };
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->auth->register($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Akun berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        $this->auth->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda sudah keluar.');
    }

    private function loggedIn(Request $request)
    {
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
