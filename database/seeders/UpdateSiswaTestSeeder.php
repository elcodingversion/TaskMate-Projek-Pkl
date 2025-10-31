<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan menggunakan Model User

class UpdateSiswaTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari user yang bernama 'Siswa Test' atau memiliki email tertentu
        $siswaTest = User::where('name', 'Siswa Test')
                         ->where('role', 'siswa')
                         ->first();

        if ($siswaTest) {
            $siswaTest->update([
                // Ganti dengan nama kelas yang sesuai dengan data tugas kamu
                'kelas_siswa' => 'VII A', 
            ]);
            $this->command->info('Data kelas_siswa untuk Siswa Test berhasil diperbarui menjadi VII A.');
        } else {
            $this->command->warn('User "Siswa Test" tidak ditemukan.');
        }
    }
}