<?php

namespace App\Services;

use App\Models\Kontribusi;
use App\Models\Tugas;
use App\Models\User;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * FR-KON-01 sampai 03: pencatatan kontribusi dan penyimpanan bukti.
 *
 * Bukti disimpan di disk 'local' (storage/app/private/bukti) dengan nama acak.
 * Folder itu tidak bisa diakses langsung lewat URL. Bukti hanya dibuka lewat controller yang memeriksa hak akses.
 */
class KontribusiService
{
    public const DISK = 'local';
    public const FOLDER = 'bukti';

    public function catat(Tugas $tugas, User $user, array $data, ?UploadedFile $bukti = null): Kontribusi
    {
        if ($tugas->isTutup()) {
            throw new DomainException('Tugas sudah Selesai atau Dibatalkan. Kontribusi baru tidak bisa dicatat.');
        }

        if (! $tugas->kelompok->adalahAnggota($user)) {
            throw new DomainException('Hanya anggota kelompok yang bisa mencatat kontribusi.');
        }

        $tanggal = Carbon::parse($data['tanggal'])->startOfDay();

        if ($tanggal->gt(now()->startOfDay())) {
            throw new DomainException('Tanggal kerja tidak boleh di masa depan.');
        }

        $path = null;

        if ($bukti !== null) {
            $path = $bukti->store(self::FOLDER, self::DISK);
        }

        try {
            return Kontribusi::create([
                'tugas_id' => $tugas->id,
                'user_id' => $user->id,
                'tanggal' => $tanggal->toDateString(),
                'jam' => $data['jam'],
                'deskripsi' => $data['deskripsi'],
                'status' => Kontribusi::STATUS_DIAJUKAN,
                'bukti_path' => $path,
                'bukti_nama_asli' => $bukti ? Str::limit(basename($bukti->getClientOriginalName()), 200, '') : null,
                'bukti_mime' => $bukti?->getMimeType(),
                'bukti_ukuran' => $bukti?->getSize(),
            ]);
        } catch (\Throwable $e) {
            // Jika penyimpanan database gagal, hapus file yang sudah terlanjur diunggah.
            if ($path !== null) {
                Storage::disk(self::DISK)->delete($path);
            }

            throw $e;
        }
    }
}
