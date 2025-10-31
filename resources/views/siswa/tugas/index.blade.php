@extends('layouts.siswa') 

@section('content')
<style>
:root {
  --gradient-bg: linear-gradient(
    135deg,
    #fdfbfb 0%,
    #ebedff 25%,
    #e0f7ff 50%,
    #fce7f3 100%
  );
  --primary-purple: #8b5cf6;
  --primary-blue: #3b82f6;
  --primary-pink: #ec4899;
}

body {
  background: var(--gradient-bg);
  min-height: 100vh;
}

.glass-card {
  background: rgba(255, 255, 255, 0.75);
  backdrop-filter: blur(10px);
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.stat-card {
  background: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(10px);
  border-radius: 12px;
  padding: 1.5rem;
  border: 1px solid rgba(255, 255, 255, 0.4);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.stat-icon {
  width: 50px;
  height: 50px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
}

.icon-purple {
  background: linear-gradient(135deg, #8b5cf6, #a78bfa);
  color: white;
}

.icon-blue {
  background: linear-gradient(135deg, #3b82f6, #60a5fa);
  color: white;
}

.icon-pink {
  background: linear-gradient(135deg, #ec4899, #f472b6);
  color: white;
}

.filter-section {
  background: rgba(255, 255, 255, 0.65);
  backdrop-filter: blur(8px);
  border-radius: 12px;
  padding: 1.25rem;
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
}

.task-card {
  background: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(10px);
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.4);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  margin-bottom: 1rem;
  padding: 1.25rem;
}

.task-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.badge-belum {
  background: linear-gradient(135deg, #f59e0b, #fbbf24);
  color: white;
}

.badge-sudah {
  background: linear-gradient(135deg, #10b981, #34d399);
  color: white;
}

.badge-terlambat {
  background: linear-gradient(135deg, #ef4444, #f87171);
  color: white;
}

.btn-detail {
  background: linear-gradient(135deg, var(--primary-blue), #60a5fa);
  border: none;
  color: white;
  transition: transform 0.2s ease;
}

.btn-detail:hover {
  transform: scale(1.05);
  color: white;
}

.btn-upload {
  background: linear-gradient(135deg, var(--primary-purple), #a78bfa);
  border: none;
  color: white;
  transition: transform 0.2s ease;
}

.btn-upload:hover {
  transform: scale(1.05);
  color: white;
}

.btn-view {
  background: linear-gradient(135deg, var(--primary-pink), #f472b6);
  border: none;
  color: white;
  transition: transform 0.2s ease;
}

.btn-view:hover {
  transform: scale(1.05);
  color: white;
}

.form-control, .form-select {
  border: 1px solid rgba(139, 92, 246, 0.3);
  border-radius: 8px;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-control:focus, .form-select:focus {
  border-color: var(--primary-purple);
  box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.25);
}

.page-title {
  background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-weight: 700;
}

.deadline-text {
  font-size: 0.875rem;
  color: #6b7280;
}

.deadline-urgent {
  color: #ef4444;
  font-weight: 600;
}
</style>

<div class="container py-4">
  <!-- Page Title -->
  <div class="mb-4">
    <h2 class="page-title mb-1">
      <i class="bi bi-clipboard-check me-2"></i>Daftar Tugas Saya
    </h2>
    <p class="text-muted">Kelola dan pantau semua tugas sekolah Anda</p>
  </div>

  <!-- Statistics Cards -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card">
        <div class="d-flex align-items-center">
          <div class="stat-icon icon-purple me-3">
            <i class="bi bi-list-task"></i>
          </div>
          <div>
            <p class="text-muted mb-1 small">Jumlah Tugas</p>
            <h4 class="mb-0 fw-bold">{{ $totalTugas ?? 12 }}</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <div class="d-flex align-items-center">
          <div class="stat-icon icon-blue me-3">
            <i class="bi bi-check-circle-fill"></i>
          </div>
          <div>
            <p class="text-muted mb-1 small">Sudah Dikerjakan</p>
            <h4 class="mb-0 fw-bold">{{ $tugasSelesai ?? 7 }}</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <div class="d-flex align-items-center">
          <div class="stat-icon icon-pink me-3">
            <i class="bi bi-hourglass-split"></i>
          </div>
          <div>
            <p class="text-muted mb-1 small">Belum Dikerjakan</p>
            <h4 class="mb-0 fw-bold">{{ $tugasBelum ?? 5 }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Filter & Search Section -->
  <div class="filter-section mb-4">
    <form action="{{ route('siswa.tugas.index') }}" method="GET">
      <div class="row g-3">
        <div class="col-md-5">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0">
              <i class="bi bi-search text-muted"></i>
            </span>
            <input 
              type="text" 
              class="form-control border-start-0" 
              name="search" 
              placeholder="Cari judul tugas..." 
              value="{{ request('search') }}"
            >
          </div>
        </div>
        <div class="col-md-3">
          <select class="form-select" name="status">
            <option value="">Semua Status</option>
            <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Dikerjakan</option>
            <option value="sudah" {{ request('status') == 'sudah' ? 'selected' : '' }}>Sudah Dikerjakan</option>
            <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" name="sort">
            <option value="terdekat" {{ request('sort') == 'terdekat' ? 'selected' : '' }}>Deadline Terdekat</option>
            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Deadline Terbaru</option>
          </select>
        </div>
        <div class="col-md-1">
          <button type="submit" class="btn btn-detail w-100">
            <i class="bi bi-funnel"></i>
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Task List -->
  <div class="glass-card p-4">
    @forelse($tugas ?? [] as $task)
    <div class="task-card">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h5 class="fw-bold mb-2">{{ $task->judul }}</h5>
          <p class="text-muted mb-2 small">{{ Str::limit($task->deskripsi, 100) }}</p>
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="badge bg-light text-dark">
              <i class="bi bi-person-fill me-1"></i>{{ $task->guru->nama ?? 'Guru' }}
            </span>
            <span class="badge bg-light text-dark">
              <i class="bi bi-book me-1"></i>{{ $task->mata_pelajaran }}
            </span>
          </div>
        </div>
        <div class="col-md-3 mt-3 mt-md-0">
          <div class="deadline-text">
            <i class="bi bi-calendar-event me-1"></i>Deadline:
          </div>
          <div class="fw-semibold {{ strtotime($task->deadline) < strtotime('+2 days') ? 'deadline-urgent' : '' }}">
            {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y, H:i') }}
          </div>
          <div class="mt-2">
            @if($task->status == 'belum')
              <span class="badge badge-belum">
                <i class="bi bi-clock-history me-1"></i>Belum Dikerjakan
              </span>
            @elseif($task->status == 'sudah')
              <span class="badge badge-sudah">
                <i class="bi bi-check-circle me-1"></i>Sudah Dikerjakan
              </span>
            @else
              <span class="badge badge-terlambat">
                <i class="bi bi-exclamation-triangle me-1"></i>Terlambat
              </span>
            @endif
          </div>
        </div>
        <div class="col-md-3 mt-3 mt-md-0">
          <div class="d-flex flex-column gap-2">
            <a href="{{ route('siswa.tugas.detail', $task->id) }}" class="btn btn-detail btn-sm">
              <i class="bi bi-eye me-1"></i>Lihat Detail
            </a>
            @if($task->status == 'belum' || $task->status == 'terlambat')
              <a href="{{ route('siswa.tugas.upload', $task->id) }}" class="btn btn-upload btn-sm">
                <i class="bi bi-cloud-upload me-1"></i>Upload Jawaban
              </a>
            @else
              <a href="{{ route('siswa.tugas.jawaban', $task->id) }}" class="btn btn-view btn-sm">
                <i class="bi bi-file-earmark-text me-1"></i>Lihat Jawaban
              </a>
            @endif
          </div>
        </div>
      </div>
    </div>
    @empty
    <div class="text-center py-5">
      <i class="bi bi-inbox display-1 text-muted"></i>
      <p class="text-muted mt-3">Tidak ada tugas ditemukan</p>
    </div>
    @endforelse

    <!-- Pagination -->
    @if(isset($tugas) && $tugas->hasPages())
    <div class="mt-4">
      {{ $tugas->links() }}
    </div>
    @endif
  </div>
</div>

@endsection