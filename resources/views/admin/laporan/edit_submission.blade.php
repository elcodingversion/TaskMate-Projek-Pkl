{{-- resources/views/admin/laporan/edit_submission.blade.php --}}
@extends('layouts.admin') 

@section('title', 'Koreksi & Nilai Tugas')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Koreksi Tugas: {{ $jawaban_tugas->tugas->judul ?? 'N/A' }}</h2>
    <p class="text-muted">Siswa: {{ $jawaban_tugas->siswa->name ?? 'N/A' }} (Kelas: {{ $jawaban_tugas->siswa->kelas ?? '-' }})</p>
    
    {{-- Form Penilaian --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">Berikan Nilai</h5>
            {{-- Action menunjuk ke route admin.submission.update --}}
            <form action="{{ route('admin.submission.update', $jawaban_tugas->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="nilai" class="form-label">Nilai (Maks 100)</label>
                    <input type="number" name="nilai" id="nilai" class="form-control @error('nilai') is-invalid @enderror" 
                           value="{{ old('nilai', $jawaban_tugas->nilai ?? 0) }}" min="0" max="100" required>
                    @error('nilai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="mb-3">
                    <label for="catatan_guru" class="form-label">Catatan Koreksi (Opsional)</label>
                    <textarea name="catatan_guru" id="catatan_guru" class="form-control">{{ old('catatan_guru', $jawaban_tugas->catatan_guru ?? '') }}</textarea>
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i> Simpan Nilai
                </button>
            </form>
        </div>
    </div>

    {{-- Detail Jawaban Siswa --}}
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Jawaban Siswa</div>
        <div class="card-body">
            <h6 class="fw-bold">Catatan Siswa:</h6>
            <p>{{ $jawaban_tugas->catatan_siswa ?? 'Tidak ada catatan dari siswa.' }}</p>
            <hr>
            <h6 class="fw-bold">File yang Dikumpulkan:</h6>
            @if($jawaban_tugas->file_jawaban_path)
                <a href="{{ Storage::url($jawaban_tugas->file_jawaban_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-file-earmark-arrow-down"></i> Download File Jawaban
                </a>
            @else
                <p class="text-danger">Siswa belum mengunggah file.</p>
            @endif
        </div>
    </div>
</div>
@endsection