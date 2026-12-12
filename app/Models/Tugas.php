<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'kelompok_id',
        'judul',
        'bobot',
        'tenggat',
        'penanggung_jawab_id',
        'status',
        'catatan_revisi',
    ];

    protected $casts = [
        'tenggat' => 'date',
    ];

    public const LABEL_STATUS = [
        'belum_dimulai' => 'Belum Dimulai',
        'sedang_dikerjakan' => 'Sedang Dikerjakan',
        'menunggu_review' => 'Menunggu Review',
        'revisi' => 'Revisi',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const STATUS_TUTUP = ['selesai', 'dibatalkan'];

    public function kelompok()
    {
        return $this->belongsTo(Kelompok::class, 'kelompok_id');
    }

    public function penanggungJawab()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    public function kontribusi()
    {
        return $this->hasMany(Kontribusi::class, 'tugas_id');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatStatusTugas::class, 'tugas_id')->latest();
    }

    public function isTutup(): bool
    {
        return in_array($this->status, self::STATUS_TUTUP, true);
    }

    /**
     * Terlambat dihitung dari tenggat, bukan disimpan sebagai status (lihat dokumen, bagian 5.1).
     */
    public function isTerlambat(): bool
    {
        return $this->tenggat !== null
            && ! $this->isTutup()
            && $this->tenggat->lt(now()->startOfDay());
    }
}
