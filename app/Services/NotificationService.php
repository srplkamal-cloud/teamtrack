<?php

namespace App\Services;

use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\User;

/**
 * Satu-satunya tempat yang membuat notifikasi, sesuai NotificationService di lampiran UML.
 */
class NotificationService
{
    /**
     * @param  iterable<User|null>  $penerima  Nilai null akan dilewati.
     */
    public function kirim(iterable $penerima, string $judul, string $pesan, ?string $url = null, ?string $kunci = null): void
    {
        foreach ($penerima as $user) {
            if ($user === null) {
                continue;
            }

            $data = [
                'user_id' => $user->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'url' => $url,
                'kunci' => $kunci,
            ];

            if ($kunci !== null) {
                // firstOrCreate mencegah notifikasi yang sama terkirim dua kali.
                Notifikasi::firstOrCreate(['user_id' => $user->id, 'kunci' => $kunci], $data);
            } else {
                Notifikasi::create($data);
            }
        }
    }

    /** @return User[] */
    public function ketua(Kelompok $kelompok): array
    {
        return $kelompok->anggota()->wherePivot('peran', 'ketua')->get()->all();
    }

    /** @return User[] */
    public function dosenPengampu(Kelompok $kelompok): array
    {
        $kelompok->loadMissing('proyek.mataKuliah');
        $dosenId = $kelompok->proyek?->mataKuliah?->dosen_id;

        return $dosenId ? [User::find($dosenId)] : [];
    }
}
