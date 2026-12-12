<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanggahanKontribusi extends Model
{
    protected $table = 'sanggahan_kontribusi';

    protected $fillable = [
        'kontribusi_id',
        'user_id',
        'alasan',
        'status',
        'diputuskan_oleh',
        'catatan_putusan',
        'tanggal_putusan',
    ];

    protected $casts = [
        'tanggal_putusan' => 'datetime',
    ];

    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DITOLAK = 'ditolak';

    public function kontribusi()
    {
        return $this->belongsTo(Kontribusi::class, 'kontribusi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function diputuskanOleh()
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }
}
