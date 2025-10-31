<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // 1. Hapus kolom 'mata_pelajaran' yang lama (string)
            $table->dropColumn('mata_pelajaran'); 
            
            // 2. Tambahkan kolom 'mapel_id' sebagai Foreign Key yang baru
            // ->constrained('mata_pelajaran') harus merujuk ke tabel Mapel yang baru kamu buat
            $table->foreignId('mapel_id')->nullable()->after('user_id')->constrained('mata_pelajaran')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // Rollback (Undo): hapus Foreign Key jika terjadi rollback
            $table->dropConstrainedForeignId('mapel_id');
            
            // Rollback: kembalikan kolom string lama (opsional, tapi bagus untuk rollback)
            $table->string('mata_pelajaran')->nullable()->after('user_id'); 
        });
    }
};