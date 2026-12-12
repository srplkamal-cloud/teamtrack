<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kontribusi', function (Blueprint $table) {
            $table->foreignId('diverifikasi_oleh')->nullable()->after('alasan_penolakan')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('tanggal_verifikasi')->nullable()->after('diverifikasi_oleh');
            $table->timestamp('batas_sanggahan')->nullable()->after('tanggal_verifikasi');
        });

        Schema::create('sanggahan_kontribusi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kontribusi_id')->constrained('kontribusi')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('alasan');
            $table->enum('status', ['diajukan', 'diterima', 'ditolak'])->default('diajukan');
            $table->foreignId('diputuskan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan_putusan')->nullable();
            $table->timestamp('tanggal_putusan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanggahan_kontribusi');

        Schema::table('kontribusi', function (Blueprint $table) {
            $table->dropForeign(['diverifikasi_oleh']);
            $table->dropColumn(['diverifikasi_oleh', 'tanggal_verifikasi', 'batas_sanggahan']);
        });
    }
};
