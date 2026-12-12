<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\PeerReview;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\PenilaianService;
use Database\Seeders\DemoKelompokSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenilaianTest extends TestCase
{
    use RefreshDatabase;

    private Kelompok $kelompok;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoKelompokSeeder::class);
        // Peer review hanya bisa diisi saat periodenya dibuka oleh dosen.
        Kelompok::query()->update(['peer_review_dibuka' => true]);
        $this->kelompok = Kelompok::firstOrFail();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function skorSemuaRekan(User $reviewer, int $skor): array
    {
        $nilai = [];

        foreach ($this->kelompok->anggota as $anggota) {
            if ($anggota->id !== $reviewer->id) {
                $nilai[$anggota->id] = ['skor' => $skor];
            }
        }

        return ['nilai' => $nilai];
    }

    public function test_anggota_mengisi_peer_review_lengkap(): void
    {
        $rina = $this->user('rina@teamtrack.test');

        $this->actingAs($rina)
            ->post(route('peer_review.store', $this->kelompok), $this->skorSemuaRekan($rina, 4))
            ->assertRedirect(route('peer_review.form', $this->kelompok));

        $this->assertSame(3, PeerReview::where('reviewer_id', $rina->id)->count());
    }

    public function test_peer_review_yang_kurang_rekan_ditolak(): void
    {
        $rina = $this->user('rina@teamtrack.test');
        $dimas = $this->user('dimas@teamtrack.test');

        $this->actingAs($rina)
            ->from(route('peer_review.form', $this->kelompok))
            ->post(route('peer_review.store', $this->kelompok), [
                'nilai' => [$dimas->id => ['skor' => 5]],
            ])
            ->assertSessionHasErrors('umum');

        $this->assertSame(0, PeerReview::count());
    }

    public function test_tidak_bisa_menilai_diri_sendiri(): void
    {
        $rina = $this->user('rina@teamtrack.test');
        $data = $this->skorSemuaRekan($rina, 3);
        $data['nilai'][$rina->id] = ['skor' => 5];

        $this->actingAs($rina)
            ->from(route('peer_review.form', $this->kelompok))
            ->post(route('peer_review.store', $this->kelompok), $data)
            ->assertSessionHasErrors('umum');

        $this->assertSame(0, PeerReview::count());
    }

    public function test_dosen_tidak_bisa_mengisi_peer_review(): void
    {
        $dosen = $this->user('dosen@teamtrack.test');

        $this->actingAs($dosen)
            ->get(route('peer_review.form', $this->kelompok))
            ->assertForbidden();
    }

    public function test_nilai_akhir_mengikuti_rumus(): void
    {
        $rina = $this->user('rina@teamtrack.test');

        // Tiga rekan memberi skor 5 untuk Rina, sehingga rata-rata peer = 5 (100 pada skala 100).
        foreach (['dimas@teamtrack.test', 'anggotac@teamtrack.test', 'anggotad@teamtrack.test'] as $email) {
            PeerReview::create([
                'kelompok_id' => $this->kelompok->id,
                'reviewer_id' => $this->user($email)->id,
                'reviewee_id' => $rina->id,
                'skor' => 5,
            ]);
        }

        $rekap = app(PenilaianService::class)->rekap($this->kelompok);
        $baris = $rekap->firstWhere('user_id', $rina->id);

        // Rina 30% kontribusi (dari data demo): 0,7 x 30 + 0,3 x 100 = 51.
        $this->assertEqualsWithDelta(51.0, $baris['nilai_akhir'], 0.1);
    }

    public function test_dosen_pengampu_bisa_mengisi_nilai(): void
    {
        $rina = $this->user('rina@teamtrack.test');

        $this->actingAs($this->user('dosen@teamtrack.test'))
            ->post(route('nilai.store', $this->kelompok), [
                'items' => [
                    $rina->id => ['nilai_dosen' => 85, 'umpan_balik' => 'Kontribusi konsisten.'],
                ],
            ])
            ->assertRedirect(route('nilai.form', $this->kelompok));

        $this->assertDatabaseHas('penilaian', [
            'kelompok_id' => $this->kelompok->id,
            'user_id' => $rina->id,
            'umpan_balik' => 'Kontribusi konsisten.',
        ]);
        $this->assertSame(85.0, Penilaian::where('user_id', $rina->id)->firstOrFail()->nilai_dosen);
    }

    public function test_anggota_bisa_mengunduh_csv_laporan(): void
    {
        $this->actingAs($this->user('rina@teamtrack.test'))
            ->get(route('laporan.csv', $this->kelompok))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
