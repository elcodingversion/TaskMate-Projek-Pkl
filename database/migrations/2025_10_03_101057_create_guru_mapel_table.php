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
        Schema::create('guru_mapel', function (Blueprint $table) {
            // Kita HAPUS $table->id() dan $table->timestamps() dari sini.
            
            // 1. Foreign Key ke tabel 'users' (Ini adalah ID Guru)
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade'); 
            
            // 2. Foreign Key ke tabel 'mata_pelajaran' (Ini adalah ID Mapel)
            $table->foreignId('mapel_id')->constrained('mata_pelajaran')->onDelete('cascade');
            
            // 3. Mengatur kedua kolom ini sebagai Primary Key gabungan
            // Ini memastikan Guru yang sama tidak bisa terikat ke Mapel yang sama dua kali.
            $table->primary(['guru_id', 'mapel_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guru_mapel');
    }
};