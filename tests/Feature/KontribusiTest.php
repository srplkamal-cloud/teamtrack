<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\Tugas;
use App\Models\User;
use Database\Seeders\DemoKelompokSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KontribusiTest extends TestCase
{
    use RefreshDatabase;

    private Kelompok $kelompok;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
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

    private function dataValid(array $extra = []): array
    {
        return array_merge([
            'tanggal' => now()->format('Y-m-d'),
            'jam' => 2.5,
            'deskripsi' => 'Menulis dokumentasi endpoint kasir.',
        ], $extra);
    }

    public function test_anggota_bisa_mencatat_kontribusi_dengan_bukti(): void
    {
        $rina = $this->user('rina@teamtrack.test');

        $this->actingAs($rina)
            ->post(route('kontribusi.store', $this->tugas('Dokumentasi API')), $this->dataValid([
                'bukti' => UploadedFile::fake()->image('bukti.jpg'),
            ]))
            ->assertRedirect(route('kelompok.tugas', $this->kelompok));

        $kontribusi = Kontribusi::where('user_id', $rina->id)->latest('id')->firstOrFail();

        $this->assertSame('diajukan', $kontribusi->status);
        $this->assertSame('bukti.jpg', $kontribusi->bukti_nama_asli);
        $this->assertNotNull($kontribusi->bukti_path);
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        $disk->assertExists($kontribusi->bukti_path);
    }

    public function test_bukan_anggota_tidak_bisa_mencatat(): void
    {
        /** @var User $orang */
        $orang = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $this->actingAs($orang)
            ->get(route('kontribusi.create', $this->tugas('Dokumentasi API')))
            ->assertForbidden();
    }

    public function test_tugas_selesai_tidak_bisa_dicatat(): void
    {
        $this->actingAs($this->user('anggotac@teamtrack.test'))
            ->get(route('kontribusi.create', $this->tugas('Modul kasir')))
            ->assertForbidden();
    }

    public function test_file_dengan_ekstensi_tidak_diizinkan_ditolak(): void
    {
        $jumlahSebelum = Kontribusi::count();

        $this->actingAs($this->user('rina@teamtrack.test'))
            ->from(route('kontribusi.create', $this->tugas('Dokumentasi API')))
            ->post(route('kontribusi.store', $this->tugas('Dokumentasi API')), $this->dataValid([
                'bukti' => UploadedFile::fake()->create('virus.exe', 10),
            ]))
            ->assertSessionHasErrors('bukti');

        $this->assertSame($jumlahSebelum, Kontribusi::count());
    }

    public function test_file_lebih_dari_5_mb_ditolak(): void
    {
        $this->actingAs($this->user('rina@teamtrack.test'))
            ->from(route('kontribusi.create', $this->tugas('Dokumentasi API')))
            ->post(route('kontribusi.store', $this->tugas('Dokumentasi API')), $this->dataValid([
                'bukti' => UploadedFile::fake()->image('besar.jpg')->size(6000),
            ]))
            ->assertSessionHasErrors('bukti');
    }

    public function test_pemilik_bisa_membuka_buktinya(): void
    {
        $rina = $this->user('rina@teamtrack.test');
        $kontribusi = $this->kontribusiDenganBukti($rina);

        $this->actingAs($rina)
            ->get(route('kontribusi.bukti', $kontribusi))
            ->assertOk();
    }

    public function test_anggota_lain_tidak_bisa_membuka_bukti(): void
    {
        $kontribusi = $this->kontribusiDenganBukti($this->user('rina@teamtrack.test'));

        $this->actingAs($this->user('anggotac@teamtrack.test'))
            ->get(route('kontribusi.bukti', $kontribusi))
            ->assertForbidden();
    }

    public function test_ketua_bisa_membuka_bukti(): void
    {
        $kontribusi = $this->kontribusiDenganBukti($this->user('rina@teamtrack.test'));

        $this->actingAs($this->user('dimas@teamtrack.test'))
            ->get(route('kontribusi.bukti', $kontribusi))
            ->assertOk();
    }

    private function kontribusiDenganBukti(User $pemilik): Kontribusi
    {
        Storage::disk('local')->put('bukti/contoh.jpg', 'isi-file');

        $kontribusi = Kontribusi::where('user_id', $pemilik->id)->firstOrFail();
        $kontribusi->update([
            'bukti_path' => 'bukti/contoh.jpg',
            'bukti_nama_asli' => 'contoh.jpg',
            'bukti_mime' => 'image/jpeg',
            'bukti_ukuran' => 9,
        ]);

        return $kontribusi->fresh();
    }
}
