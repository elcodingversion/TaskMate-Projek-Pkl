<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tugas; // Pastikan model Tugas diimpor
use App\Models\User;  // Asumsi model User ada
// use App\Models\Submission; // Asumsi model Submission ada

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Data Statistik Utama
        $totalTugas = Tugas::count();
        // Asumsi role siswa adalah 'siswa'
        $totalSiswa = User::where('role', 'siswa')->count(); 
        
        // Contoh data placeholder atau logika kompleks
        $tugasBaruMingguIni = Tugas::where('created_at', '>=', now()->subWeek())->count();
        
        // 2. Ambil Submission Terbaru (Data untuk Tabel Kiri)
        $latestSubmissions = Tugas::latest()->limit(5)->get(); 

        // 3. Ambil Tugas Perlu Perhatian (Data untuk Tabel Kanan)
        $tasksNeedingAttention = Tugas::where('deadline', '<', now()->addDays(7))
                                    ->orderBy('deadline')
                                    ->limit(3)
                                    ->get();

        // 4. Hitung Persentase (Contoh Placeholder)
        // Logika nyata membutuhkan data Submission dan Total Siswa
        $tugasSelesaiPercentage = 75; 
        $laporanHariIni = 15; // 
        
        // Kirim semua data ke view
        return view('admin.dashboard', compact(
            'totalTugas', 
            'totalSiswa', 
            'tugasBaruMingguIni', 
            'tugasSelesaiPercentage',
            'laporanHariIni',
            'latestSubmissions',
            'tasksNeedingAttention'
        ));
    }
}