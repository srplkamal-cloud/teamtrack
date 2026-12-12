<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatusTugas extends Model
{
    protected $table = 'riwayat_status_tugas';

    protected $fillable = ['tugas_id', 'dari', 'ke', 'user_id', 'catatan'];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
