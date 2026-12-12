<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'kelompok_id',
        'user_id',
        'nilai_dosen',
        'umpan_balik',
        'dinilai_oleh',
    ];

    protected $casts = [
        'nilai_dosen' => 'float',
    ];
}
