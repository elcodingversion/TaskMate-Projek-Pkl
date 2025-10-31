@extends('layouts.admin')

@section('title', 'Dashboard Admin Utama')

@push('styles')
<style>
/* |--------------------------------------------------------------------------
| LAYOUT & UTILITIES
|--------------------------------------------------------------------------
*/
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.welcome-section {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 20px rgba(139, 92, 246, 0.1);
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
    z-index: 0;
}

.welcome-section > * {
    position: relative;
    z-index: 1;
}

.btn-gradient {
    background: linear-gradient(135deg, #8b5cf6, #3b82f6);
    border: none;
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
    color: white;
}

.fade-in {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* |--------------------------------------------------------------------------
| STAT CARD
|--------------------------------------------------------------------------
*/
.stat-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 20px rgba(139, 92, 246, 0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    transition: left 0.5s ease;
}

.stat-card:hover::before {
    left: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(139, 92, 246, 0.2);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.stat-icon.purple { background: linear-gradient(135deg, #8b5cf6, #a855f7); color: white; }
.stat-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; }
.stat-icon.pink { background: linear-gradient(135deg, #ec4899, #be185d); color: white; }
.stat-icon.green { background: linear-gradient(135deg, #10b981, #059669); color: white; }

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.stat-label {
    color: #64748b;
    font-weight: 500;
    margin-bottom: 1rem;
}

.stat-change {
    font-size: 0.875rem;
    font-weight: 600;
}

.stat-change.positive { color: #10b981; }
.stat-change.negative { color: #ef4444; }

/* |--------------------------------------------------------------------------
| TABLE CARD
|--------------------------------------------------------------------------
*/
.card-table {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 20px rgba(139, 92, 246, 0.1);
    height: 100%;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
}

.section-title i {
    margin-right: 12px;
    color: #8b5cf6;
}

.table-responsive {
    border-radius: 16px;
    overflow: hidden;
}

.table thead {
    background-color: #f8fafc;
}

.table th, .table td {
    vertical-align: middle;
    padding: 1rem 0.75rem;
    border-bottom: 1px solid rgba(139, 92, 246, 0.1);
}

.table tbody tr:hover {
    background-color: rgba(139, 92, 246, 0.05);
}

.table-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
}

/* |--------------------------------------------------------------------------
| MEDIA QUERIES
|--------------------------------------------------------------------------
*/
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .welcome-section {
        padding: 2rem 1.5rem;
    }

    .welcome-section h1 {
        font-size: 1.75rem;
    }

    .card-table {
        padding: 1.5rem;
    }

    .table th, .table td {
        padding: 0.75rem 0.5rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .stat-card {
        padding: 1.5rem;
    }

    .stat-number {
        font-size: 2rem;
    }

    .welcome-section {
        padding: 1.5rem;
    }

    .btn-gradient {
        padding: 0.625rem 1.5rem;
        font-size: 0.9rem;
    }
}
</style>
@endpush

@section('content')
<div class="welcome-section fade-in">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="display-6 fw-bold mb-3">Selamat Datang, Guru! 👋</h1>
            {{-- ASUMSI: $userName dikirim dari Controller atau diambil dari Auth::user()->name --}}
            <p class="lead text-muted mb-4">Kelola tugas, pantau progres siswa, dan tingkatkan pembelajaran dengan mudah.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.tugas.create') }}" class="btn btn-gradient">
                    <i class="bi bi-plus-circle me-2"></i> Buat Tugas Baru
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-file-earmark-text me-2"></i> Lihat Laporan
                </a>
            </div>
        </div>
        <div class="col-md-4 text-center d-none d-md-block">
            <div style="font-size: 6rem; opacity: 0.15;">👩‍🏫</div>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="bi bi-list-task"></i>
        </div>
        {{-- Mengambil $totalTugas dari Controller --}}
        <div class="stat-number" data-target="{{ $totalTugas ?? 0 }}">{{ $totalTugas ?? 0 }}</div>
        <div class="stat-label">Total Tugas</div>
        {{-- Mengambil $tugasBaruMingguIni dari Controller --}}
        <div class="stat-change positive">
            <i class="bi bi-arrow-up"></i> +{{ $tugasBaruMingguIni ?? 0 }} tugas baru minggu ini
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="bi bi-people-fill"></i>
        </div>
        {{-- Mengambil $totalSiswa dari Controller --}}
        <div class="stat-number" data-target="{{ $totalSiswa ?? 0 }}">{{ $totalSiswa ?? 0 }}</div>
        <div class="stat-label">Jumlah Siswa</div>
        {{-- Mengambil $siswaBaruBulanIni dari Controller --}}
        <div class="stat-change positive">
            <i class="bi bi-arrow-up"></i> +{{ $siswaBaruBulanIni ?? 0 }} siswa baru bulan ini
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        {{-- Mengambil $tugasSelesaiPercentage dari Controller --}}
        <div class="stat-number" data-target="{{ $tugasSelesaiPercentage ?? 0 }}">{{ $tugasSelesaiPercentage ?? 0 }}%</div>
        <div class="stat-label">Persentase Tugas Selesai</div>
        {{-- Mengambil $laporanHariIni dari Controller --}}
        <div class="stat-change positive">
            <i class="bi bi-arrow-up"></i> +{{ $laporanHariIni ?? 0 }} laporan hari ini
        </div>
    </div>
    
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-table">
            <div class="section-title">
                <i class="bi bi-file-earmark-arrow-down"></i>
                Tugas Terbaru Dibuat
            </div>
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Judul Tugas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- LOOP DATA DARI CONTROLLER: $latestSubmissions (Diasumsikan ini berisi data Tugas terbaru) --}}
                        @forelse($latestSubmissions as $tugas)
                        @php
                            // Logika sederhana status Tugas Baru:
                            $status = 'Baru Ditugaskan'; 
                            $badgeClass = 'bg-primary'; 
                            $avatarColor = ['#8b5cf6', '#3b82f6', '#10b981', '#ec4899'];
                            $randomColor = $avatarColor[array_rand($avatarColor)];
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="table-avatar me-2" style="background: linear-gradient(135deg, {{ $randomColor }}, #a855f7);">{{ substr($tugas->kelas ?? 'T', 0, 1) }}</div>
                                    <span>{{ $tugas->kelas ?? 'Kelas' }}</span>
                                </div>
                            </td>
                            {{-- Menggunakan $tugas->judul sesuai database 'tugas' --}}
                            <td>{{ $tugas->judul ?? 'Judul Tugas' }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                            <td>
                                {{-- Link ke halaman Edit Tugas ini agar mudah diakses --}}
                                <a href="{{ route('admin.tugas.edit', $tugas->id ?? 1) }}" class="btn btn-sm btn-outline-primary" title="Edit Tugas"> 
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada tugas yang dibuat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card-table">
            <div class="section-title">
                <i class="bi bi-exclamation-circle"></i>
                Perlu Perhatian (Deadline Mendekat / Submission Rendah)
            </div>
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>Tugas</th>
                            <th>Deadline</th>
                            <th>Submission</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- LOOP DATA DARI CONTROLLER: $tasksNeedingAttention --}}
                        @forelse($tasksNeedingAttention as $task)
                        @php
                            $deadline = \Carbon\Carbon::parse($task->deadline);
                            $daysLeft = now()->diffInDays($deadline, false);
                            
                            $dateClass = 'text-success fw-bold';
                            if ($daysLeft <= 2 && $daysLeft >= 0) {
                                $dateClass = 'text-danger fw-bold';
                            } elseif ($daysLeft < 7) {
                                $dateClass = 'text-warning fw-bold';
                            }

                            $submissionRatio = ($task->terkumpul_count ?? 0) . '/' . ($task->total_siswa ?? 30);
                            $submissionBadge = 'bg-info';
                            if (($task->terkumpul_count ?? 0) < 10) { // Contoh logika warning
                                $submissionBadge = 'bg-danger';
                            }
                        @endphp
                        <tr>
                            {{-- Menggunakan $task->judul sesuai database 'tugas' --}}
                            <td>{{ $task->judul ?? 'Nama Tugas' }}</td>
                            <td>
                                <span class="{{ $dateClass }}">{{ $deadline->format('d M Y') }}</span>
                                <br><small class="text-muted">{{ $daysLeft >= 0 ? $daysLeft . ' hari lagi' : 'LEWAT BATAS' }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $submissionBadge }}">{{ $submissionRatio }}</span>
                            </td>
                            <td>
                                {{-- Ganti link ini dengan route untuk melihat laporan tugas spesifik --}}
                                <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Tidak ada tugas yang memerlukan perhatian mendesak.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Fungsi untuk animasi hitungan statistik
        const animateStats = () => {
            document.querySelectorAll('.stat-number').forEach(el => {
                const target = parseInt(el.getAttribute('data-target'));
                if (isNaN(target)) return; 

                const duration = 1000;
                let start = 0;
                const step = timestamp => {
                    if (!start) start = timestamp;
                    const progress = timestamp - start;
                    const value = Math.min(progress / duration, 1);
                    let current = Math.floor(value * target);
                    
                    if (el.textContent.includes('%')) {
                        el.textContent = current + '%';
                    } else {
                        el.textContent = current;
                    }

                    if (progress < duration) {
                        window.requestAnimationFrame(step);
                    } else {
                        // Pastikan nilai akhir sesuai target
                        if (el.textContent.includes('%')) {
                             el.textContent = target + '%';
                        } else {
                             el.textContent = target;
                        }
                    }
                };
                window.requestAnimationFrame(step);
            });
        };

        // Jalankan animasi saat halaman dimuat
        animateStats();
    });
</script>
@endpush