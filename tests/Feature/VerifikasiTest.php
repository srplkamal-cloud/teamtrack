<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\SanggahanKontribusi;
use App\Models\Tugas;
use App\Models\User;
use Database\Seeders\DemoKelompokSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerifikasiTest extends TestCase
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

    private function kontribusiDiajukan(string $emailPemilik): Kontribusi
    {
        return Kontribusi::create([
            'tugas_id' => Tugas::where('judul', 'Dokumentasi API')->firstOrFail()->id,
            'user_id' => $this->user($emailPemilik)->id,
            'tanggal' => now()->toDateString(),
            'jam' => 2,
            'deskripsi' => 'Pekerjaan uji verifikasi.',
            'status' => Kontribusi::STATUS_DIAJUKAN,
        ]);
    }

    public function test_ketua_bisa_memverifikasi_kontribusi(): void
    {
        $dimas = $this->user('dimas@teamtrack.test');
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');

        $this->actingAs($dimas)
            ->post(route('kontribusi.verifikasi', $kontribusi))
            ->assertRedirect(route('verifikasi.index', $this->kelompok));

        $kontribusi->refresh();
        $this->assertSame(Kontribusi::STATUS_TERVERIFIKASI, $kontribusi->status);
        $this->assertSame($dimas->id, $kontribusi->diverifikasi_oleh);
        $this->assertNotNull($kontribusi->tanggal_verifikasi);
    }

    public function test_ketua_tidak_bisa_memverifikasi_kontribusinya_sendiri(): void
    {
        $kontribusi = $this->kontribusiDiajukan('dimas@teamtrack.test');

        $this->actingAs($this->user('dimas@teamtrack.test'))
            ->post(route('kontribusi.verifikasi', $kontribusi))
            ->assertForbidden();

        $this->assertSame(Kontribusi::STATUS_DIAJUKAN, $kontribusi->fresh()->status);
    }

    public function test_anggota_biasa_tidak_bisa_memverifikasi(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');

        $this->actingAs($this->user('anggotac@teamtrack.test'))
            ->post(route('kontribusi.verifikasi', $kontribusi))
            ->assertForbidden();
    }

    public function test_tolak_wajib_alasan(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');

        $this->actingAs($this->user('dimas@teamtrack.test'))
            ->from(route('verifikasi.index', $this->kelompok))
            ->post(route('kontribusi.tolak', $kontribusi), ['alasan' => ''])
            ->assertSessionHasErrors('alasan');

        $this->assertSame(Kontribusi::STATUS_DIAJUKAN, $kontribusi->fresh()->status);
    }

    public function test_tolak_memberi_batas_sanggahan(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');

        $this->actingAs($this->user('dimas@teamtrack.test'))
            ->post(route('kontribusi.tolak', $kontribusi), [
                'alasan' => 'Bukti tidak sesuai dengan pekerjaan.',
            ])
            ->assertRedirect();

        $kontribusi->refresh();
        $this->assertSame(Kontribusi::STATUS_DITOLAK, $kontribusi->status);
        $this->assertSame('Bukti tidak sesuai dengan pekerjaan.', $kontribusi->alasan_penolakan);
        $this->assertNotNull($kontribusi->batas_sanggahan);
    }

    public function test_pemilik_bisa_mengajukan_sanggahan_dalam_batas(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');
        $kontribusi->update([
            'status' => Kontribusi::STATUS_DITOLAK,
            'batas_sanggahan' => now()->addDay(),
        ]);

        $this->actingAs($this->user('rina@teamtrack.test'))
            ->post(route('kontribusi.sanggah', $kontribusi), [
                'alasan' => 'Bukti yang diunggah sudah sesuai pekerjaan.',
            ])
            ->assertRedirect();

        $this->assertSame(Kontribusi::STATUS_DISANGGAH, $kontribusi->fresh()->status);
        $this->assertDatabaseHas('sanggahan_kontribusi', [
            'kontribusi_id' => $kontribusi->id,
            'status' => SanggahanKontribusi::STATUS_DIAJUKAN,
        ]);
    }

    public function test_sanggahan_setelah_batas_ditolak(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');
        $kontribusi->update([
            'status' => Kontribusi::STATUS_DITOLAK,
            'batas_sanggahan' => now()->subDay(),
        ]);

        $this->actingAs($this->user('rina@teamtrack.test'))
            ->post(route('kontribusi.sanggah', $kontribusi), [
                'alasan' => 'Saya ingin mengajukan sanggahan.',
            ])
            ->assertForbidden();
    }

    public function test_dosen_pengampu_menerima_sanggahan(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');
        $kontribusi->update([
            'status' => Kontribusi::STATUS_DITOLAK,
            'batas_sanggahan' => now()->addDay(),
        ]);

        $this->actingAs($this->user('rina@teamtrack.test'))
            ->post(route('kontribusi.sanggah', $kontribusi), [
                'alasan' => 'Bukti yang diunggah sudah sesuai pekerjaan.',
            ]);

        $sanggahan = SanggahanKontribusi::where('kontribusi_id', $kontribusi->id)->firstOrFail();

        $this->actingAs($this->user('dosen@teamtrack.test'))
            ->post(route('sanggahan.putuskan', $sanggahan), [
                'keputusan' => 'diterima',
                'catatan' => 'Bukti memang sesuai.',
            ])
            ->assertRedirect();

        $this->assertSame(Kontribusi::STATUS_TERVERIFIKASI, $kontribusi->fresh()->status);
        $this->assertSame(SanggahanKontribusi::STATUS_DITERIMA, $sanggahan->fresh()->status);
    }

    public function test_dosen_menolak_sanggahan_menjadi_ditolak_final(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');
        $kontribusi->update([
            'status' => Kontribusi::STATUS_DITOLAK,
            'batas_sanggahan' => now()->addDay(),
        ]);

        $this->actingAs($this->user('rina@teamtrack.test'))
            ->post(route('kontribusi.sanggah', $kontribusi), [
                'alasan' => 'Bukti yang diunggah sudah sesuai pekerjaan.',
            ]);

        $sanggahan = SanggahanKontribusi::where('kontribusi_id', $kontribusi->id)->firstOrFail();

        $this->actingAs($this->user('dosen@teamtrack.test'))
            ->post(route('sanggahan.putuskan', $sanggahan), [
                'keputusan' => 'ditolak',
                'catatan' => 'Tetap tidak sesuai.',
            ]);

        $this->assertSame(Kontribusi::STATUS_DITOLAK_FINAL, $kontribusi->fresh()->status);
    }

    public function test_anggota_tidak_bisa_memutuskan_sanggahan(): void
    {
        $kontribusi = $this->kontribusiDiajukan('rina@teamtrack.test');
        $kontribusi->update([
            'status' => Kontribusi::STATUS_DISANGGAH,
            'batas_sanggahan' => now()->addDay(),
        ]);

        $sanggahan = SanggahanKontribusi::create([
            'kontribusi_id' => $kontribusi->id,
            'user_id' => $this->user('rina@teamtrack.test')->id,
            'alasan' => 'Alasan sanggahan uji.',
            'status' => SanggahanKontribusi::STATUS_DIAJUKAN,
        ]);

        $this->actingAs($this->user('dimas@teamtrack.test'))
            ->post(route('sanggahan.putuskan', $sanggahan), ['keputusan' => 'diterima'])
            ->assertForbidden();
    }
}
