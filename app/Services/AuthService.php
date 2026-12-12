<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthService
{
    public const GENERIC_ERROR = 'Email atau kata sandi salah. Coba lagi.';
    public const RESULT_OK = 'ok';
    public const RESULT_FAILED = 'failed';
    public const RESULT_THROTTLED = 'throttled';

    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 900; // 15 menit

    /**
     * FR-AUTH-01: registrasi akun baru sebagai mahasiswa.
     */
    public function register(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'npm' => $data['npm'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
        ]);
    }

    /**
     * FR-AUTH-03: verifikasi kredensial dengan rate limit.
     * Mengembalikan salah satu RESULT_* agar controller memilih pesan yang tepat.
     */
    public function attempt(string $email, string $password, bool $remember, string $ip): string
    {
        $key = $this->throttleKey($email, $ip);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            return self::RESULT_THROTTLED;
        }

        if (! Auth::attempt(['email' => $email, 'password' => $password, 'is_active' => true], $remember)) {
            RateLimiter::hit($key, self::DECAY_SECONDS);
            Log::info('login_gagal', ['email_hash' => hash('sha256', Str::lower($email)), 'ip' => $ip]);

            return self::RESULT_FAILED;
        }

        RateLimiter::clear($key);

        return self::RESULT_OK;
    }

    /**
     * FR-AUTH-05: logout dan pembersihan session.
     */
    public function logout(): void
    {
        Auth::logout();
    }

    private function throttleKey(string $email, string $ip): string
    {
        return 'login|' . Str::lower(trim($email)) . '|' . $ip;
    }
}
