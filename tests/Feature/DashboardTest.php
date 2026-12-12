<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\User;
use App\Services\DashboardService;
use Database\Seeders\DemoKelompokSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function kelompokDemo(): Kelompok
    {
        $this->seed(DemoKelompokSeeder::class);

        return Kelompok::firstOrFail();
    }

    public function test_persentase_dihitung_dari_jam_terverifikasi(): void
    {
        $kelompok = $this->kelompokDemo();

        $data = app(DashboardService::class)->build($kelompok);

        $this->assertSame(60.0, $data['totalJam']);

        $anggota = collect($data['anggota']);
        $this->assertSame(30.0, $anggota->firstWhere('nama', 'Rina Aulia')['persen']);
        $this->assertSame(33.3, $anggota->firstWhere('nama', 'Dimas Pratama')['persen']);
        $this->assertSame(20.0, $anggota->firstWhere('nama', 'Anggota C')['persen']);
        $this->assertSame(16.7, $anggota->firstWhere('nama', 'Anggota D')['persen']);
    }

    public function test_anggota_bisa_melihat_dashboard_kelompoknya(): void
    {
        $kelompok = $this->kelompokDemo();
        $rina = User::where('email', 'rina@teamtrack.test')->firstOrFail();

        $this->actingAs($rina)
            ->get(route('kelompok.dashboard', $kelompok))
            ->assertOk()
            ->assertSee('Dashboard Progres');
    }

    public function test_mahasiswa_bukan_anggota_ditolak(): void
    {
        $kelompok = $this->kelompokDemo();
        $orang = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $this->actingAs($orang)
            ->get(route('kelompok.dashboard', $kelompok))
            ->assertForbidden();
    }

    public function test_dosen_pengampu_bisa_melihat(): void
    {
        $kelompok = $this->kelompokDemo();
        $dosen = User::where('email', 'dosen@teamtrack.test')->firstOrFail();

        $this->actingAs($dosen)
            ->get(route('kelompok.dashboard', $kelompok))
            ->assertOk();
    }

    public function test_dosen_lain_ditolak(): void
    {
        $kelompok = $this->kelompokDemo();
        $dosenLain = User::factory()->create(['role' => User::ROLE_DOSEN]);

        $this->actingAs($dosenLain)
            ->get(route('kelompok.dashboard', $kelompok))
            ->assertForbidden();
    }

    public function test_dashboard_mengarahkan_ke_kelompok_pengguna(): void
    {
        $kelompok = $this->kelompokDemo();
        $rina = User::where('email', 'rina@teamtrack.test')->firstOrFail();

        $this->actingAs($rina)
            ->get('/dashboard')
            ->assertRedirect(route('kelompok.dashboard', $kelompok));
    }
}
