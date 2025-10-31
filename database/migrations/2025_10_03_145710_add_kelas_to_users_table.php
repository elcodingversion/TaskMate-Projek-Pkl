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
        Schema::table('users', function (Blueprint $table) {
            // Kolom baru untuk menyimpan nama/kode kelas sebagai string
            // Formatnya harus sama persis dengan yang ada di Model Tugas (misal: "VII A")
            $table->string('kelas_siswa')
                  ->nullable() // Boleh kosong untuk user admin/guru
                  ->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom 'kelas_siswa' saat rollback
            $table->dropColumn('kelas_siswa');
        });
    }
};