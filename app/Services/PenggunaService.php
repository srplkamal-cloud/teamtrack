<?php

namespace App\Services;

use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * UC-17: admin mengelola peran dan status akun.
 * Aturan: admin tidak boleh menurunkan atau menonaktifkan akunnya sendiri, dan harus selalu ada minimal satu admin aktif.
 */
class PenggunaService
{
    public function ubahPeran(User $admin, User $target, string $peran): void
    {
        if ($target->id === $admin->id && $peran !== User::ROLE_ADMIN) {
            throw new DomainException('Anda tidak bisa menurunkan peran akun sendiri.');
        }

        if ($target->isAdmin() && $peran !== User::ROLE_ADMIN) {
            $this->pastikanMasihAdaAdminAktif($target);
        }

        $target->role = $peran;
        $target->save();
    }

    public function ubahStatus(User $admin, User $target, bool $aktif): void
    {
        if ($target->id === $admin->id && ! $aktif) {
            throw new DomainException('Anda tidak bisa menonaktifkan akun sendiri.');
        }

        if ($target->isAdmin() && ! $aktif) {
            $this->pastikanMasihAdaAdminAktif($target);
        }

        $target->is_active = $aktif;
        $target->save();
    }

    private function pastikanMasihAdaAdminAktif(User $target): void
    {
        $jumlahAdminAktif = DB::table('users')
            ->where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->count();

        if ($target->is_active && $jumlahAdminAktif <= 1) {
            throw new DomainException('Harus ada minimal satu admin aktif.');
        }
    }
}
