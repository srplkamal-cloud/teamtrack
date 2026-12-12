<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_MAHASISWA = 'mahasiswa';
    public const ROLE_DOSEN = 'dosen';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name',
        'email',
        'npm',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    public function isMahasiswa(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    /**
     * Kelompok pertama yang diikuti pengguna. Dipakai untuk link Tugas di sidebar.
     */
    public function kelompokUtama(): ?Kelompok
    {
        if ($this->isMahasiswa()) {
            return Kelompok::whereHas('anggota', fn($q) => $q->where('users.id', $this->id))->first();
        }

        if ($this->isDosen()) {
            return Kelompok::whereHas('proyek.mataKuliah', fn($q) => $q->where('dosen_id', $this->id))->first();
        }

        return null;
    }
}
