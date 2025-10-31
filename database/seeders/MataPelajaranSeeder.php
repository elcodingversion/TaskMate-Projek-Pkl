<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // WAJIB
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        // Kode ini HANYA memasukkan data, BUKAN mendefinisikan Model
        DB::table('mata_pelajaran')->insert([
            ['nama_mapel' => 'Bahasa Indonesia'], // ID 1
            ['nama_mapel' => 'Matematika'],       // ID 2
            ['nama_mapel' => 'IPS'],              // ID 3
            ['nama_mapel' => 'IPA'],              // ID 4
            ['nama_mapel' => 'Bahasa Inggris'],   // ID 5
            ['nama_mapel' => 'Seni Budaya'],      // ID 6
            ['nama_mapel' => 'Pendidikan Jasmani'],// ID 7
        ]);
    }
}