<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelompok', function (Blueprint $table) {
            // Periode peer review dibuka dan ditutup oleh dosen pengampu (lampiran 3.3).
            $table->boolean('peer_review_dibuka')->default(false)->after('kapasitas');
        });
    }

    public function down(): void
    {
        Schema::table('kelompok', function (Blueprint $table) {
            $table->dropColumn('peer_review_dibuka');
        });
    }
};
