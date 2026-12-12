<?php

namespace App\Observers;

use App\Models\Kontribusi;
use App\Models\User;
use App\Services\NotificationService;

/**
 * Notifikasi untuk pengajuan, verifikasi, penolakan, dan sanggahan kontribusi (FR-KON-04 sampai 07).
 */
class KontribusiObserver
{
    public function __construct(private NotificationService $notif)
    {
    }

    public function created(Kontribusi $kontribusi): void
    {
        $kontribusi->loadMissing('tugas.kelompok');
        $pelaksana = User::find($kontribusi->user_id);

        $this->notif->kirim(
            $this->notif->ketua($kontribusi->tugas->kelompok),
            'Kontribusi baru',
            ($pelaksana?->name ?? 'Anggota').' mengajukan kontribusi untuk tugas "'.$kontribusi->tugas->judul.'".',
            route('verifikasi.index', $kontribusi->tugas->kelompok)
        );
    }

    public function updated(Kontribusi $kontribusi): void
    {
        if (! $kontribusi->wasChanged('status')) {
            return;
        }

        $kontribusi->loadMissing('tugas.kelompok');
        $kelompok = $kontribusi->tugas->kelompok;
        $url = route('verifikasi.index', $kelompok);
        $pemilik = [User::find($kontribusi->user_id)];
        $judulTugas = $kontribusi->tugas->judul;

        switch ($kontribusi->status) {
            case 'terverifikasi':
                $this->notif->kirim($pemilik, 'Kontribusi terverifikasi', "Kontribusi Anda untuk tugas \"{$judulTugas}\" telah diverifikasi.", $url);
                break;

            case 'ditolak':
                $this->notif->kirim($pemilik, 'Kontribusi ditolak', "Kontribusi Anda untuk tugas \"{$judulTugas}\" ditolak. Periksa alasannya dan ajukan ulang atau sanggah.", $url);
                break;

            case 'ditolak_final':
                $this->notif->kirim($pemilik, 'Sanggahan ditolak', "Sanggahan Anda untuk tugas \"{$judulTugas}\" ditolak dosen. Keputusan ini final.", $url);
                break;

            case 'disanggah':
                $pelaksana = $pemilik[0]?->name ?? 'Anggota';
                $this->notif->kirim(
                    $this->notif->dosenPengampu($kelompok),
                    'Sanggahan kontribusi',
                    "{$pelaksana} menyanggah penolakan kontribusi untuk tugas \"{$judulTugas}\".",
                    $url
                );
                break;
        }
    }
}
