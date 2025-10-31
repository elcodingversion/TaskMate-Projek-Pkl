<?php

namespace App\Http\Controllers\Admin;

// WAJIB: Tambahkan baris ini untuk memperbaiki Error Fatal
use App\Http\Controllers\Controller; 
// ---------------------------------
use App\Models\JawabanTugas; 

class NilaiController extends Controller
{
    // ... (method index jika ada)

    /**
     * Menampilkan detail submission (file dan catatan siswa) untuk dinilai.
     * Name: admin.submission.view
     */
    public function viewSubmission(JawabanTugas $submission)
    {
        $submission->load('tugas', 'siswa');
        
        // CATATAN: Buat view ini: resources/views/admin/submission/view.blade.php
        return view('admin.submission.view', compact('submission'));
    }

    /**
     * Menampilkan form untuk mengedit nilai submission.
     * Name: admin.submission.edit
     */
    public function editNilai(JawabanTugas $submission)
    {
        $submission->load('tugas', 'siswa');
        
        // CATATAN: Buat view ini: resources/views/admin/submission/edit.blade.php
        return view('admin.submission.edit', compact('submission'));
    }
    
    // ... method lain (misalnya updateNilai)
}