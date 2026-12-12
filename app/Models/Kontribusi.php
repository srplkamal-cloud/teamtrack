<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontribusi extends Model
{
    protected $table = 'kontribusi';

    protected $fillable = [
        'tugas_id',
        'user_id',
        'tanggal',
        'jam',
        'deskripsi',
        'status',
        'alasan_penolakan',
        'diverifikasi_oleh',
        'tanggal_verifikasi',
        'batas_sanggahan',
        'bukti_path',
        'bukti_nama_asli',
        'bukti_mime',
        'bukti_ukuran',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam' => 'float',
        'tanggal_verifikasi' => 'datetime',
        'batas_sanggahan' => 'datetime',
    ];

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_TERVERIFIKASI = 'terverifikasi';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DISANGGAH = 'disanggah';
    public const STATUS_DITOLAK_FINAL = 'ditolak_final';

    public const LABEL_STATUS = [
        'diajukan' => 'Diajukan',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
        'disanggah' => 'Disanggah',
        'ditolak_final' => 'Ditolak Final',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function sanggahan()
    {
        return $this->hasMany(SanggahanKontribusi::class, 'kontribusi_id');
    }

    public function punyaBukti(): bool
    {
        return $this->bukti_path !== null;
    }

    /**
     * Sanggahan hanya bisa diajukan jika status Ditolak, masih dalam batas waktu,
     * dan belum pernah disanggah.
     */
    public function bisaDisanggah(): bool
    {
        return $this->status === self::STATUS_DITOLAK
            && $this->batas_sanggahan !== null
            && now()->lte($this->batas_sanggahan)
            && ! $this->sanggahan()->exists();
    }
}
