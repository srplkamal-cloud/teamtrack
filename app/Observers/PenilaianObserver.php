<?php

namespace App\Observers;

use App\Models\Kelompok;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\NotificationService;

/**
 * Notifikasi ketika dosen menyimpan nilai (FR-NIL-01, 02).
 */
class PenilaianObserver
{
    public function __construct(private NotificationService $notif) {}

    public function created(Penilaian $penilaian): void
    {
        $kelompok = Kelompok::find($penilaian->kelompok_id);

        if ($kelompok === null) {
            return;
        }

        $this->notif->kirim(
            [User::find($penilaian->user_id)],
            'Nilai tersedia',
            'Dosen telah memberi nilai dan umpan balik untuk kelompok ' . $kelompok->nama . '.',
            route('laporan.index', $kelompok)
        );
    }
}
