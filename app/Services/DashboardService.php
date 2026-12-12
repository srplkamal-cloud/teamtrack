<?php

namespace App\Services;

use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\Tugas;
use Illuminate\Support\Facades\DB;

/**
 * FR-DSH-01 sampai 03: semua perhitungan progres dilakukan di server.
 *
 * Persentase kontribusi = jam terverifikasi anggota / total jam terverifikasi kelompok x 100.
 * Metrik ini masih menunggu keputusan (jam saja, atau jam dikali bobot tugas).
 */
class DashboardService
{
    public function build(Kelompok $kelompok): array
    {
        $kelompok->loadMissing(['proyek.mataKuliah', 'anggota']);
        $tugas = $kelompok->tugas()->get();

        $jamPerUser = Kontribusi::query()
            ->join('tugas', 'tugas.id', '=', 'kontribusi.tugas_id')
            ->where('tugas.kelompok_id', $kelompok->id)
            ->where('kontribusi.status', Kontribusi::STATUS_TERVERIFIKASI)
            ->groupBy('kontribusi.user_id')
            ->selectRaw('kontribusi.user_id, SUM(kontribusi.jam) as total_jam')
            ->pluck('total_jam', 'user_id');

        $totalJam = (float) $jamPerUser->sum();

        $anggota = $kelompok->anggota
            ->map(function ($user) use ($jamPerUser, $totalJam) {
                $jam = (float) ($jamPerUser[$user->id] ?? 0);

                return [
                    'nama' => $user->name,
                    'peran' => $user->pivot->peran,
                    'jam' => $jam,
                    'persen' => $totalJam > 0 ? round($jam / $totalJam * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('persen')
            ->values();

        $recent = Kontribusi::query()
            ->whereHas('tugas', fn ($q) => $q->where('kelompok_id', $kelompok->id))
            ->with(['user', 'tugas'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($k) => [
                'judul' => $k->tugas->judul,
                'nama' => $k->user->name,
                'jam' => $k->jam,
                'status_label' => Kontribusi::LABEL_STATUS[$k->status] ?? $k->status,
            ]);

        $today = now()->startOfDay();

        $tenggat = $tugas
            ->filter(fn (Tugas $t) => $t->tenggat !== null && ! in_array($t->status, Tugas::STATUS_TUTUP, true))
            ->sortBy('tenggat')
            ->take(4)
            ->map(fn (Tugas $t) => [
                'judul' => $t->judul,
                'status' => Tugas::LABEL_STATUS[$t->status],
                'tenggat' => $t->tenggat->format('d/m/Y'),
                'terlambat' => $t->tenggat->lt($today),
            ])
            ->values();

        $counts = $tugas->countBy('status');

        return [
            'kelompok' => $kelompok,
            'totalJam' => $totalJam,
            'tugasAktif' => $tugas->whereNotIn('status', Tugas::STATUS_TUTUP)->count(),
            'menungguReview' => $counts->get('menunggu_review', 0),
            'selesai' => $counts->get('selesai', 0),
            'anggota' => $anggota,
            'recent' => $recent,
            'tenggat' => $tenggat,
        ];
    }
}
