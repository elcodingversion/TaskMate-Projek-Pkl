@extends('layouts.siswa')

@section('title', 'Detail Tugas: ' . $tugas->judul)

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ $tugas->judul }}</h4>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Kelas Tujuan:</strong> {{ $tugas->kelas }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p><strong>Deadline:</strong> 
                        <span class="text-danger">{{ \Carbon\Carbon::parse($tugas->deadline)->format('d F Y, H:i') }}</span>
                    </p>
                    <p><strong>Dibuat Oleh:</strong> {{ $tugas->guru->name ?? 'Guru' }}</p>
                </div>
            </div>
            
            <h5>Deskripsi Tugas</h5>
            <div class="alert alert-light border">
                <p>{!! nl2br(e($tugas->deskripsi)) !!}</p>
            </div>

            @if ($submission)
                <h5 class="mt-4">Status Jawaban Anda</h5>
                <div class="alert alert-success">
                    <p class="mb-0">Anda sudah mengumpulkan tugas ini pada {{ $submission->created_at->format('d M Y H:i') }}.</p>
                    <a href="{{ route('siswa.submission.detail', $submission->id) }}" class="btn btn-sm btn-outline-success mt-2">Lihat Jawaban</a>
                </div>
            @else
                <div class="mt-4">
                    <a href="{{ route('siswa.tugas.upload', $tugas->id) }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-cloud-upload me-2"></i> Upload Jawaban Sekarang
                    </a>
                </div>
            @endif

        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('siswa.tugas.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Tugas
        </a>
    </div>
</div>
@endsection