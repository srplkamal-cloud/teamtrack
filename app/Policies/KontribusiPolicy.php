<?php

namespace App\Policies;

use App\Models\Kelompok;
use App\Models\Kontribusi;
use App\Models\SanggahanKontribusi;
use App\Models\Tugas;
use App\Models\User;

/**
 * Hak akses kontribusi, verifikasi, dan sanggahan.
 * Laravel otomatis menemukan policy ini untuk model Kontribusi.
 */
class KontribusiPolicy
{
    /**
     * Mencatat kontribusi: anggota kelompok, dan tugas masih aktif.
     */
    public function create(User $user, Tugas $tugas): bool
    {
        return ! $tugas->isTutup() && $tugas->kelompok->adalahAnggota($user);
    }

    /**
     * Melihat bukti: admin, pemilik, ketua kelompok, dan dosen pengampu.
     */
    public function viewBukti(User $user, Kontribusi $kontribusi): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ((int) $kontribusi->user_id === (int) $user->id) {
            return true;
        }

        $kelompok = $kontribusi->tugas->kelompok;

        return $kelompok->adalahKetua($user) || $this->adalahDosenPengampu($user, $kelompok);
    }

    /**
     * Memverifikasi atau menolak kontribusi berstatus Diajukan.
     *
     * - Kontribusi anggota biasa: diverifikasi oleh ketua kelompok.
     * - Kontribusi ketua: diverifikasi oleh dosen pengampu (lampiran 3.2).
     * - Tidak ada yang boleh memverifikasi kontribusinya sendiri.
     */
    public function verify(User $user, Kontribusi $kontribusi): bool
    {
        if ($kontribusi->status !== Kontribusi::STATUS_DIAJUKAN) {
            return false;
        }

        if ((int) $kontribusi->user_id === (int) $user->id) {
            return false;
        }

        $kelompok = $kontribusi->tugas->kelompok;

        $pemilikAdalahKetua = $kelompok->anggota()
            ->wherePivot('peran', 'ketua')
            ->where('users.id', $kontribusi->user_id)
            ->exists();

        if ($pemilikAdalahKetua) {
            return $this->adalahDosenPengampu($user, $kelompok);
        }

        return $kelompok->adalahKetua($user);
    }

    /**
     * Mengajukan sanggahan: pemilik kontribusi, selama masih dalam batas waktu.
     */
    public function sanggah(User $user, Kontribusi $kontribusi): bool
    {
        return (int) $kontribusi->user_id === (int) $user->id
            && $kontribusi->bisaDisanggah();
    }

    /**
     * Memutuskan sanggahan: dosen pengampu kelompok, untuk sanggahan berstatus Diajukan.
     * Dipanggil dengan authorize('putusSanggahan', [$kontribusi, $sanggahan]).
     */
    public function putusSanggahan(User $user, Kontribusi $kontribusi, SanggahanKontribusi $sanggahan): bool
    {
        return $sanggahan->status === SanggahanKontribusi::STATUS_DIAJUKAN
            && $this->adalahDosenPengampu($user, $kontribusi->tugas->kelompok);
    }

    private function adalahDosenPengampu(User $user, Kelompok $kelompok): bool
    {
        if (! $user->isDosen()) {
            return false;
        }

        $kelompok->loadMissing('proyek.mataKuliah');

        return (int) $kelompok->proyek->mataKuliah->dosen_id === (int) $user->id;
    }
}
