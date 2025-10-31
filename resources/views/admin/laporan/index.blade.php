@extends('layouts.admin')

@section('title', 'Laporan Tugas Siswa')

@section('content')
@php
    use Carbon\Carbon;
@endphp

<style>
    :root {
        --gradient-bg: linear-gradient(135deg, #fdfbfb 0%, #ebedff 25%, #e0f7ff 50%, #fce7f3 100%);
        --primary-color: #6366f1;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
    }
    .page-header { margin-bottom: 2rem; }
    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }
    .page-subtitle { color: #6b7280; font-size: 1rem; }
    
    .stat-card { background: white; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); height: 100%; transition: transform 0.3s ease; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); }
    .stat-card .icon-wrapper { width: 50px; height: 50px; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1rem; }
    .stat-card.success .icon-wrapper { background: rgba(16, 185, 129, 0.1); color: var(--success-color); }
    .stat-card.warning .icon-wrapper { background: rgba(245, 158, 11, 0.1); color: var(--warning-color); }
    .stat-card.primary .icon-wrapper { background: rgba(99, 102, 241, 0.1); color: var(--primary-color); }
    .stat-value { font-size: 2rem; font-weight: 700; color: #1f2937; margin-bottom: 0.25rem; }
    .stat-label { color: #6b7280; font-size: 0.875rem; font-weight: 500; }
    .filter-section, .table-wrapper { background: white; border-radius: 0.75rem; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); margin-bottom: 2rem; }
    .section-title { font-size: 1.25rem; font-weight: 600; color: #1f2937; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; }
    .table thead th { background: #f9fafb; font-weight: 600; color: #374151; border-bottom: 2px solid #e5e7eb; padding: 1rem 0.75rem; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .badge-custom { padding: 0.375rem 0.75rem; border-radius: 0.375rem; font-weight: 500; font-size: 0.75rem; }
    .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success-color); }
    .badge-warning { background: rgba(245, 158, 11, 0.1); color: var(--warning-color); }
    .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger-color); }
    .badge-primary { background: rgba(99, 102, 241, 0.1); color: var(--primary-color); }
    .empty-state { text-align: center; padding: 3rem 1rem; color: #9ca3af; }
    .empty-state i { font-size: 4rem; margin-bottom: 1rem; opacity: 0.5; }

    @media (max-width: 768px) {
        .page-title { font-size: 1.5rem; }
        .stat-value { font-size: 1.5rem; }
        .table-responsive { font-size: 0.875rem; }
    }
</style>

<div class="container">
    {{-- Page Header --}}
    <div class="page-header" data-aos="fade-down">
        <h1 class="page-title">
            <i class="bi bi-clipboard-data text-primary"></i> Laporan Tugas Siswa
        </h1>
        <p class="page-subtitle">Monitoring dan analisis pengumpulan tugas siswa</p>
    </div>
    
    {{-- Statistics Cards - Ganti Nilai Statis dengan Variabel Controller --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card success">
                <div class="icon-wrapper"> <i class="bi bi-check-circle-fill"></i> </div>
                <div class="stat-value">{{ $sudahMengumpulkan ?? 0 }}</div> 
                <div class="stat-label">Sudah Mengumpulkan</div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-card warning">
                <div class="icon-wrapper"> <i class="bi bi-clock-fill"></i> </div>
                <div class="stat-value">{{ $belumMengumpulkan ?? 0 }}</div>
                <div class="stat-label">Belum Mengumpulkan</div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-card primary">
                <div class="icon-wrapper"> <i class="bi bi-graph-up-arrow"></i> </div>
                <div class="stat-value">{{ number_format($tugasSelesaiPercentage ?? 0, 0) }}%</div>
                <div class="stat-label">Persentase Progress</div>
            </div>
        </div>
    </div>
    
    {{-- Tabel Submission Menunggu Koreksi --}}
    <div class="table-wrapper" data-aos="fade-up">
        <h5 class="section-title">
            <i class="bi bi-exclamation-circle text-warning"></i> Submission Menunggu Koreksi
        </h5>
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Judul Tugas</th>
                        <th>Tanggal Submit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- 🔥 PERBAIKAN: Loop submission yang statusnya menunggu koreksi --}}
                    @php $i = 0; @endphp
                    @forelse($submissions->where('status_koreksi', 'Menunggu Koreksi') as $submission)
                    @php $i++; @endphp
                    <tr>
                        <td>{{ $i }}</td>
                        <td><strong>{{ $submission->siswa->name ?? 'N/A' }}</strong></td>
                        <td>{{ $submission->kelas ?? 'N/A' }}</td>
                        <td>{{ $submission->tugas->judul ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($submission->tanggal_kumpul)->format('d M Y H:i') }}</td>
                        <td>
                            {{-- Route edit digunakan untuk penilaian/koreksi --}}
                            <a href="{{ route('admin.submission.edit', $submission->id) }}" class="btn btn-sm btn-primary btn-action"><i class="bi bi-pencil-square"></i> Nilai</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Tidak ada submission yang menunggu koreksi saat ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- Tabel Riwayat Sudah Dinilai --}}
    <div class="table-wrapper" data-aos="fade-up">
        <h5 class="section-title">
            <i class="bi bi-check-circle text-success"></i> Riwayat Submission Sudah Dinilai
        </h5>
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Judul Tugas</th>
                        <th>Nilai</th>
                        <th>Tanggal Koreksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- 🔥 PERBAIKAN: Loop submission yang statusnya sudah dinilai --}}
                    @php $j = 0; @endphp
                    @forelse($submissions->where('status_koreksi', 'Sudah Dinilai') as $submission)
                    @php $j++; @endphp
                    <tr>
                        <td>{{ $j }}</td>
                        <td><strong>{{ $submission->siswa->name ?? 'N/A' }}</strong></td>
                        <td>{{ $submission->siswa->kelas ?? 'N/A' }}</td>
                        <td>{{ $submission->tugas->judul ?? 'N/A' }}</td>
                        <td><strong class="text-success">{{ $submission->nilai ?? '-' }}</strong></td>
                        <td>{{ $submission->updated_at ? $submission->updated_at->format('d M Y H:i') : '-' }}</td>
                        <td>
                            {{-- Route view digunakan untuk melihat detail laporan --}}
                            <a href="{{ route('admin.submission.view', $submission->id) }}" class="btn btn-sm btn-info btn-action text-white"><i class="bi bi-eye"></i> Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>Belum ada submission yang dinilai</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- Pagination (jika $submissions adalah LengthAwarePaginator) --}}
    @if(isset($submissions) && $submissions instanceof \Illuminate\Pagination\LengthAwarePaginator && $submissions->hasPages())
    <div class="mt-4">
        {{ $submissions->links() }}
    </div>
    @endif
    
</div>
@endsection