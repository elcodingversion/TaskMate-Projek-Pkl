<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GuruMapelSeeder extends Seeder
{
    public function run(): void
    {
        // ASUMSI DATA DI DATABASE SAAT INI (sesuai Seeder sebelumnya):
        // Guru ID: 2(B.Indo), 3(MTK), 4(IPS), 5(IPA), 6(Inggris), 7(Senbud), 8(Penjas)
        // Mapel ID: 1(B.Indo), 2(MTK), 3(IPS), 4(IPA), 5(Inggris), 6(Senbud), 7(Penjas)
        
        // Buat array assignment 1 Guru <-> 1 Mapel
        $assignments = [
            // Guru B. Indo (ID 2) mengajar B. Indo (ID 1)
            ['guru_id' => 2, 'mapel_id' => 1], 
            
            // Guru MTK (ID 3) mengajar MTK (ID 2)
            ['guru_id' => 3, 'mapel_id' => 2], 
            
            // Guru IPS (ID 4) mengajar IPS (ID 3)
            ['guru_id' => 4, 'mapel_id' => 3], 
            
            // Guru IPA (ID 5) mengajar IPA (ID 4)
            ['guru_id' => 5, 'mapel_id' => 4], 
            
            // Guru B. Inggris (ID 6) mengajar B. Inggris (ID 5)
            ['guru_id' => 6, 'mapel_id' => 5], 
            
            // Guru Seni Budaya (ID 7) mengajar Seni Budaya (ID 6)
            ['guru_id' => 7, 'mapel_id' => 6],
            
            // Guru Penjas (ID 8) mengajar Pendidikan Jasmani (ID 7)
            ['guru_id' => 8, 'mapel_id' => 7],
        ];
        
        // Masukkan semua data assignment 1:1 ke tabel pivot
        DB::table('guru_mapel')->insert($assignments);
    }
}