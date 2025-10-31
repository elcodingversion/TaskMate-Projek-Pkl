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
        Schema::table('tugas', function (Blueprint $table) {
            // Menambahkan kolom string 'status_penilaian' dengan nilai default 'belum'.
            // Menggunakan after('deadline') agar kolom diletakkan setelah kolom 'deadline' (opsional).
            $table->string('status_penilaian')->default('belum')->after('deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // Menghapus kolom 'status_penilaian' saat rollback.
            $table->dropColumn('status_penilaian');
        });
    }
};