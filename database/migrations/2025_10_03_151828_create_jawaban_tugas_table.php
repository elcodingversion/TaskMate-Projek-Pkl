<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade'); // Menghubungkan ke tabel tugas
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade'); // Menghubungkan ke tabel users (siswa)
            $table->string('file_jawaban_path')->nullable(); // Path file yang di-upload
            $table->text('catatan_siswa')->nullable();
            $table->dateTime('tanggal_kumpul')->useCurrent();
            $table->integer('nilai')->nullable();
            $table->string('status_koreksi')->default('Menunggu Koreksi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_tugas');
    }
};