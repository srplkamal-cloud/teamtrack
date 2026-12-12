<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $table = 'proyek';

    protected $fillable = ['mata_kuliah_id', 'nama'];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    public function kelompok()
    {
        return $this->hasMany(Kelompok::class, 'proyek_id');
    }
}
