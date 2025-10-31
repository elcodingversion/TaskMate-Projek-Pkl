<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\MataPelajaranSeeder;
use Database\Seeders\GuruMapelSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Panggil Seeder untuk membuat data Mapel
        $this->call([
            MataPelajaranSeeder::class,
        ]); 

        // 2. BUAT SEMUA DATA USER (GURU)
        // Kita membuat 7 akun Guru dengan email dan ID unik (ID 2 sampai 8)
        
        // Guru B. Indo (ID 2)
        User::factory()->create(['id' => 2, 'name' => 'Guru B. Indo', 'email' => 'indo@guru.com', 'role' => 'admin', 'password' => bcrypt('password')]);
        
        // Guru Matematika (ID 3)
        User::factory()->create(['id' => 3, 'name' => 'Guru Matematika', 'email' => 'mtk@guru.com', 'role' => 'admin', 'password' => bcrypt('password')]);
        
        // Guru IPS (ID 4)
        User::factory()->create(['id' => 4, 'name' => 'Guru IPS', 'email' => 'ips@guru.com', 'role' => 'admin', 'password' => bcrypt('password')]);
        
        // Guru IPA (ID 5)
        User::factory()->create(['id' => 5, 'name' => 'Guru IPA', 'email' => 'ipa@guru.com', 'role' => 'admin', 'password' => bcrypt('password')]);
        
        // Guru B. Inggris (ID 6)
        User::factory()->create(['id' => 6, 'name' => 'Guru B. Inggris', 'email' => 'inggris@guru.com', 'role' => 'admin', 'password' => bcrypt('password')]);
        
        // Guru Seni Budaya (ID 7)
        User::factory()->create(['id' => 7, 'name' => 'Guru Seni Budaya', 'email' => 'senbud@guru.com', 'role' => 'admin', 'password' => bcrypt('password')]);
        
        // Guru Pendidikan Jasmani (ID 8)
        User::factory()->create(['id' => 8, 'name' => 'Guru Penjas', 'email' => 'penjas@guru.com', 'role' => 'admin', 'password' => bcrypt('password')]);
        
        // Buat satu akun Siswa (Opsional)
        User::factory()->create(['id' => 9, 'name' => 'Siswa Test', 'email' => 'siswa@test.com', 'role' => 'siswa', 'password' => bcrypt('password')]);

        
        // 3. BARU PANGGIL Seeder untuk mengikat Guru ke Mapel
        $this->call([
            GuruMapelSeeder::class,
        ]);
    }
}