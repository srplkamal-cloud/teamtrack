<?php

namespace Tests\Feature;

use App\Models\Kontribusi;
use App\Models\Notifikasi;
use App\Models\Tugas;
use App\Models\User;
use Database\Seeders\DemoKelompokSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapDelapanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoKelompokSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_kontribusi_ditolak_memberi_notifikasi_ke_pemilik(): void
    {
        $kontribusi = Kontribusi::where('status', 'diajukan')->firstOrFail();

        $kontribusi->status = 'ditolak';
        $kontribusi->save();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $kontribusi->user_id,
            'judul' => 'Kontribusi ditolak',
        ]);
    }

    public function test_tugas_diajukan_review_memberi_notifikasi_ke_ketua(): void
    {
        $tugas = Tugas::where('status', 'sedang_dikerjakan')->firstOrFail();

        $tugas->status = 'menunggu_review';
        $tugas->save();

        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->user('dimas@teamtrack.test')->id,
            'judul' => 'Tugas menunggu review',
        ]);
    }

    public function test_pengingat_tenggat_tidak_terkirim_dobel(): void
    {
        $tugas = Tugas::where('judul', 'Dokumentasi API')->firstOrFail();
        $tugas->tenggat = now()->addDay()->toDateString();
        $tugas->save();

        $this->artisan('tenggat:ingatkan')->assertSuccessful();
        $jumlahSetelahPertama = Notifikasi::where('judul', 'Pengingat tenggat')->count();

        $this->artisan('tenggat:ingatkan')->assertSuccessful();

        // Menjalankan perintah dua kali di hari yang sama tidak menambah notifikasi.
        $this->assertSame(
            $jumlahSetelahPertama,
            Notifikasi::where('judul', 'Pengingat tenggat')->count()
        );

        // Tugas ini hanya punya satu pengingat untuk hari ini.
        $this->assertSame(
            1,
            Notifikasi::where('kunci', 'tenggat-' . $tugas->id . '-' . now()->toDateString())->count()
        );
    }

    public function test_notifikasi_hanya_bisa_dibuka_pemiliknya(): void
    {
        $notif = Notifikasi::create([
            'user_id' => $this->user('rina@teamtrack.test')->id,
            'judul' => 'Tes',
            'pesan' => 'Tes',
        ]);

        $this->actingAs($this->user('anggotac@teamtrack.test'))
            ->post(route('notifikasi.baca', $notif))
            ->assertForbidden();
    }
}
