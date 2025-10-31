<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\User;
use App\Models\JawabanTugas; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon; 

class AdminController extends Controller
{
    /**
     * Helper untuk mengambil nama Mapel tunggal yang diajar Guru.
     */
    protected function getGuruMapelInfo()
    {
        $guru = Auth::user();
        $mapelInfo = $guru->mataPelajaran()->first();
        
        return $mapelInfo ? $mapelInfo->nama_mapel : 'Tidak Terikat';
    }

    /**
     * Show the application dashboard.
     * Mengambil data statistik dan submission yang perlu dikoreksi.
     */
    public function dashboard()
    {
        $guru = Auth::user();
        $guruId = $guru->id;
        $namaMapelGuru = $this->getGuruMapelInfo();
        
        // Tugas yang dibuat oleh Guru ini
        $tugasDibuat = Tugas::where('user_id', $guruId)->get();
        $tugasDibuatIds = $tugasDibuat->pluck('id');

        // 1. DATA STATISTIK UTAMA
        
        $totalTugas = $tugasDibuat->count();

        // Tentukan semua kelas yang ditugaskan oleh guru ini (dari kolom tugas.kelas)
        $kelasDiajar = $tugasDibuat->pluck('kelas')->unique();
        
        // Total Siswa di semua kelas yang diajar Guru ini
        $totalSiswa = User::where('role', 'siswa')
                             ->whereIn('kelas', $kelasDiajar)
                             ->count(); 
        
        // Tugas Baru Minggu Ini (Dibuat oleh Guru ini)
        $tugasBaruMingguIni = Tugas::where('user_id', $guruId)
                                       ->where('created_at', '>=', now()->subWeek())
                                       ->count();
        
        // Hitung Submission yang Menunggu Koreksi
        $submissionMenungguKoreksi = JawabanTugas::whereIn('tugas_id', $tugasDibuatIds)
                                                     ->where('status_koreksi', 'Menunggu Koreksi')
                                                     ->count();

        // Hitung Submission Hari Ini
        $laporanHariIni = JawabanTugas::whereIn('tugas_id', $tugasDibuatIds)
                                          ->whereDate('created_at', Carbon::today())
                                          ->count();
        
        // ==========================================================
        // PERBAIKAN LOGIKA PERSENTASE TUGAS SELESAI
        // ==========================================================
        
        $totalSubmissionMasuk = JawabanTugas::whereIn('tugas_id', $tugasDibuatIds)->count();
        $totalSubmissionDiharapkan = 0;
        
        //Mapping jumlah siswa per kelas yang relevan (Ganti 'kelas_siswa' -> 'kelas')
        $siswaPerKelas = User::where('role', 'siswa')
                             ->whereIn('kelas', $kelasDiajar)
                             ->groupBy('kelas') // Ganti 'kelas_siswa'
                             ->select('kelas', DB::raw('count(*) as total'))
                             ->pluck('total', 'kelas'); // Ganti 'kelas_siswa'

        // Hitung total Submission yang Diharapkan (denominator)
        foreach ($tugasDibuat as $tugas) {
            // Kolom $tugas->kelas adalah 'VII A', kita cocokkan dengan key dari $siswaPerKelas
            $jumlahSiswaDiKelas = $siswaPerKelas[$tugas->kelas] ?? 0;
            $totalSubmissionDiharapkan += $jumlahSiswaDiKelas;
        }

        $tugasSelesaiPercentage = 0; 
        if ($totalSubmissionDiharapkan > 0) {
            // Hitung persentase: (Aktual / Diharapkan) * 100
            $tugasSelesaiPercentage = round(($totalSubmissionMasuk / $totalSubmissionDiharapkan) * 100, 1);
        }
        
        // ==========================================================
        // END OF PERBAIKAN PERSENTASE
        // ==========================================================

        // 2. DATA UNTUK TABEL: SUBMISSION TERBARU
        
        // Submission Terbaru yang masuk ke tugas Guru ini (perlu dikoreksi)
        $latestSubmissions = JawabanTugas::with(['tugas', 'siswa'])
                                             ->whereIn('tugas_id', $tugasDibuatIds)
                                             ->where('status_koreksi', 'Menunggu Koreksi')
                                             ->orderBy('created_at', 'desc')
                                             ->limit(5)
                                             ->get();
        
        // Tugas Perlu Perhatian (Tugas yang deadline-nya dekat & dibuat oleh Guru ini)
        $tasksNeedingAttention = Tugas::where('user_id', $guruId)
                                          ->where('deadline', '>=', now())
                                          ->where('deadline', '<=', now()->addDays(7))
                                          ->withCount(['jawabanTugas as terkumpul_count'])
                                          ->orderBy('deadline', 'asc')
                                          ->limit(5)
                                          ->get();
                                          
        // Tambahkan atribut total_siswa ke tasksNeedingAttention
        $tasksNeedingAttention = $tasksNeedingAttention->map(function ($task) use ($siswaPerKelas) {
            $task->total_siswa = $siswaPerKelas[$task->kelas] ?? 0;
            return $task;
        });

        // 3. KIRIM SEMUA VARIABEL KE VIEW
        return view('admin.dashboard', compact(
            'totalTugas', 
            'totalSiswa', 
            'tugasBaruMingguIni', 
            'laporanHariIni',
            'tugasSelesaiPercentage', 
            'latestSubmissions', 
            'tasksNeedingAttention',
            'namaMapelGuru',
            'submissionMenungguKoreksi' 
        ));
    }
}