<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\Tugas;
use App\Models\User;
use App\Services\TugasService;
use Database\Seeders\DemoKelompokSeeder;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TugasTest extends TestCase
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

    private function tugas(string $judul): Tugas
    {
        return Tugas::where('judul', $judul)->firstOrFail();
    }

    private function service(): TugasService
    {
        return app(TugasService::class);
    }

    public function test_ketua_bisa_membuat_tugas(): void
    {
        $dimas = $this->user('dimas@teamtrack.test');
        $rina = $this->user('rina@teamtrack.test');

        $this->actingAs($dimas)
            ->post(route('tugas.store', $this->kelompok), [
                'judul' => 'Dokumen SRS',
                'bobot' => 2,
                'tenggat' => now()->addDays(7)->format('Y-m-d'),
                'penanggung_jawab_id' => $rina->id,
            ])
            ->assertRedirect(route('kelompok.tugas', $this->kelompok));

        $this->assertDatabaseHas('tugas', ['judul' => 'Dokumen SRS', 'status' => 'belum_dimulai']);
    }

    public function test_anggota_biasa_tidak_bisa_membuat_tugas(): void
    {
        $this->actingAs($this->user('anggotac@teamtrack.test'))
            ->get(route('tugas.create', $this->kelompok))
            ->assertForbidden();
    }

    public function test_penanggung_jawab_mulai_dan_tercatat_di_riwayat(): void
    {
        $tugas = $this->tugas('Dokumentasi API');

        $this->service()->transisi($tugas, 'mulai', $this->user('rina@teamtrack.test'));

        $this->assertSame('sedang_dikerjakan', $tugas->fresh()->status);
        $this->assertDatabaseHas('riwayat_status_tugas', [
            'tugas_id' => $tugas->id,
            'dari' => 'belum_dimulai',
            'ke' => 'sedang_dikerjakan',
        ]);
    }

    public function test_bukan_penanggung_jawab_tidak_bisa_mulai(): void
    {
        $this->expectException(DomainException::class);

        $this->service()->transisi(
            $this->tugas('Dokumentasi API'),
            'mulai',
            $this->user('anggotac@teamtrack.test')
        );
    }

    public function test_ajukan_review_butuh_kontribusi(): void
    {
        $rina = $this->user('rina@teamtrack.test');
        $tugas = $this->tugas('Dokumentasi API');

        $this->service()->transisi($tugas, 'mulai', $rina);

        $this->expectException(DomainException::class);

        $this->service()->transisi($tugas->fresh(), 'ajukan_review', $rina);
    }

    public function test_ketua_bisa_menyetujui_tugas_yang_menunggu_review(): void
    {
        $tugas = $this->tugas('Rancang ERD');

        $this->service()->transisi($tugas, 'setujui', $this->user('dimas@teamtrack.test'));

        $this->assertSame('selesai', $tugas->fresh()->status);
    }

    public function test_minta_revisi_wajib_catatan(): void
    {
        $ketua = $this->user('dimas@teamtrack.test');
        $tugas = $this->tugas('Rancang ERD');

        try {
            $this->service()->transisi($tugas, 'minta_revisi', $ketua, '');
            $this->fail('Seharusnya gagal tanpa catatan.');
        } catch (DomainException $e) {
            $this->assertSame('Catatan revisi wajib diisi.', $e->getMessage());
        }

        $this->service()->transisi($tugas->fresh(), 'minta_revisi', $ketua, 'Perjelas relasi produk.');

        $tugas->refresh();
        $this->assertSame('revisi', $tugas->status);
        $this->assertSame('Perjelas relasi produk.', $tugas->catatan_revisi);
    }

    public function test_tugas_selesai_tidak_bisa_diubah(): void
    {
        $this->expectException(DomainException::class);

        $this->service()->ubah($this->tugas('Modul kasir'), [
            'judul' => 'Ganti judul',
            'bobot' => 3,
            'tenggat' => now()->addDays(3)->format('Y-m-d'),
            'penanggung_jawab_id' => $this->user('anggotac@teamtrack.test')->id,
        ]);
    }

    public function test_aksi_tersedia_sesuai_peran(): void
    {
        $tugas = $this->tugas('Rancang ERD');
        $events = collect($this->service()->aksiTersedia($tugas, $this->user('dimas@teamtrack.test')))
            ->pluck('event')
            ->all();

        $this->assertContains('setujui', $events);
        $this->assertContains('minta_revisi', $events);
        $this->assertNotContains('mulai', $events);
    }
}
