@extends('layouts.siswa') 

@section('title', 'Submission Saya - TaskMate')

@section('page-title', 'Submission Saya')

@push('styles')
<style>
.card-table {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 32px rgba(139, 92, 246, 0.1);
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
}

.section-title i {
    margin-right: 12px;
    color: var(--primary-purple);
}

.table-responsive {
    border-radius: 16px;
    overflow: hidden;
}

.table {
    margin-bottom: 0;
}

.table thead {
    background-color: #f1f5f9;
}

.table th {
    font-weight: 600;
    color: #475569;
    padding: 1rem;
    border-bottom: 2px solid #e2e8f0;
}

.table td {
    vertical-align: middle;
    padding: 1rem;
}

.table tbody tr {
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background-color: #f8fafc;
}

.badge {
    padding: 0.5rem 1rem;
    font-weight: 500;
    border-radius: 8px;
}

.btn-sm {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-sm:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.empty-state {
    text-align: center;
    padding: 3rem 2rem;
}

.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 1rem;
}

.empty-state h5 {
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #94a3b8;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-table">
            <div class="section-title">
                <i class="bi bi-file-earmark-bar-graph"></i>
                Riwayat Pengumpulan Tugas
            </div>

            @if(isset($submissions) && $submissions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Mata Pelajaran</th>
                                <th>Status</th>
                                <th>Tanggal Submit</th>
                                <th>Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($submissions as $submission)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $submission->tugas->judul ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info border border-info">
                                        {{-- 🔥 PERBAIKAN: Mengganti relasi 'mata_pelajaran' ke 'mapel' --}}
                                        {{ $submission->tugas->mapel->nama_mapel ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    @if($submission->nilai !== null)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Sudah Dinilai
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock me-1"></i>
                                            Belum Dinilai
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $submission->tanggal_submit ? \Carbon\Carbon::parse($submission->tanggal_submit)->format('d M Y') : '-' }}
                                    </span>
                                </td>
                                <td>
                                    @if($submission->nilai !== null)
                                        <span class="badge {{ $submission->nilai >= 75 ? 'bg-success' : 'bg-danger' }} fs-6">
                                            {{ $submission->nilai }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Asumsi route 'siswa.submission.show' ada dan menerima submission ID --}}
                                    <a href="{{ route('siswa.submission.show', $submission->id) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if(isset($submissions) && $submissions instanceof \Illuminate\Pagination\LengthAwarePaginator && $submissions->hasPages())
                <div class="mt-4">
                    {{ $submissions->links() }}
                </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5>Belum Ada Submission</h5>
                    <p class="mb-0">Anda belum mengumpulkan tugas apapun.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Optional: Add any custom JavaScript here
    console.log('Submission page loaded');
});
</script>
@endpush