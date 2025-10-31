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
        Schema::create('tugas', function (Blueprint $table) {
            $table->id(); // ID unik untuk setiap tugas
            
            // Kolom untuk menghubungkan tugas dengan guru (user) yang membuatnya
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->string('judul'); // Kolom untuk judul tugas
            $table->text('deskripsi'); // Kolom untuk deskripsi lengkap
            $table->string('mata_pelajaran'); // Kolom untuk nama mata pelajaran
            $table->string('kelas'); // Kolom untuk kelas yang dituju
            $table->timestamp('deadline'); // Kolom untuk menyimpan tanggal & waktu deadline
            
            $table->timestamps(); // Otomatis membuat kolom created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};