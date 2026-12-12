<?php

namespace App\Observers;

use App\Models\Tugas;
use App\Models\User;
use App\Services\NotificationService;

/**
 * Notifikasi untuk perubahan status tugas (FR-TSK-05, 06).
 * Berjalan otomatis setiap kali model Tugas disimpan, sehingga TugasService tidak perlu diubah.
 */
class TugasObserver
{
    public function __construct(private NotificationService $notif)
    {
    }

    public function created(Tugas $tugas): void
    {
        $this->notif->kirim(
            [User::find($tugas->penanggung_jawab_id)],
            'Tugas baru',
            "Anda ditunjuk sebagai penanggung jawab tugas \"{$tugas->judul}\".",
            route('kelompok.tugas', $tugas->kelompok_id)
        );
    }

    public function updated(Tugas $tugas): void
    {
        if (! $tugas->wasChanged('status')) {
            return;
        }

        $tugas->loadMissing('kelompok');
        $url = route('kelompok.tugas', $tugas->kelompok);
        $penanggung = [User::find($tugas->penanggung_jawab_id)];

        if ($tugas->status === 'menunggu_review') {
            $this->notif->kirim(
                $this->notif->ketua($tugas->kelompok),
                'Tugas menunggu review',
                "Tugas \"{$tugas->judul}\" diajukan untuk ditinjau.",
                $url
            );
        } elseif ($tugas->status === 'selesai') {
            $this->notif->kirim($penanggung, 'Tugas selesai', "Tugas \"{$tugas->judul}\" disetujui dan berstatus Selesai.", $url);
        } elseif ($tugas->status === 'revisi') {
            $this->notif->kirim($penanggung, 'Tugas perlu revisi', "Tugas \"{$tugas->judul}\" perlu dikerjakan ulang. Cek catatan revisinya.", $url);
        } elseif ($tugas->status === 'dibatalkan') {
            $this->notif->kirim($penanggung, 'Tugas dibatalkan', "Tugas \"{$tugas->judul}\" dibatalkan.", $url);
        }
    }
}
