<?php

namespace App\Policies;

use App\Models\Kelompok;
use App\Models\User;

/**
 * Pemeriksaan hak akses untuk kelompok (DashboardPolicy dan TugasPolicy di SDD).
 * Laravel otomatis menemukan policy ini untuk model Kelompok.
 */
class KelompokPolicy
{
    /**
     * Dashboard dan daftar tugas: admin, anggota kelompok, dan dosen pengampu.
     */
    public function view(User $user, Kelompok $kelompok): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isMahasiswa()) {
            return $kelompok->adalahAnggota($user);
        }

        if ($user->isDosen()) {
            $kelompok->loadMissing('proyek.mataKuliah');

            return (int) $kelompok->proyek->mataKuliah->dosen_id === (int) $user->id;
        }

        return false;
    }

    /**
     * Membuat dan mengubah tugas (UC-05): ketua kelompok atau admin.
     */
    public function kelolaTugas(User $user, Kelompok $kelompok): bool
    {
        return $user->isAdmin() || $kelompok->adalahKetua($user);
    }
}
