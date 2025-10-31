<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tugas; 
use App\Models\User;
use App\Models\JawabanTugas; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon; 

class LaporanController extends Controller
{
    /**
     * Helper untuk mengambil nama Mapel tunggal yang diajar Guru.
     */
    protected function getGuruMapelInfo()
    {
        $guru = Auth::user();
        $mapelInfo = $guru->mataPelajaran->first(); 
        
        $namaMapel = $mapelInfo ? $mapelInfo->nama_mapel : 'Tidak Terikat';
        
        return [
            'namaMapelGuru' => $namaMapel,
        ];
    }

    public function index(Request $request)
    {
        $guruId = Auth::id();
        $dataMapel = $this->getGuruMapelInfo();

        // 1. Ambil ID Semua Tugas yang Dibuat oleh Guru ini
        $tugasDibuat = Tugas::where('user_id', $guruId)->get();
        $tugasDibuatGuruIds = $tugasDibuat->pluck('id');

        // 2. Query Utama
        $totalTugas = $tugasDibuat->count();
        $kelasDiajar = $tugasDibuat->pluck('kelas')->unique();
        
        // Total Siswa yang TERCATAT 
        $totalSiswa = User::where('role', 'siswa')->whereIn('kelas', $kelasDiajar)->count(); 
        
        // Tugas Baru Minggu Ini 
        $tugasBaruMingguIni = Tugas::where('user_id', $guruId)->where('created_at', '>=', now()->subWeek())->count();
        
        // Hitung Submission yang Menunggu Koreksi
        $submissionMenungguKoreksi = JawabanTugas::whereIn('tugas_id', $tugasDibuatGuruIds)->where('status_koreksi', 'Menunggu Koreksi')->count();

        // Hitung Submission Hari Ini
        $laporanHariIni = JawabanTugas::whereIn('tugas_id', $tugasDibuatGuruIds)->whereDate('created_at', Carbon::today())->count();
        
        // LOGIKA PERSENTASE TUGAS SELESAI
        $totalSubmissionMasuk = JawabanTugas::whereIn('tugas_id', $tugasDibuatGuruIds)->count();
        $totalSubmissionDiharapkan = 0;
        
        $siswaPerKelas = User::where('role', 'siswa')->whereIn('kelas', $kelasDiajar)
                             ->groupBy('kelas')->select('kelas', DB::raw('count(*) as total'))->pluck('total', 'kelas');

        foreach ($tugasDibuat as $tugas) {
            $jumlahSiswaDiKelas = $siswaPerKelas[$tugas->kelas] ?? 0;
            $totalSubmissionDiharapkan += $jumlahSiswaDiKelas;
        }

        $tugasSelesaiPercentage = 0; 
        if ($totalSubmissionDiharapkan > 0) {
            $tugasSelesaiPercentage = round(($totalSubmissionMasuk / $totalSubmissionDiharapkan) * 100, 1);
        }
        
        // Hitung Kartu Statistik
        $sudahMengumpulkan = $totalSubmissionMasuk;
        $belumMengumpulkan = $totalSubmissionDiharapkan - $sudahMengumpulkan;
        if ($belumMengumpulkan < 0) { $belumMengumpulkan = 0; }
        
        // 2. DATA UNTUK TABEL: SUBMISSION TERBARU
        $submissions = JawabanTugas::with(['tugas', 'siswa'])
                                             ->whereIn('tugas_id', $tugasDibuatGuruIds)
                                             ->orderBy('created_at', 'desc')->get();

        // Siapkan data untuk view Detail Submission Siswa
        foreach ($submissions as $submission) {
            $submission->nama_siswa = $submission->siswa->name ?? 'Siswa Dihapus';
            $submission->kelas = $submission->siswa->kelas ?? '-'; 
            $submission->judul_tugas = $submission->tugas->judul ?? 'Tugas Dihapus';
            $submission->status = $submission->status_koreksi; 
        }

        // 🔥 PERBAIKAN AKHIR: INISIALISASI VARIABEL YANG DIMINTA VIEW
        $tugasBelumDinilai = collect([]); // Mengatasi Undefined variable
        $tugasSudahDinilai = collect([]); // Mengatasi Undefined variable
        
        // 3. KIRIM SEMUA VARIABEL KE VIEW
        return view('admin.laporan.index', array_merge(
            compact(
                'submissions',
                'tugasBelumDinilai', 
                'tugasSudahDinilai', 
                'totalTugas', 
                'totalSiswa', 
                'tugasBaruMingguIni', 
                'laporanHariIni',
                'tugasSelesaiPercentage', 
                'sudahMengumpulkan', 
                'belumMengumpulkan', 
                'submissionMenungguKoreksi'
            ),
            $dataMapel 
        ));
    }

    /**
     * Menampilkan detail Jawaban Tugas (Submission) siswa.
     * Rute yang ditangani: 'admin.submission.view'
     */
    public function viewSubmission(JawabanTugas $jawaban_tugas)
    {
        $jawaban_tugas->load('tugas', 'siswa'); 
        return view('admin.laporan.submission_detail', compact('jawaban_tugas'));
    }
    
    /**
     * Menampilkan form untuk mengoreksi dan menilai Jawaban Tugas.
     * Rute yang ditangani: 'admin.submission.edit'
     */
    public function editSubmission(JawabanTugas $jawaban_tugas)
    {
        $jawaban_tugas->load('tugas', 'siswa'); 
        return view('admin.laporan.edit_submission', compact('jawaban_tugas'));
    }

    /**
     * Memproses dan menyimpan nilai yang diberikan Guru.
     * Rute yang ditangani: 'admin.submission.update'
     */
    public function updateSubmission(Request $request, JawabanTugas $jawaban_tugas)
    {
        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'catatan_guru' => 'nullable|string|max:500',
        ]);

        $jawaban_tugas->update([
            'nilai' => $request->nilai,
            'catatan_guru' => $request->catatan_guru,
            'status_koreksi' => 'Sudah Dinilai',
        ]);
        
        return redirect()->route('admin.laporan.index')->with('success', 'Nilai tugas berhasil disimpan!');
    }
    
    /**
     * Method index untuk Penilaian Tugas oleh Admin (admin.nilai.tugas)
     */
    public function indexNilaiTugas(Tugas $tugas) 
    {
        // Contoh: Ambil semua submission untuk tugas ini
        $submissions = JawabanTugas::with('siswa')->where('tugas_id', $tugas->id)->get();
        return view('admin.nilai.index', compact('tugas', 'submissions'));
    }
}