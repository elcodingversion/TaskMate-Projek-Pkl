<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\JawabanTugas; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class SiswaTugasController extends Controller
{
    /**
     * 1. Menampilkan daftar semua tugas yang difilter berdasarkan kelas siswa.
     */
    public function index(Request $request)
    {
        $siswa = Auth::user();
        $kelasSiswa = $siswa->kelas ?? null; 
        $siswaId = $siswa->id;

        $tugas = new LengthAwarePaginator(collect([]), 0, 10, 1);
        $totalTugas = 0;
        $tugasSelesai = 0;
        $tugasBelum = 0;
        
        if (empty($kelasSiswa)) {
            return view('siswa.tugas.index', compact('tugas', 'totalTugas', 'tugasSelesai', 'tugasBelum'));
        }
        
        $query = Tugas::with('mapel')->where('kelas', $kelasSiswa); 
        
        // ... (Logika sorting dan searching) ...
        $sort = $request->input('sort', 'terdekat');
        if ($sort == 'terdekat') {
            $query->orderBy('deadline', 'asc');
        } elseif ($sort == 'terbaru') {
            $query->orderBy('deadline', 'desc');
        }
        
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }
        
        $tugas = $query->paginate(10);
        
        $totalTugas = $tugas->total();
        $tugasCollection = $tugas->getCollection(); 
        
        // Cek status tugas siswa
        foreach ($tugasCollection as $task) {
            $jawaban = JawabanTugas::where('tugas_id', $task->id)->where('siswa_id', $siswaId)->first();
            
            if ($jawaban) {
                $task->status = 'sudah';
                $tugasSelesai++;
            } else {
                if (Carbon::now()->greaterThan($task->deadline)) {
                    $task->status = 'terlambat';
                } else {
                    $task->status = 'belum';
                    $tugasBelum++;
                }
            }
        }
        
        // ... (Logika filtering status [sudah/belum] dan pagination DIBIARKAN SAMA) ...
        if ($request->filled('status') && $request->status != 'semua') {
            $filteredCollection = $tugasCollection->filter(function ($task) use ($request) {
                return $task->status == $request->status;
            });

            $currentPage = LengthAwarePaginator::resolveCurrentPage(); 
            $perPage = 10;
            $currentItems = $filteredCollection->slice(($currentPage - 1) * $perPage, $perPage);

            $tugas = new LengthAwarePaginator(
                $currentItems,
                $filteredCollection->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }
        
        return view('siswa.tugas.index', compact('tugas', 'totalTugas', 'tugasSelesai', 'tugasBelum'));
    }

    // -------------------------------------------------------------
    // Method Detail, Upload, dan Submit Jawaban
    // -------------------------------------------------------------
    
    public function detail(Tugas $tugas)
    {
        $submission = JawabanTugas::where('tugas_id', $tugas->id)->where('siswa_id', Auth::id())->first();
        $tugas->load('mapel'); 
        return view('siswa.tugas.detail', compact('tugas', 'submission'));
    }

    public function showUploadForm(Tugas $tugas)
    {
        $submission = JawabanTugas::where('tugas_id', $tugas->id)->where('siswa_id', Auth::id())->first();
        $tugas->load('mapel'); 
        return view('siswa.tugas.upload', compact('tugas', 'submission'));
    }

    public function submitJawaban(Request $request, Tugas $tugas)
    {
        $siswaId = Auth::id();
        // ... (Logika validasi, file upload, dan update submission sudah benar) ...
        
        $request->validate([
            'file_jawaban' => 'required|file|max:10240',
            'catatan' => 'nullable|string|max:500',
        ]);

        $submission = JawabanTugas::where('tugas_id', $tugas->id)->where('siswa_id', $siswaId)->first();
        $filePath = $request->file('file_jawaban')->store('jawaban_tugas', 'public'); 

        if ($submission) {
            if ($submission->file_jawaban_path && Storage::disk('public')->exists($submission->file_jawaban_path)) {
                Storage::disk('public')->delete($submission->file_jawaban_path);
            }
            
            $submission->update([
                'file_jawaban_path' => $filePath,
                'catatan_siswa' => $request->catatan,
                'tanggal_kumpul' => Carbon::now(),
                'status_koreksi' => 'Menunggu Koreksi', 
            ]);
            $message = 'Jawaban berhasil diunggah ulang dan direvisi!';
        } else {
            JawabanTugas::create([
                'tugas_id' => $tugas->id,
                'siswa_id' => $siswaId, 
                'file_jawaban_path' => $filePath,
                'catatan_siswa' => $request->catatan,
                'tanggal_kumpul' => Carbon::now(),
                'status_koreksi' => 'Menunggu Koreksi',
            ]);
            $message = 'Tugas berhasil dikumpulkan!';
        }
        
        return redirect()->route('siswa.tugas.index')->with('success', $message);
    }

    /**
     * 4. Menampilkan jawaban yang sudah dikumpulkan siswa. (siswa.tugas.jawaban)
     * Route: /siswa/tugas/{tugas}/jawaban
     */
    public function lihatJawaban(Tugas $tugas) 
    {
        $submission = JawabanTugas::where('tugas_id', $tugas->id)->where('siswa_id', Auth::id())->first();
        $tugas->load('mapel'); 
        return view('siswa.tugas.jawaban', compact('tugas', 'submission'));
    }
    /**
     * 5. Menampilkan detail submission siswa untuk tombol 'Lihat/Download'.
     * Route: siswa.submission.show
     */
    public function showSubmission(JawabanTugas $submission)
    {
        $submission->load('tugas.mapel'); 
        // Asumsi View yang tepat untuk menampilkan detail submission adalah 'siswa.submission.detail'
        return view('siswa.submission.detail', compact('submission')); 
    }

    public function lihatSubmissionDetail(JawabanTugas $submission)
    {
        $submission->load('tugas.mapel'); 
        return view('siswa.submission.detail', compact('submission'));
    }

    public function lihatNilai(JawabanTugas $submission)
    {
        $submission->load('tugas.mapel'); 
        return view('siswa.submission.nilai', compact('submission'));
    }
}