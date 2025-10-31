{{-- resources/views/admin/profile/guru.blade.php (Contoh Nama File) --}}
@extends('layouts.admin')
@section('title', 'Pengaturan Profil Guru')

@section('content')
<style>
/* =======================================================
 * CUSTOM CSS UNTUK HALAMAN PROFILE GURU
 * ======================================================= */

/* Root Variables (Pastikan ini tersedia di layout Anda) */
:root {
    --gradient-bg: linear-gradient(135deg, #fdfbfb 0%, #ebedff 25%, #e0f7ff 50%, #fce7f3 100%);
}

.profile-container {
    background: var(--gradient-bg);
    min-height: 100vh;
}

/* Card Styling */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px !important;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1) !important;
}

.card-header {
    border-top-left-radius: 12px !important;
    border-top-right-radius: 12px !important;
}

/* Form Elements */
.form-control {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    padding: 0.625rem 0.875rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}

.form-label {
    margin-bottom: 0.5rem;
    color: #495057;
}

/* Button Styling */
.btn-primary {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 0.25rem 0.75rem rgba(13, 110, 253, 0.3);
}

/* Badge Styling */
.badge {
    font-weight: 500;
    border-radius: 6px;
}

/* Alert Styling */
.alert {
    border-radius: 10px;
    border: none;
}

/* Custom colors untuk badge success-subtle */
.bg-success-subtle {
    background-color: #d1f2dd !important;
}

.text-success {
    color: #198754 !important;
}

.border-success {
    border-color: #198754 !important;
}

/* Icon styling */
.bi {
    vertical-align: middle;
}

/* Shadow utilities */
.shadow-sm {
    box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.075) !important;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .profile-container {
        padding-top: 2rem !important;
        padding-bottom: 2rem !important;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
}
</style>

<div class="profile-container py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="mb-4">
                    <h2 class="fw-bold text-dark mb-2">Profil Saya</h2>
                    <p class="text-muted">Kelola informasi akun dan data penugasan Anda.</p>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    Terdapat kesalahan saat memproses formulir. Silakan cek kembali input Anda.
                </div>
                @endif


                <div class="row g-4">
                    
                    <div class="col-lg-7">
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="bi bi-person-gear me-2 text-primary"></i>
                                    Pengaturan Akun
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <form action="{{ route('admin.profile.update') }}" method="POST">
                                    @csrf
                                    @method('PATCH') <div class="mb-3">
                                        <label for="name" class="form-label fw-medium">Nama Lengkap</label>
                                        <input 
                                            type="text" 
                                            class="form-control @error('name') is-invalid @enderror" 
                                            id="name" 
                                            name="name" 
                                            value="{{ old('name', $user->name ?? '-') }}" 
                                            required
                                        >
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-medium">Email</label>
                                        <input 
                                            type="email" 
                                            class="form-control @error('email') is-invalid @enderror" 
                                            id="email" 
                                            name="email" 
                                            value="{{ old('email', $user->email ?? '-') }}" 
                                            required
                                        >
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <hr class="my-4">

                                    <h6 class="fw-semibold mb-3 text-muted">Ubah Password (Opsional)</h6>

                                    <div class="mb-3">
                                        <label for="current_password" class="form-label fw-medium">Password Lama</label>
                                        <input 
                                            type="password" 
                                            class="form-control @error('current_password') is-invalid @enderror" 
                                            id="current_password" 
                                            name="current_password"
                                            placeholder="Kosongkan jika tidak ingin mengubah"
                                        >
                                        @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="new_password" class="form-label fw-medium">Password Baru</label>
                                        <input 
                                            type="password" 
                                            class="form-control @error('new_password') is-invalid @enderror" 
                                            id="new_password" 
                                            name="new_password"
                                            placeholder="Kosongkan jika tidak ingin mengubah"
                                        >
                                        @error('new_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4">
                                        <label for="new_password_confirmation" class="form-label fw-medium">Konfirmasi Password Baru</label>
                                        <input 
                                            type="password" 
                                            class="form-control" 
                                            id="new_password_confirmation" 
                                            name="new_password_confirmation"
                                            placeholder="Ulangi password"
                                        >
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary py-2">
                                            <i class="bi bi-save me-2"></i>
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="bi bi-bookmark-star me-2 text-success"></i>
                                    Data Penugasan
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                
                                <div class="mb-4">
                                    <label class="form-label fw-medium text-muted small">ROLE/PERAN</label>
                                    <div>
                                        @php
                                            $role = auth()->user()->role ?? 'guru';
                                            $roleClass = match($role) {
                                                'admin' => 'bg-danger',
                                                'guru' => 'bg-primary',
                                                'siswa' => 'bg-info',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $roleClass }} px-3 py-2 fs-6">
                                            <i class="bi bi-shield-check me-1"></i>
                                            {{ ucfirst($role) }}
                                        </span>
                                    </div>
                                </div>

                            

                                <div class="mt-4 pt-3 border-top">
                                    <small class="text-muted d-block mb-2">
                                        <i class="bi bi-calendar-event me-2"></i>
                                        Bergabung: {{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y') : '-' }}
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="bi bi-clock-history me-2"></i>
                                        Update terakhir: {{ auth()->user()->updated_at ? auth()->user()->updated_at->format('d M Y, H:i') : '-' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection