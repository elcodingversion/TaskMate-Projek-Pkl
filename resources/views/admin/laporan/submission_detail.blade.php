{{-- resources/views/admin/laporan/submission_detail.blade.php --}}
@extends('layouts.admin') 

@section('title', 'Detail Jawaban Siswa')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Detail Jawaban: {{ $jawaban_tugas->tugas->judul ?? 'N/A' }}</h2>
    <p class="text-muted">Siswa: {{ $jawaban_tugas->siswa->name ?? 'N/A' }} (Kelas: {{ $jawaban_tugas->siswa->kelas ?? '-' }})</p>
    
    {{-- Status Nilai --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="card-title mb-1">Nilai Akhir:</h5>
                <p class="fs-2 fw-bold text-{{ $jawaban_tugas->nilai ? ($jawaban_tugas->nilai >= 75 ? 'success' : 'danger') : 'muted' }}">
                    {{ $jawaban_tugas->nilai ?? 'Belum Dinilai' }}
                </p>
            </div>
            <div>
                {{-- Tombol Edit Nilai --}}
                <a href="{{ route('admin.submission.edit', $jawaban_tugas->id) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-square me-2"></i> Edit Nilai
                </a>
            </div>
        </div>
    </div>
    
    {{-- Detail Jawaban --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light fw-bold">Rincian Pengumpulan</div>
        <div class="card-body">
            <h6 class="fw-bold">File yang Dikumpulkan:</h6>
            @if($jawaban_tugas->file_jawaban_path)
                <a href="{{ Storage::url($jawaban_tugas->file_jawaban_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-download"></i> Download File Jawaban
                </a>
            @else
                <p class="text-danger">Siswa belum mengunggah file.</p>
            @endif
            
            <h6 class="fw-bold mt-4">Catatan Siswa:</h6>
            <p>{{ $jawaban_tugas->catatan_siswa ?? 'Tidak ada catatan dari siswa.' }}</p>
            
            <h6 class="fw-bold mt-4">Catatan Guru:</h6>
            <p class="text-success">{{ $jawaban_tugas->catatan_guru ?? 'Belum ada catatan dari Anda.' }}</p>

        </div>
    </div>
</div>
@endsection