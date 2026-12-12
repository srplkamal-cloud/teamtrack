<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('npm', 20)->nullable()->unique()->after('email');
            $table->enum('role', ['mahasiswa', 'dosen', 'admin'])->default('mahasiswa')->after('npm');
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['npm']);
            $table->dropColumn(['npm', 'role', 'is_active']);
        });
    }
};
