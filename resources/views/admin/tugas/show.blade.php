{{-- resources/views/admin/tugas/show.blade.php --}}
@extends('layouts.admin') 

@section('title', 'Detail Tugas')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Detail Tugas: {{ $tuga->judul }}</h2>
    
    <div class="row g-4">
        {{-- Card Detail Tugas --}}
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-bold">Rincian Tugas</div>
                <div class="card-body">
                    <p class="mb-1"><span class="fw-bold">Mata Pelajaran:</span> {{ $tuga->mapel->nama_mapel ?? 'N/A' }}</p>
                    <p class="mb-1"><span class="fw-bold">Kelas:</span> {{ $tuga->kelas }}</p>
                    <p class="mb-1"><span class="fw-bold">Deadline:</span> {{ \Carbon\Carbon::parse($tuga->deadline)->format('d M Y H:i') }}</p>
                    <hr>
                    <h6 class="fw-bold">Deskripsi:</h6>
                    <p>{{ $tuga->deskripsi }}</p>
                </div>
            </div>
            
            {{-- Tombol Aksi --}}
            <a href="{{ route('admin.tugas.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Tugas
            </a>
            <a href="{{ route('admin.tugas.edit', $tuga->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit Tugas
            </a>
        </div>
        
        {{-- Card Info Guru --}}
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-bold">Informasi Guru</div>
                <div class="card-body">
                    <p class="mb-1"><span class="fw-bold">Guru Pembuat:</span> {{ $tuga->guru->name ?? 'N/A' }}</p>
                    <p class="mb-1"><span class="fw-bold">Mapel Diampu:</span> {{ $data['namaMapelGuru'] ?? 'N/A' }}</p>
                    <hr>
                    <small class="text-muted">Dibuat pada: {{ $tuga->created_at->format('d M Y') }}</small>
                </div>
            </div>
    
        </div>
    </div>
</div>
@endsection