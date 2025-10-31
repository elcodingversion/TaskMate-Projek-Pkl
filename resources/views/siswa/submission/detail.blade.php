{{-- resources/views/siswa/submission/detail.blade.php --}}
@extends('layouts.siswa') 
{{-- Pastikan ini mengacu pada layout Siswa Anda --}}

@section('title', 'Detail Jawaban Tugas')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Detail Jawaban: {{ $submission->tugas->judul ?? 'N/A' }}</h2>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold">Status: {{ $submission->status_koreksi }}</h5>
            <p>Dikumpulkan pada: {{ $submission->created_at->format('d M Y H:i') }}</p>
            
            <hr>
            
            <h6 class="fw-semibold">File Jawaban:</h6>
            @if($submission->file_jawaban_path)
                {{-- Asumsi Anda telah membuat symbolic link ke storage/app/public --}}
                <a href="{{ Storage::url($submission->file_jawaban_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download"></i> Download File
                </a>
            @else
                <p class="text-danger">File jawaban tidak ditemukan.</p>
            @endif

            <h6 class="fw-semibold mt-4">Nilai:</h6>
            <p class="fs-4 fw-bold text-{{ $submission->nilai ? ($submission->nilai >= 75 ? 'success' : 'danger') : 'muted' }}">
                {{ $submission->nilai ?? 'Belum Dinilai' }}
            </p>
        </div>
    </div>
</div>
@endsection