<?php

namespace App\Services;

use App\Models\Kelompok;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * UC-04: mahasiswa bergabung ke kelompok memakai kode undangan.
 * Aturan: kode harus valid, belum anggota, belum punya kelompok lain di proyek yang sama, dan kelompok belum penuh.
 */
class GabungKelompokService
{
    public function gabung(User $user, string $kode): Kelompok
    {
        $kode = Str::upper(trim($kode));

        $kelompok = Kelompok::where('kode_undangan', $kode)->first();

        if ($kelompok === null) {
            throw new DomainException('Kode undangan tidak valid.');
        }

        if ($kelompok->adalahAnggota($user)) {
            throw new DomainException('Anda sudah menjadi anggota kelompok ini.');
        }

        $sudahDiProyekSama = Kelompok::where('proyek_id', $kelompok->proyek_id)
            ->whereHas('anggota', fn ($q) => $q->where('users.id', $user->id))
            ->exists();

        if ($sudahDiProyekSama) {
            throw new DomainException('Anda sudah tergabung di kelompok lain untuk proyek ini.');
        }

        return DB::transaction(function () use ($kelompok, $user) {
            // Kunci baris kelompok agar dua mahasiswa tidak bisa mengisi slot terakhir bersamaan.
            $terkunci = Kelompok::whereKey($kelompok->id)->lockForUpdate()->firstOrFail();

            if ($terkunci->anggota()->count() >= $terkunci->kapasitas) {
                throw new DomainException('Kelompok sudah penuh.');
            }

            $terkunci->anggota()->attach($user->id, ['peran' => 'anggota']);

            return $terkunci;
        });
    }
}
