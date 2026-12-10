<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunci_presensi', function (Blueprint $table) {
            if (!Schema::hasColumn('kunci_presensi', 'jam_mulai')) {
                $table->time('jam_mulai')->nullable()->after('tanggal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kunci_presensi', function (Blueprint $table) {
            if (Schema::hasColumn('kunci_presensi', 'jam_mulai')) {
                $table->dropColumn('jam_mulai');
            }
        });
    }
};