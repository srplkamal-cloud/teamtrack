<?php

namespace App\Services;

use App\Models\Kelompok;
use App\Models\RiwayatStatusTugas;
use App\Models\Tugas;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * FR-TSK-01 sampai 06: pengelolaan tugas dan state machine status.
 *
 * Perubahan status di luar transisi yang tercantum di TRANSISI ditolak.
 * Setiap transisi dicatat ke riwayat_status_tugas.
 * Notifikasi belum dikerjakan di tahap ini.
 */
class TugasService
{
    /**
     * dari   : status awal yang diizinkan
     * ke     : status tujuan
     * aktor  : siapa yang boleh menjalankan transisi
     * syarat : pemeriksaan tambahan (ada_kontribusi, catatan) atau null
     */
    public const TRANSISI = [
        'mulai' => [
            'label' => 'Mulai Kerjakan',
            'dari' => ['belum_dimulai', 'revisi'],
            'ke' => 'sedang_dikerjakan',
            'aktor' => 'penanggung_jawab',
            'syarat' => null,
        ],
        'ajukan_review' => [
            'label' => 'Ajukan Review',
            'dari' => ['sedang_dikerjakan'],
            'ke' => 'menunggu_review',
            'aktor' => 'penanggung_jawab',
            'syarat' => 'ada_kontribusi',
        ],
        'setujui' => [
            'label' => 'Setujui',
            'dari' => ['menunggu_review'],
            'ke' => 'selesai',
            'aktor' => 'ketua',
            'syarat' => null,
        ],
        'minta_revisi' => [
            'label' => 'Minta Revisi',
            'dari' => ['menunggu_review'],
            'ke' => 'revisi',
            'aktor' => 'ketua',
            'syarat' => 'catatan',
        ],
        'batalkan' => [
            'label' => 'Batalkan',
            'dari' => ['belum_dimulai', 'sedang_dikerjakan', 'menunggu_review', 'revisi'],
            'ke' => 'dibatalkan',
            'aktor' => 'ketua_atau_dosen',
            'syarat' => null,
        ],
    ];

    public function buat(Kelompok $kelompok, array $data): Tugas
    {
        $this->pastikanAnggota($kelompok, (int) $data['penanggung_jawab_id']);

        return Tugas::create([
            'kelompok_id' => $kelompok->id,
            'judul' => $data['judul'],
            'bobot' => $data['bobot'],
            'tenggat' => $data['tenggat'],
            'penanggung_jawab_id' => $data['penanggung_jawab_id'],
            'status' => 'belum_dimulai',
        ]);
    }

    public function ubah(Tugas $tugas, array $data): Tugas
    {
        if ($tugas->isTutup()) {
            throw new DomainException('Tugas yang sudah Selesai atau Dibatalkan tidak dapat diubah.');
        }

        $this->pastikanAnggota($tugas->kelompok, (int) $data['penanggung_jawab_id']);

        $tugas->update([
            'judul' => $data['judul'],
            'bobot' => $data['bobot'],
            'tenggat' => $data['tenggat'],
            'penanggung_jawab_id' => $data['penanggung_jawab_id'],
        ]);

        return $tugas;
    }

    /**
     * Daftar aksi yang boleh dilihat dan dijalankan aktor pada status tugas saat ini.
     */
    public function aksiTersedia(Tugas $tugas, User $aktor): array
    {
        $aksi = [];

        foreach (self::TRANSISI as $event => $aturan) {
            if (! in_array($tugas->status, $aturan['dari'], true)) {
                continue;
            }

            if (! $this->berwenang($tugas, $aturan['aktor'], $aktor)) {
                continue;
            }

            if ($aturan['syarat'] === 'ada_kontribusi' && $tugas->kontribusi()->doesntExist()) {
                continue;
            }

            $aksi[] = [
                'event' => $event,
                'label' => $aturan['label'],
                'butuh_catatan' => $aturan['syarat'] === 'catatan',
            ];
        }

        return $aksi;
    }

    public function transisi(Tugas $tugas, string $event, User $aktor, ?string $catatan = null): Tugas
    {
        if (! isset(self::TRANSISI[$event])) {
            throw new DomainException('Aksi tidak dikenal.');
        }

        $aturan = self::TRANSISI[$event];

        if (! in_array($tugas->status, $aturan['dari'], true)) {
            throw new DomainException('Aksi ini tidak bisa dilakukan pada status tugas saat ini.');
        }

        if (! $this->berwenang($tugas, $aturan['aktor'], $aktor)) {
            throw new DomainException('Anda tidak berwenang melakukan aksi ini.');
        }

        if ($aturan['syarat'] === 'ada_kontribusi' && $tugas->kontribusi()->doesntExist()) {
            throw new DomainException('Catat kontribusi terlebih dahulu sebelum mengajukan review.');
        }

        if ($aturan['syarat'] === 'catatan' && blank($catatan)) {
            throw new DomainException('Catatan revisi wajib diisi.');
        }

        return DB::transaction(function () use ($tugas, $event, $aturan, $aktor, $catatan) {
            $dari = $tugas->status;

            $tugas->update([
                'status' => $aturan['ke'],
                'catatan_revisi' => $event === 'minta_revisi' ? $catatan : $tugas->catatan_revisi,
            ]);

            RiwayatStatusTugas::create([
                'tugas_id' => $tugas->id,
                'dari' => $dari,
                'ke' => $aturan['ke'],
                'user_id' => $aktor->id,
                'catatan' => $catatan,
            ]);

            return $tugas->fresh();
        });
    }

    private function berwenang(Tugas $tugas, string $aturanAktor, User $aktor): bool
    {
        $kelompok = $tugas->kelompok;
        $kelompok->loadMissing('proyek.mataKuliah');

        return match ($aturanAktor) {
            'penanggung_jawab' => (int) $tugas->penanggung_jawab_id === (int) $aktor->id,
            'ketua' => $kelompok->adalahKetua($aktor),
            'ketua_atau_dosen' => $kelompok->adalahKetua($aktor)
                || (int) $kelompok->proyek->mataKuliah->dosen_id === (int) $aktor->id,
            default => false,
        };
    }

    private function pastikanAnggota(Kelompok $kelompok, int $userId): void
    {
        if (! $kelompok->anggota()->where('users.id', $userId)->exists()) {
            throw new DomainException('Penanggung jawab harus anggota kelompok ini.');
        }
    }
}
