<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('jadwals', function (Blueprint $table) {
        $table->id('id_jadwal');
        
        // Pastikan menggunakan unsignedBigInteger di sini:
        $table->unsignedBigInteger('id_user'); 
        
        $table->string('mata_pelajaran');
        $table->string('kelas'); 
        $table->string('hari');  
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->timestamps();

        // Relasi foreign key ke tabel users
        $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
