<?php

namespace App\Services;

use App\Models\Kontribusi;
use App\Models\SanggahanKontribusi;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * FR-VER dan FR-SAN: verifikasi kontribusi oleh ketua, serta sanggahan dan keputusan dosen.
 *
 * ASUMSI: batas sanggahan 3 hari kerja setelah penolakan (contoh di dokumen).
 * Nilai ini masih perlu dikonfirmasi.
 */
class VerifikasiService
{
    public const BATAS_SANGGAHAN_HARI_KERJA = 3;

    public function verifikasi(Kontribusi $kontribusi, User $ketua): void
    {
        $this->pastikanDiajukan($kontribusi);

        $kontribusi->update([
            'status' => Kontribusi::STATUS_TERVERIFIKASI,
            'alasan_penolakan' => null,
            'diverifikasi_oleh' => $ketua->id,
            'tanggal_verifikasi' => now(),
        ]);
    }

    public function tolak(Kontribusi $kontribusi, User $ketua, string $alasan): void
    {
        $this->pastikanDiajukan($kontribusi);

        $kontribusi->update([
            'status' => Kontribusi::STATUS_DITOLAK,
            'alasan_penolakan' => $alasan,
            'diverifikasi_oleh' => $ketua->id,
            'tanggal_verifikasi' => now(),
            'batas_sanggahan' => now()->addWeekdays(self::BATAS_SANGGAHAN_HARI_KERJA)->endOfDay(),
        ]);
    }

    public function ajukanSanggahan(Kontribusi $kontribusi, User $user, string $alasan): SanggahanKontribusi
    {
        if (! $kontribusi->bisaDisanggah()) {
            throw new DomainException('Kontribusi ini tidak bisa disanggah. Batas waktu sudah lewat, atau sanggahan sudah pernah diajukan.');
        }

        return DB::transaction(function () use ($kontribusi, $user, $alasan) {
            $sanggahan = SanggahanKontribusi::create([
                'kontribusi_id' => $kontribusi->id,
                'user_id' => $user->id,
                'alasan' => $alasan,
                'status' => SanggahanKontribusi::STATUS_DIAJUKAN,
            ]);

            $kontribusi->update(['status' => Kontribusi::STATUS_DISANGGAH]);

            return $sanggahan;
        });
    }

    public function putusSanggahan(SanggahanKontribusi $sanggahan, User $dosen, string $keputusan, ?string $catatan): void
    {
        if ($sanggahan->status !== SanggahanKontribusi::STATUS_DIAJUKAN) {
            throw new DomainException('Sanggahan ini sudah diputuskan.');
        }

        DB::transaction(function () use ($sanggahan, $dosen, $keputusan, $catatan) {
            $diterima = $keputusan === SanggahanKontribusi::STATUS_DITERIMA;
            $kontribusi = $sanggahan->kontribusi;

            $sanggahan->update([
                'status' => $diterima ? SanggahanKontribusi::STATUS_DITERIMA : SanggahanKontribusi::STATUS_DITOLAK,
                'diputuskan_oleh' => $dosen->id,
                'catatan_putusan' => $catatan,
                'tanggal_putusan' => now(),
            ]);

            $kontribusi->update([
                'status' => $diterima ? Kontribusi::STATUS_TERVERIFIKASI : Kontribusi::STATUS_DITOLAK_FINAL,
                'diverifikasi_oleh' => $diterima ? $dosen->id : $kontribusi->diverifikasi_oleh,
            ]);
        });
    }

    private function pastikanDiajukan(Kontribusi $kontribusi): void
    {
        if ($kontribusi->status !== Kontribusi::STATUS_DIAJUKAN) {
            throw new DomainException('Hanya kontribusi berstatus Diajukan yang bisa diverifikasi.');
        }
    }
}
