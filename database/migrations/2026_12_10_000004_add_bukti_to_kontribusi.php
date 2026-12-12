<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kontribusi', function (Blueprint $table) {
            // Path relatif di disk 'local' (storage/app/private). Database hanya menyimpan path, sesuai SDD.
            $table->string('bukti_path')->nullable()->after('alasan_penolakan');
            $table->string('bukti_nama_asli')->nullable()->after('bukti_path');
            $table->string('bukti_mime', 100)->nullable()->after('bukti_nama_asli');
            $table->unsignedInteger('bukti_ukuran')->nullable()->after('bukti_mime');
        });
    }

    public function down(): void
    {
        Schema::table('kontribusi', function (Blueprint $table) {
            $table->dropColumn(['bukti_path', 'bukti_nama_asli', 'bukti_mime', 'bukti_ukuran']);
        });
    }
};
