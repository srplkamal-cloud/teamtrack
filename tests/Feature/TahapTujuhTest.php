<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\MataKuliah;
use App\Models\Proyek;
use App\Models\User;
use Database\Seeders\DemoKelompokSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapTujuhTest extends TestCase
{
    use RefreshDatabase;

    private Kelompok $kelompok;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoKelompokSeeder::class);
        $this->kelompok = Kelompok::firstOrFail();
        // Data demo dibuat sebelum kolom kode_undangan ada, jadi kodenya diisi manual untuk tes.
        $this->kelompok->forceFill(['kode_undangan' => 'KODE0001'])->save();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function mahasiswaBaru(): User
    {
        return User::factory()->create(['role' => User::ROLE_MAHASISWA, 'is_active' => true]);
    }

    public function test_mahasiswa_bisa_gabung_dengan_kode_yang_benar(): void
    {
        // Kelompok demo penuh (4 dari 4), jadi kapasitasnya dinaikkan dulu.
        $this->kelompok->forceFill(['kapasitas' => 5])->save();
        $baru = $this->mahasiswaBaru();

        $this->actingAs($baru)
            ->post(route('gabung.store'), ['kode' => 'kode0001'])
            ->assertRedirect(route('kelompok.tugas', $this->kelompok));

        $this->assertTrue($this->kelompok->fresh()->adalahAnggota($baru));
    }

    public function test_kode_salah_ditolak(): void
    {
        $this->actingAs($this->mahasiswaBaru())
            ->post(route('gabung.store'), ['kode' => 'SALAH123'])
            ->assertSessionHasErrors('umum');
    }

    public function test_kelompok_penuh_menolak(): void
    {
        // Kapasitas default 4, dan kelompok demo sudah berisi 4 anggota.
        $this->actingAs($this->mahasiswaBaru())
            ->post(route('gabung.store'), ['kode' => 'KODE0001'])
            ->assertSessionHasErrors('umum');
    }

    public function test_dosen_pengampu_bisa_membuat_kelompok_dengan_kode(): void
    {
        $dosen = $this->user('dosen@teamtrack.test');
        $proyek = Proyek::firstOrFail();

        $this->actingAs($dosen)
            ->post(route('proyek.kelompok.store', $proyek), ['nama' => 'Kelompok Baru', 'kapasitas' => 3])
            ->assertRedirect(route('proyek.index'));

        $kelompokBaru = Kelompok::where('nama', 'Kelompok Baru')->firstOrFail();
        $this->assertNotNull($kelompokBaru->kode_undangan);
        $this->assertSame(3, (int) $kelompokBaru->kapasitas);
    }

    public function test_admin_tidak_bisa_menonaktifkan_akun_sendiri(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

        $this->actingAs($admin)
            ->post(route('pengguna.status', $admin), ['aktif' => '0'])
            ->assertSessionHasErrors('umum');

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_mahasiswa_tidak_bisa_membuka_kelola_pengguna(): void
    {
        $this->actingAs($this->user('rina@teamtrack.test'))
            ->get(route('pengguna.index'))
            ->assertForbidden();
    }

    public function test_admin_bisa_mengubah_peran_pengguna(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
        $target = $this->mahasiswaBaru();

        $this->actingAs($admin)
            ->post(route('pengguna.peran', $target), ['peran' => 'dosen'])
            ->assertRedirect();

        $this->assertSame(User::ROLE_DOSEN, $target->fresh()->role);
    }
}
