<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tugas;
use App\Models\JawabanTugas; 
use App\Http\Controllers\Controller; 
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class SiswaController extends Controller
{
    // METHOD UTAMA: DASHBOARD SISWA
    public function dashboard()
    {
        $siswa = Auth::user();
        $kelasSiswa = $siswa->kelas ?? null; 
        $siswaId = $siswa->id;

        // Data default jika tidak ada kelas
        $tugasAktif = collect([]);
        $riwayatSubmission = collect([]);
        $stats = [
            'tugas_aktif' => 0,
            'tugas_selesai' => 0,
            'belum_dikerjakan' => 0,
            'tugas_baru' => 0, 
            'selesai_minggu_ini' => 0,
            'dikurangi_dari_kemarin' => 0,
        ];

        if ($kelasSiswa) {
            // 1. Ambil ID Tugas yang SUDAH dikumpulkan oleh siswa ini
            $tugasSelesaiIDs = JawabanTugas::where('siswa_id', $siswaId)
                                            ->pluck('tugas_id')
                                            ->toArray();

            // 2. Ambil SEMUA Tugas yang DITUJUKAN untuk kelas siswa ini
            $semuaTugasKelas = Tugas::with('mapel')
                                        ->where('kelas', $kelasSiswa)
                                        ->orderBy('deadline', 'asc')
                                        ->get();
            
            // 3. Filter Tugas Aktif (Belum dikumpulkan)
            $tugasAktif = $semuaTugasKelas->filter(function ($tugas) use ($tugasSelesaiIDs) {
                return !in_array($tugas->id, $tugasSelesaiIDs);
            })->take(5); // Hanya tampilkan 5 teratas di dashboard

            // 4. Ambil Riwayat Submission untuk tabel Riwayat
            $riwayatSubmission = JawabanTugas::with(['tugas', 'tugas.mapel']) 
                                                 ->where('siswa_id', $siswaId)
                                                 ->orderBy('created_at', 'desc')
                                                 ->get();

            // 5. Hitung Statistik
            $totalTugasKelas = $semuaTugasKelas->count();
            $tugasSelesaiCount = count($tugasSelesaiIDs);

            $stats = [
                'tugas_aktif' => $totalTugasKelas, 
                'tugas_selesai' => $tugasSelesaiCount,
                'belum_dikerjakan' => $totalTugasKelas - $tugasSelesaiCount,
                'tugas_baru' => Tugas::where('kelas', $kelasSiswa)->where('created_at', '>=', Carbon::now()->subDays(7))->count(),
                'selesai_minggu_ini' => $riwayatSubmission->where('created_at', '>=', Carbon::now()->startOfWeek())->count(),
                'dikurangi_dari_kemarin' => 0, 
            ];
            
            // 6. Tentukan status_penilaian untuk display di tabel tugasAktif
            foreach ($tugasAktif as $tugas) {
                if (Carbon::now()->greaterThan($tugas->deadline)) {
                    $tugas->status_penilaian = 'Terlambat';
                } else {
                    $tugas->status_penilaian = 'Belum Dikerjakan';
                }
            }
        }
        
        // Kirim semua variabel yang dibutuhkan view
        return view('siswa.dashboard', compact('tugasAktif', 'riwayatSubmission', 'stats')); 
    }

    // METHOD LAIN YANG DITUNJUKKAN DI RUTE
    
    public function submission()
    {
        // Logika untuk Route: siswa.submission.index
        $siswaId = Auth::id();
        $submissions = JawabanTugas::with(['tugas', 'tugas.mapel']) 
                                    ->where('siswa_id', $siswaId)
                                    ->latest()
                                    ->paginate(10);
        return view('siswa.submission.index', compact('submissions'));
    }

    /**
     * Menampilkan halaman profil Siswa. (Route: siswa.profile)
    
     */
    public function profile()
    {
        // Eager load detail siswa jika Anda mengimplementasikan hasOne
        $siswa = Auth::user(); 
        
        // Asumsi View Profil Siswa Anda ada di resources/views/siswa/profile.blade.php
        return view('siswa.profile', compact('siswa'));
    }
}