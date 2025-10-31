@extends('layouts.siswa')

@section('title', 'Upload Jawaban: ' . $tugas->judul)

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Upload Jawaban Tugas: {{ $tugas->judul }}</h2>
    <p class="text-muted">Deadline: <span class="text-danger">{{ \Carbon\Carbon::parse($tugas->deadline)->format('d F Y, H:i') }}</span></p>

    @if ($submission)
        {{-- Jika tugas sudah dikumpulkan --}}
        <div class="alert alert-warning">
            <h5 class="alert-heading">Tugas Sudah Dikumpulkan!</h5>
            <p>Anda sudah mengumpulkan tugas ini pada {{ $submission->created_at->format('d M Y H:i') }}. Anda dapat mengunggah ulang untuk revisi.</p>
            <a href="{{ route('siswa.submission.detail', $submission->id) }}" class="btn btn-sm btn-warning">Lihat Jawaban Anda</a>
            <hr>
        </div>
    @endif

    <div class="card shadow-sm p-4">
        
        <h5 class="card-title">Form Pengumpulan</h5>
        
        <form action="{{ route('siswa.tugas.submit', $tugas->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="file_jawaban" class="form-label">Pilih File Jawaban (Max 10MB)</label>
                <input class="form-control @error('file_jawaban') is-invalid @enderror" type="file" id="file_jawaban" name="file_jawaban" required>
                @error('file_jawaban')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan Tambahan (Opsional)</label>
                <textarea class="form-control" id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('siswa.tugas.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-2"></i> {{ $submission ? 'Unggah Ulang Jawaban' : 'Kumpulkan Tugas' }}
                </button>
            </div>
        </form>

    </div>
</div>
@endsection