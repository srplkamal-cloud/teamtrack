<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\MataKuliah;
use App\Models\User;
use Database\Seeders\DemoKelompokSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapSembilanTest extends TestCase
{
    use RefreshDatabase;

    private Kelompok $kelompok;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoKelompokSeeder::class);
        $this->kelompok = Kelompok::firstOrFail();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_peer_review_ditolak_saat_periode_tertutup(): void
    {
        $this->actingAs($this->user('rina@teamtrack.test'))
            ->get(route('peer_review.form', $this->kelompok))
            ->assertRedirect(route('kelompok.tugas', $this->kelompok));
    }

    public function test_dosen_membuka_periode_dan_anggota_diberi_tahu(): void
    {
        $this->actingAs($this->user('dosen@teamtrack.test'))
            ->post(route('peer_review.buka', $this->kelompok))
            ->assertRedirect();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->user('rina@teamtrack.test')->id,
            'judul' => 'Peer review dibuka',
        ]);

        $this->actingAs($this->user('rina@teamtrack.test'))
            ->get(route('peer_review.form', $this->kelompok))
            ->assertOk();
    }

    public function test_dosen_bisa_verifikasi_kontribusi_ketua(): void
    {
        $ketua = $this->user('dimas@teamtrack.test');
        $kontribusi = Kontribusi::where('user_id', $ketua->id)
            ->where('status', Kontribusi::STATUS_DIAJUKAN)
            ->firstOrFail();

        $this->actingAs($this->user('dosen@teamtrack.test'))
            ->post(route('kontribusi.verifikasi', $kontribusi))
            ->assertRedirect();

        $this->assertSame(Kontribusi::STATUS_TERVERIFIKASI, $kontribusi->fresh()->status);
    }

    public function test_ketua_tidak_bisa_verifikasi_kontribusinya_sendiri(): void
    {
        $ketua = $this->user('dimas@teamtrack.test');
        $kontribusi = Kontribusi::where('user_id', $ketua->id)
            ->where('status', Kontribusi::STATUS_DIAJUKAN)
            ->firstOrFail();

        $this->actingAs($ketua)
            ->post(route('kontribusi.verifikasi', $kontribusi))
            ->assertForbidden();
    }

    public function test_data_master_hanya_untuk_admin(): void
    {
        $this->actingAs($this->user('rina@teamtrack.test'))
            ->get(route('master.mata_kuliah.index'))
            ->assertForbidden();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

        $this->actingAs($admin)
            ->post(route('master.mata_kuliah.store'), [
                'kode' => 'if201',
                'nama' => 'Pemrograman Lanjut',
                'dosen_id' => $this->user('dosen@teamtrack.test')->id,
            ])
            ->assertRedirect(route('master.mata_kuliah.index'));

        $this->assertDatabaseHas('mata_kuliah', ['kode' => 'IF201']);
    }

    public function test_laporan_pdf_bisa_diunduh(): void
    {
        if (! class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $this->markTestSkipped('Jalankan composer require barryvdh/laravel-dompdf terlebih dahulu.');
        }

        $this->actingAs($this->user('dosen@teamtrack.test'))
            ->get(route('laporan.pdf', $this->kelompok))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
