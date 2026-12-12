<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrasi_membuat_akun_mahasiswa(): void
    {
        $response = $this->post('/registrasi', [
            'name' => 'Rina Aulia',
            'npm' => '202343502999',
            'email' => 'rina@kampus.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'rina@kampus.ac.id',
            'role' => User::ROLE_MAHASISWA,
        ]);
        $this->assertAuthenticated();
    }

    public function test_login_berhasil_mengarahkan_ke_dashboard(): void
    {
        User::factory()->create([
            'email' => 'dimas@kampus.ac.id',
            'password' => 'rahasia123',
        ]);

        $response = $this->post('/login', [
            'email' => 'dimas@kampus.ac.id',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_gagal_menampilkan_pesan_generik(): void
    {
        User::factory()->create([
            'email' => 'dimas@kampus.ac.id',
            'password' => 'rahasia123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'dimas@kampus.ac.id',
            'password' => 'salah-sekali',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Email atau kata sandi salah. Coba lagi.',
        ]);
        $this->assertGuest();
    }

    public function test_akun_tidak_aktif_tidak_bisa_login(): void
    {
        User::factory()->create([
            'email' => 'nonaktif@kampus.ac.id',
            'password' => 'rahasia123',
            'is_active' => false,
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'nonaktif@kampus.ac.id',
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_diblokir_setelah_lima_kali_gagal(): void
    {
        RateLimiter::clear('login|dimas@kampus.ac.id|127.0.0.1');
        User::factory()->create([
            'email' => 'dimas@kampus.ac.id',
            'password' => 'rahasia123',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'dimas@kampus.ac.id',
                'password' => 'salah',
            ]);
        }

        $this->from('/login')->post('/login', [
            'email' => 'dimas@kampus.ac.id',
            'password' => 'rahasia123',
        ])->assertSessionHasErrors([
            'email' => 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.',
        ]);

        $this->assertGuest();
    }

    public function test_logout_mengakhiri_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
