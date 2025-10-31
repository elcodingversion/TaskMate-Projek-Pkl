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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            
            // 1. Foreign Key ke tabel users (Siswa yang melakukan submit)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            // 2. Foreign Key ke tabel tugas
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            
            // Kolom untuk path file atau jawaban teks
            $table->string('file_path')->nullable(); 
            
            // Kolom status submission (Misal: Dikumpulkan, Dikoreksi)
            $table->string('status')->default('Dikumpulkan'); 
            
            // Kolom nilai
            $table->integer('nilai')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};