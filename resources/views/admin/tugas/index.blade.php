@extends('layouts.admin')

@section('title', 'Daftar Tugas')

@section('content')
@php
    use Carbon\Carbon;
    use Illuminate\Support\Str;
@endphp

<style>
    /* CSS Kustom dipertahankan untuk styling modern */
    :root {
        --primary-purple: #8b5cf6;
        --primary-blue: #3b82f6;
        --primary-green: #10b981;
        --shadow-light: 0 4px 20px rgba(139, 92, 246, 0.1);
        --shadow-medium: 0 8px 32px rgba(139, 92, 246, 0.15);
    }
    .page-title {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
    }
    .page-title i {
        margin-right: 1rem;
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .card-modern {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: none;
        border-radius: 24px;
        box-shadow: var(--shadow-light);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }
    .form-control-modern {
        border: 2px solid rgba(139, 92, 246, 0.1);
        border-radius: 16px;
        padding: 0.8rem 1.2rem;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    .form-control-modern:focus {
        border-color: var(--primary-purple);
        box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.2);
        background: rgba(255, 255, 255, 1);
        outline: none;
    }
    .search-container { position: relative; }
    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary-purple);
        z-index: 10;
    }
    .search-input { padding-left: 3rem; }
    .btn-modern {
        padding: 0.8rem 2rem;
        border-radius: 16px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-primary-modern {
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
        color: white;
    }
    .btn-primary-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
        color: white;
    }
    /* Style Tabel */
    .table-modern { background: transparent; border-radius: 16px; overflow: hidden; }
    .table-modern thead th {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(59, 130, 246, 0.05));
        border: none;
        font-weight: 600;
        color: #374151;
        padding: 1rem 0.75rem;
    }
    .table-modern tbody td {
        border: none;
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }
    .table-modern tbody tr:hover { background: rgba(139, 92, 246, 0.05); }
    .table-modern tbody tr:last-child td { border-bottom: none; }
    /* Style Badge */
    .badge-active {
        background: linear-gradient(135deg, var(--primary-green), #22c55e);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    .badge-expired {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #64748b;
    }
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    /* Style Pagination */
    .pagination-modern .page-link {
        border: none;
        margin: 0 0.2rem;
        border-radius: 12px;
        color: var(--primary-purple);
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .pagination-modern .page-link:hover {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(59, 130, 246, 0.05));
        transform: translateY(-2px);
        color: var(--primary-purple);
    }
    .pagination-modern .page-item.active .page-link {
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
        color: white;
    }
    @media (max-width: 768px) {
        .page-title { font-size: 1.5rem; margin-bottom: 1.5rem; }
        .table-modern thead th, .table-modern tbody td { padding: 0.75rem 0.5rem; font-size: 0.85rem; }
        .btn-modern { padding: 0.6rem 1.5rem; font-size: 0.9rem; }
    }
</style>

<h1 class="page-title">
    <i class="bi bi-list-task"></i>Daftar Tugas
</h1>

{{-- Tampilkan Pesan Sukses --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show alert-custom mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Search and Filter -->
<div class="row mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="search-container">
            <div class="position-relative">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="form-control form-control-modern search-input" 
                       name="search" placeholder="Cari tugas berdasarkan judul atau mata pelajaran...">
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3 mb-md-0">
        <select class="form-control form-control-modern" name="filter_status">
            <option value="">Semua Status</option>
            <option value="active">Aktif</option>
            <option value="expired">Kadaluarsa</option>
        </select>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.tugas.create') }}" class="btn btn-primary-modern btn-modern w-100">
            <i class="bi bi-plus"></i> Buat Tugas
        </a>
    </div>
</div>

<!-- Tasks Table -->
<div class="card card-modern">
    <div class="card-body" style="padding: 1.5rem;">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 25%;">Tugas</th>
                        <th style="width: 15%;">Mata Pelajaran</th>
                        <th style="width: 10%;">Kelas</th>
                        <th style="width: 15%;">Deadline</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 18%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- >>>>>> BAGIAN KRITIS: LOOP DATA DINAMIS <<<<<< --}}
                    {{-- Iterasi melalui koleksi $tugas dari Controller --}}
                    @forelse ($tugas as $item) 
                        <tr>
                            {{-- Nomor urut loop dimulai dari 1 --}}
                            <td><strong>{{ $loop->iteration }}</strong></td>

                            {{-- Judul dan Deskripsi --}}
                            <td>
                                <div>
                                    <strong>{{ $item->judul }}</strong>
                                    <br>
                                    {{-- Str::limit digunakan untuk memotong deskripsi --}}
                                    <small class="text-muted">{{ Str::limit(strip_tags($item->deskripsi), 60) }}</small>
                                </div>
                            </td>

                            {{-- Mata Pelajaran --}}
                            <td>
                                <span class="badge" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-purple)); color: white; padding: 0.25rem 0.75rem; border-radius: 8px;">
                                    {{ $item->mata_pelajaran }}
                                </span>
                            </td>
                            
                            {{-- Kelas --}}
                            <td><strong>{{ $item->kelas }}</strong></td>
                            
                            {{-- Deadline dan Status Cek --}}
                            <td>
                                @php
                                    $deadline = Carbon::parse($item->deadline);
                                    $isExpired = now()->greaterThan($deadline);
                                    $dateClass = $isExpired ? 'text-danger' : 'text-muted';
                                    $badgeClass = $isExpired ? 'badge-expired' : 'badge-active';
                                @endphp
                                <div>
                                    <i class="bi bi-calendar me-1 {{ $dateClass }}"></i>
                                    <small class="{{ $dateClass }}">{{ $deadline->translatedFormat('d M Y') }}</small>
                                    <br>
                                    <small class="{{ $dateClass }}">
                                        <i class="bi bi-clock me-1"></i>{{ $deadline->translatedFormat('H:i') }} WIB
                                    </small>
                                </div>
                            </td>
                            
                            {{-- Status Badge --}}
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    <i class="bi bi-{{ $isExpired ? 'x-circle' : 'check-circle' }}"></i>
                                    {{ $isExpired ? 'Kadaluarsa' : 'Aktif' }}
                                </span>
                            </td>

                            {{-- Tombol Aksi --}}
                            <td>
                                <div class="d-flex gap-2">
                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.tugas.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    
                                    {{-- DETAIL/VIEW (Asumsi route show ada) --}}
                                    <a href="{{ route('admin.tugas.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    {{-- HAPUS (Menggunakan form karena method DELETE) --}}
                                    <form action="{{ route('admin.tugas.destroy', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas {{ $item->judul }}?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        {{-- Empty State (Jika koleksi $tugas kosong) --}}
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p class="mt-2 mb-0">Tidak ada tugas yang ditemukan</p>
                                <small class="text-muted">Silakan buat tugas baru.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
      
        <nav aria-label="Task pagination" class="mt-4">
            <ul class="pagination pagination-modern justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" aria-label="Previous"> <i class="bi bi-chevron-left"></i> </a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#" aria-label="Next"> <i class="bi bi-chevron-right"></i> </a>
                </li>
            </ul>
        </nav>
    </div>
</div>
@endsection