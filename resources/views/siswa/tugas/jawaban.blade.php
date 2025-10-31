{{-- resources/views/siswa/tugas/jawaban.blade.php --}}
@extends('layouts.siswa') 
{{-- Pastikan ini mengacu pada layout Siswa Anda --}}

@section('title', 'Jawaban Tugas Anda')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Jawaban Anda untuk Tugas: {{ $tugas->judul ?? 'N/A' }}</h2>
    
    @if ($submission)
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                Status Pengumpulan
            </div>
            <div class="card-body">
                <p>Dikumpulkan pada: {{ $submission->tanggal_kumpul ? \Carbon\Carbon::parse($submission->tanggal_kumpul)->format('d M Y H:i') : 'N/A' }}</p>
                <p>Catatan Siswa: {{ $submission->catatan_siswa ?? 'Tidak ada catatan.' }}</p>
                
                <hr>
                
                <h6 class="fw-semibold">File Jawaban:</h6>
                @if($submission->file_jawaban_path)
                    {{-- Asumsi Anda sudah menjalankan storage:link --}}
                    <a href="{{ Storage::url($submission->file_jawaban_path) }}" target="_blank" class="btn btn-success">
                        <i class="bi bi-download"></i> Unduh Jawaban
                    </a>
                @else
                    <p class="text-danger">File jawaban tidak ditemukan.</p>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-warning">Anda belum mengumpulkan jawaban untuk tugas ini.</div>
        <a href="{{ route('siswa.tugas.upload', $tugas->id) }}" class="btn btn-primary">Kembali ke Upload Form</a>
    @endif
</div>
@endsection