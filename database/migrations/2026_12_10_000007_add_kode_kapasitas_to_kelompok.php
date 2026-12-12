<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelompok', function (Blueprint $table) {
            $table->string('kode_undangan', 8)->nullable()->unique()->after('nama');
            $table->unsignedTinyInteger('kapasitas')->default(4)->after('kode_undangan');
        });

        // Kelompok yang sudah ada mendapat kode undangan acak.
        DB::table('kelompok')->orderBy('id')->pluck('id')->each(function ($id) {
            DB::table('kelompok')->where('id', $id)->update([
                'kode_undangan' => Str::upper(Str::random(8)),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('kelompok', function (Blueprint $table) {
            $table->dropUnique(['kode_undangan']);
            $table->dropColumn(['kode_undangan', 'kapasitas']);
        });
    }
};
