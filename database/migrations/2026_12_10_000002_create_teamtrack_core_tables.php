<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->foreignId('dosen_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->cascadeOnDelete();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('kelompok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proyek_id')->constrained('proyek')->cascadeOnDelete();
            $table->string('nama', 50);
            $table->timestamps();
        });

        Schema::create('anggota_kelompok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_id')->constrained('kelompok')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('peran', ['ketua', 'anggota'])->default('anggota');
            $table->timestamps();

            $table->unique(['kelompok_id', 'user_id']);
        });

        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_id')->constrained('kelompok')->cascadeOnDelete();
            $table->string('judul');
            $table->unsignedTinyInteger('bobot')->default(1);
            $table->date('tenggat')->nullable();
            $table->foreignId('penanggung_jawab_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', [
                'belum_dimulai',
                'sedang_dikerjakan',
                'menunggu_review',
                'revisi',
                'selesai',
                'dibatalkan',
            ])->default('belum_dimulai');
            $table->timestamps();
        });

        Schema::create('kontribusi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('jam', 5, 2);
            $table->text('deskripsi');
            $table->enum('status', ['diajukan', 'terverifikasi', 'ditolak', 'disanggah', 'ditolak_final'])
                ->default('diajukan');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontribusi');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('anggota_kelompok');
        Schema::dropIfExists('kelompok');
        Schema::dropIfExists('proyek');
        Schema::dropIfExists('mata_kuliah');
    }
};
