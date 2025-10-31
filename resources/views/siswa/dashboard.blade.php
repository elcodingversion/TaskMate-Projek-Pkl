@extends('layouts.siswa') 

@section('title', 'Dashboard Siswa')

{{-- STYLES: Hanya pertahankan CSS yang SPESIFIK untuk KONTEN DASHBOARD. --}}
@push('styles')
<style>
    :root {
        --primary-purple: #8b5cf6;
        --primary-blue: #3b82f6;
        --primary-pink: #ec4899;
    }

    /* WELCOME SECTION */
    .welcome-section {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.4);
        position: relative;
        overflow: hidden;
    }
    .welcome-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200px;
        height: 200px;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(236, 72, 153, 0.1));
        border-radius: 50%;
        z-index: -1;
    }

    /* STATS GRID */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* STAT CARDS */
    .stat-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.4);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(139, 92, 246, 0.2); }
    .stat-card::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent); transition: left 0.5s ease; }
    .stat-card:hover::before { left: 100%; }
    
    .stat-icon { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1rem; }
    .stat-icon.purple { background: linear-gradient(135deg, #8b5cf6, #a855f7); color: white; }
    .stat-icon.green { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .stat-icon.pink { background: linear-gradient(135deg, #ec4899, #be185d); color: white; }
    .stat-number { font-size: 2.5rem; font-weight: 800; color: #1e293b; margin-bottom: 0.5rem; }
    .stat-label { color: #64748b; font-weight: 500; margin-bottom: 1rem; }
    .stat-change { font-size: 0.875rem; font-weight: 600; }
    .stat-change.positive { color: #10b981; }
    .stat-change.negative { color: #dc2626; }
    
    /* TABLES & BUTTONS */
    .card-table { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-radius: 20px; padding: 2rem; border: 1px solid rgba(255, 255, 255, 0.4); }
    .section-title { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; display: flex; align-items: center; }
    .section-title i { margin-right: 12px; color: var(--primary-purple); }
    .table-responsive { border-radius: 16px; overflow: hidden; }
    .table { margin-bottom: 0; }
    .table thead { background-color: #f1f5f9; }
    .table th, .table td { vertical-align: middle; }
    .table tbody tr:hover { background-color: #f8fafc; }
    .btn-gradient { background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue)); border: none; color: white; padding: 0.75rem 2rem; border-radius: 16px; font-weight: 600; transition: all 0.3s ease; }
    .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4); color: white; }
    
    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- KONTEN UTAMA --}}
@section('content')
<div> 
    
    {{-- WELCOME SECTION --}}
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-6 fw-bold mb-3">Selamat Datang, {{ auth()->user()->name ?? 'Siswa' }}! 👋</h1>
                <p class="lead text-muted mb-4">Ayo selesaikan tugas-tugasmu dengan tepat waktu.</p>
                <a href="{{ route('siswa.tugas.index') }}" class="btn btn-gradient me-3">
                    <i class="bi bi-list-task"></i> Lihat Semua Tugas
                </a>
            </div>
            <div class="col-md-4 text-center d-none d-md-block">
                <div style="font-size: 8rem; opacity: 0.1;">🧑‍🎓</div>
            </div>
        </div>
    </div>

    {{-- STATS GRID --}}
    <div class="stats-grid">
        {{-- Tugas Aktif --}}
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-list-task"></i></div>
            <div class="stat-number" data-target="{{ $stats['tugas_aktif'] ?? 0 }}">0</div>
            <div class="stat-label">Jumlah Tugas Aktif</div>
            <div class="stat-change positive">
                <i class="bi {{ ($stats['tugas_baru'] ?? 0) > 0 ? 'bi-arrow-up' : 'bi-dash' }}"></i> {{ ($stats['tugas_baru'] ?? 0) }} tugas baru
            </div>
        </div>
        
        {{-- Tugas Selesai --}}
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-number" data-target="{{ $stats['tugas_selesai'] ?? 0 }}">0</div>
            <div class="stat-label">Tugas Selesai</div>
            <div class="stat-change positive">
                <i class="bi {{ ($stats['selesai_minggu_ini'] ?? 0) > 0 ? 'bi-arrow-up' : 'bi-dash' }}"></i> {{ ($stats['selesai_minggu_ini'] ?? 0) }} tugas minggu ini
            </div>
        </div>
        
        {{-- Tugas Belum Dikerjakan --}}
        <div class="stat-card">
            <div class="stat-icon pink"><i class="bi bi-clock-fill"></i></div>
            <div class="stat-number" data-target="{{ $stats['belum_dikerjakan'] ?? 0 }}">0</div>
            <div class="stat-label">Tugas Belum Dikerjakan</div>
            <div class="stat-change negative">
                <i class="bi bi-arrow-down"></i> -{{ $stats['dikurangi_dari_kemarin'] ?? 0 }} tugas dari kemarin
            </div>
        </div>
    </div>

    {{-- TASK TABLES --}}
    <div class="row g-4">
        {{-- Daftar Tugas Aktif --}}
        <div class="col-lg-6">
            <div class="card-table">
                <div class="section-title">
                    <i class="bi bi-file-earmark-arrow-down"></i> Daftar Tugas Aktif
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tugasAktif as $tugas)
                                <tr>
                                    <td>{{ $tugas->judul }}</td>
                                    <td>{{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y') }}</td>
                                    <td>
                                        {{-- $tugas->status_penilaian diisi dari Controller --}}
                                        @if ($tugas->status_penilaian == 'Belum Dikerjakan')
                                            <span class="badge bg-danger">Belum Dikerjakan</span>
                                        @elseif ($tugas->status_penilaian == 'Terlambat')
                                            <span class="badge bg-danger">Terlambat</span>
                                        @elseif ($tugas->status_penilaian == 'Dalam Pengerjaan')
                                            <span class="badge bg-warning text-dark">Dalam Pengerjaan</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $tugas->status_penilaian }}</span>
                                        @endif
                                    </td>
                                    {{-- PERBAIKAN ROUTE: Mengubah siswa.tugas.show menjadi siswa.tugas.upload --}}
                                    <td><a href="{{ route('siswa.tugas.upload', $tugas->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-upload"></i> Upload</a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada tugas aktif saat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        {{-- Riwayat Submission --}}
        <div class="col-lg-6">
            <div class="card-table">
                <div class="section-title">
                    <i class="bi bi-file-earmark-bar-graph"></i> Riwayat Submission Saya
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Status</th>
                                <th>Tanggal Submit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatSubmission as $submission)
                                <tr>
                                    <td>{{ $submission->tugas->judul }}</td>
                                    <td>
                                        @if ($submission->nilai)
                                            <span class="badge bg-info text-dark">Nilai: {{ $submission->nilai }}</span>
                                        @elseif ($submission->status == 'Dikoreksi')
                                            <span class="badge bg-success">Sudah Dikoreksi</span>
                                        @else
                                            <span class="badge bg-success">Sudah Dikumpulkan</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($submission->tanggal_submit ?? $submission->created_at)->format('d M Y') }}</td>
                                    <td>
                                        {{-- CATATAN: Pastikan rute submission.nilai dan submission.detail ada --}}
                                        @if ($submission->nilai)
                                            <a href="{{ route('siswa.submission.nilai', $submission->id) }}" class="btn btn-sm btn-outline-secondary">Lihat Nilai</a>
                                        @else
                                            <a href="{{ route('siswa.submission.detail', $submission->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Detail</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada submission yang dikirim.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate stats on page load
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            const finalNumber = parseInt(stat.getAttribute('data-target'));
            let currentNumber = 0;
            const duration = 1000;
            const step = 20;
            const increment = finalNumber / (duration / step); 
            
            const timer = setInterval(() => {
                currentNumber += increment;
                if (currentNumber >= finalNumber) {
                    currentNumber = finalNumber;
                    clearInterval(timer);
                }
                stat.textContent = Math.floor(currentNumber);
            }, step);
        });
        
        
    });
</script>
@endpush