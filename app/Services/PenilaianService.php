<?php

namespace App\Services;

use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\PeerReview;
use App\Models\Penilaian;
use App\Models\User;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * UC-12 sampai UC-14: peer review, penilaian dosen, dan rekap laporan.
 *
 * RUMUS (keputusan dari percakapan, bisa diubah di konstanta di bawah):
 *   nilai akhir = 70% x persentase kontribusi + 30% x (rata-rata peer review / 5 x 100)
 *
 * Persentase kontribusi = jam terverifikasi anggota / total jam terverifikasi kelompok x 100.
 * Nilai akhir kosong sampai ada minimal satu peer review untuk anggota tersebut.
 * Peer review TIDAK anonim (keputusan sementara).
 */
class PenilaianService
{
    public const BOBOT_KONTRIBUSI = 0.7;
    public const BOBOT_PEER = 0.3;

    /**
     * Rekap per anggota untuk halaman nilai dan laporan.
     */
    public function rekap(Kelompok $kelompok): Collection
    {
        $kelompok->loadMissing('anggota');

        $jamPerUser = Kontribusi::query()
            ->join('tugas', 'tugas.id', '=', 'kontribusi.tugas_id')
            ->where('tugas.kelompok_id', $kelompok->id)
            ->where('kontribusi.status', Kontribusi::STATUS_TERVERIFIKASI)
            ->selectRaw('kontribusi.user_id, SUM(kontribusi.jam) as total_jam')
            ->groupBy('kontribusi.user_id')
            ->pluck('total_jam', 'user_id');

        $totalJam = (float) $jamPerUser->sum();

        $ratataPeer = PeerReview::where('kelompok_id', $kelompok->id)
            ->selectRaw('reviewee_id, AVG(skor) as rata')
            ->groupBy('reviewee_id')
            ->pluck('rata', 'reviewee_id');

        $penilaian = Penilaian::where('kelompok_id', $kelompok->id)->get()->keyBy('user_id');

        return $kelompok->anggota
            ->map(function (User $user) use ($jamPerUser, $totalJam, $ratataPeer, $penilaian) {
                $jam = (float) ($jamPerUser[$user->id] ?? 0);
                $persen = $totalJam > 0 ? round($jam / $totalJam * 100, 2) : 0.0;

                $rata = isset($ratataPeer[$user->id]) ? round((float) $ratataPeer[$user->id], 2) : null;

                $nilaiAkhir = $rata !== null
                    ? round(self::BOBOT_KONTRIBUSI * $persen + self::BOBOT_PEER * ($rata / 5 * 100), 2)
                    : null;

                $p = $penilaian->get($user->id);

                return [
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'npm' => $user->npm,
                    'peran' => $user->pivot->peran,
                    'jam' => $jam,
                    'persen' => $persen,
                    'rata_peer' => $rata,
                    'nilai_akhir' => $nilaiAkhir,
                    'nilai_dosen' => $p?->nilai_dosen,
                    'umpan_balik' => $p?->umpan_balik,
                ];
            })
            ->sortBy('nama')
            ->values();
    }

    /**
     * @param  array<int|string, array{skor:int|string, komentar?:?string}>  $nilai  kunci = id rekan
     */
    public function simpanPeerReview(Kelompok $kelompok, User $reviewer, array $nilai): void
    {
        if ($reviewer->isDosen() || ! $kelompok->adalahAnggota($reviewer)) {
            throw new DomainException('Hanya anggota kelompok yang bisa mengisi peer review.');
        }

        $rekanIds = $kelompok->anggota
            ->where('id', '!=', $reviewer->id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        $dikirim = collect(array_keys($nilai))
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        if ($dikirim !== $rekanIds) {
            throw new DomainException('Isi skor untuk semua rekan kelompok. Anda tidak bisa menilai diri sendiri.');
        }

        DB::transaction(function () use ($kelompok, $reviewer, $nilai) {
            foreach ($nilai as $reviewee => $data) {
                PeerReview::updateOrCreate(
                    [
                        'kelompok_id' => $kelompok->id,
                        'reviewer_id' => $reviewer->id,
                        'reviewee_id' => (int) $reviewee,
                    ],
                    [
                        'skor' => (int) $data['skor'],
                        'komentar' => $data['komentar'] ?? null,
                    ]
                );
            }
        });
    }

    /**
     * @param  array<int|string, array{nilai_dosen?:?float, umpan_balik?:?string}>  $items  kunci = id anggota
     */
    public function simpanPenilaian(Kelompok $kelompok, User $dosen, array $items): void
    {
        $anggotaIds = $kelompok->anggota->pluck('id')->map(fn ($id) => (int) $id)->all();

        DB::transaction(function () use ($kelompok, $dosen, $items, $anggotaIds) {
            foreach ($items as $userId => $data) {
                if (! in_array((int) $userId, $anggotaIds, true)) {
                    throw new DomainException('Ada data untuk pengguna yang bukan anggota kelompok ini.');
                }

                Penilaian::updateOrCreate(
                    [
                        'kelompok_id' => $kelompok->id,
                        'user_id' => (int) $userId,
                    ],
                    [
                        'nilai_dosen' => $data['nilai_dosen'] ?? null,
                        'umpan_balik' => $data['umpan_balik'] ?? null,
                        'dinilai_oleh' => $dosen->id,
                    ]
                );
            }
        });
    }
}
