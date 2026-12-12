<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    protected $table = 'kelompok';

    protected $fillable = ['proyek_id', 'nama'];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'proyek_id');
    }

    public function anggota()
    {
        return $this->belongsToMany(User::class, 'anggota_kelompok', 'kelompok_id', 'user_id')
            ->withPivot('peran')
            ->withTimestamps();
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'kelompok_id');
    }

    public function adalahAnggota(User $user): bool
    {
        return $this->anggota()->where('users.id', $user->id)->exists();
    }

    public function adalahKetua(User $user): bool
    {
        return $this->anggota()
            ->wherePivot('peran', 'ketua')
            ->where('users.id', $user->id)
            ->exists();
    }
}
