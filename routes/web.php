<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ProfileController; // Digunakan untuk Admin dan umum
use App\Http\Controllers\SiswaTugasController;
use App\Http\Controllers\Admin\TugasController as AdminTugasController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\NilaiController;


// Rute untuk Halaman Landing Page (untuk guest/belum login)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// --- GRUP RUTE YANG MEMBUTUHKAN OTENTIKASI (LOGIN) ---
Route::middleware('auth')->group(function () {
    
    // ROUTE UTAMA DASHBOARD (Router Peran)
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('siswa.dashboard');
    })->name('dashboard');

    // ---------------------------------------------------------------------
    // GRUP RUTE KHUSUS UNTUK ADMIN
    // ---------------------------------------------------------------------
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard'); // admin.dashboard

        // Manajemen Tugas (CRUD)
        Route::resource('tugas', AdminTugasController::class);

        // Manajemen Laporan (CRUD)
        Route::resource('laporan', LaporanController::class);

        // Rute Khusus untuk Submission/Laporan
        Route::get('/submission/{jawaban_tugas}', [LaporanController::class, 'viewSubmission'])->name('submission.view');
        Route::get('/submission/{jawaban_tugas}/edit', [LaporanController::class, 'editSubmission'])->name('submission.edit');
        Route::put('/submission/{jawaban_tugas}', [LaporanController::class, 'updateSubmission'])->name('submission.update');
        
        // Rute Khusus untuk Penilaian
        Route::get('/nilai/tugas/{tugas}', [NilaiController::class, 'index'])->name('nilai.tugas');
        
        // RUTE PROFIL GURU (admin.profile.edit, admin.profile.update)
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); 
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); 
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); 
    });

    // ---------------------------------------------------------------------
    // GRUP RUTE KHUSUS UNTUK SISWA
    // ---------------------------------------------------------------------
    Route::middleware(['role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
        
        // Dashboard Siswa
        Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard'); // siswa.dashboard
        
        // Rute Tugas dan Submission Siswa
        Route::get('/submission', [SiswaController::class, 'submission'])->name('submission.index');
        Route::get('/tugas', [SiswaTugasController::class, 'index'])->name('tugas.index');
        Route::get('/tugas/{tugas}/detail', [SiswaTugasController::class, 'detail'])->name('tugas.detail');
        Route::get('/tugas/{tugas}/upload', [SiswaTugasController::class, 'showUploadForm'])->name('tugas.upload');
        Route::post('/tugas/{tugas}/submit', [SiswaTugasController::class, 'submitJawaban'])->name('tugas.submit');
        Route::get('/tugas/{tugas}/jawaban', [SiswaTugasController::class, 'lihatJawaban'])->name('tugas.jawaban');
        
        // 🔥 TAMBAHAN WAJIB: Rute untuk melihat/download Submission
        Route::get('/submission/{submission}/show', [SiswaTugasController::class, 'showSubmission'])->name('submission.show'); 
        
        // Rute Detail Submission & Nilai
        Route::get('/submission/{submission}/detail', [SiswaTugasController::class, 'lihatSubmissionDetail'])->name('submission.detail');
        Route::get('/submission/{submission}/nilai', [SiswaTugasController::class, 'lihatNilai'])->name('submission.nilai');
        
        // Rute Profil Siswa (Show View)
        Route::get('/profile', [SiswaController::class, 'profile'])->name('profile'); // siswa.profile
        
        // 🔥 TAMBAHAN WAJIB: Rute untuk Update dan Delete Profil Siswa (route siswa.profile.update)
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); 
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); 
    });
});


// Rute untuk otentikasi (login, register, dll)
require __DIR__.'/auth.php';