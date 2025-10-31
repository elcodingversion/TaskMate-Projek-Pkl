{{--
|--------------------------------------------------------------------------
| TOPBAR BLADE TEMPLATE (topbar.blade.php)
|--------------------------------------------------------------------------
| Navigasi Atas (Top Bar) untuk Tata Letak Aplikasi
|--------------------------------------------------------------------------
--}}

{{-- =================================== --}}
{{-- 1. Link CSS Eksternal (Dependencies) --}}
{{-- =================================== --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

{{-- ============================== --}}
{{-- 2. CSS Internal Topbar (Styles) --}}
{{-- ============================== --}}
<style>
    :root {
        /* Variabel penting untuk styling */
        --primary-purple: #8b5cf6;
        --primary-blue: #3b82f6;
        --primary-pink: #ec4899;
        --shadow-light: 0 4px 20px rgba(139, 92, 246, 0.1);
        --sidebar-width: 280px;
        --topbar-height: 80px;
    }

    /* Reset Dasar */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* ------------------------------------- */
    /* START: Topbar Specific Styles */
    /* ------------------------------------- */

    /* 1. Top Navigation (Topbar) */
    .top-navbar {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        padding: 1rem 2rem;
        box-shadow: var(--shadow-light);
        position: fixed;
        top: 0;
        right: 0;
        z-index: 1040;
        height: var(--topbar-height);
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    /* Desktop: Topbar di sebelah kanan sidebar */
    @media (min-width: 769px) {
        .top-navbar {
            left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
        }
    }

    /* Mobile: Topbar full width */
    @media (max-width: 768px) {
        .top-navbar {
            left: 0;
            width: 100%;
            padding: 1rem;
            height: 70px;
        }
    }

    /* 2. Tombol Sidebar Toggle (untuk mobile) */
    .sidebar-toggle {
        background: rgba(139, 92, 246, 0.1);
        border: 1px solid rgba(139, 92, 246, 0.2);
        color: var(--primary-purple);
        border-radius: 12px;
        padding: 0.5rem 0.75rem;
        transition: all 0.2s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-toggle:hover {
        background: var(--primary-purple);
        color: white;
        transform: scale(1.05);
    }

    .sidebar-toggle i {
        font-size: 1.3rem;
    }

    /* 3. Search Box */
    .search-box {
        position: relative;
        flex-grow: 1;
        max-width: 450px;
    }

    .search-box input {
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(139, 92, 246, 0.2);
        border-radius: 16px;
        padding: 0.75rem 1rem 0.75rem 3rem;
        transition: all 0.2s ease;
        width: 100%;
        font-size: 0.95rem;
    }

    .search-box input:focus {
        border-color: var(--primary-purple);
        box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.15);
        outline: none;
        background: white;
    }

    .search-box input::placeholder {
        color: #94a3b8;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
        font-size: 1rem;
    }

    /* 4. Profile Section & Components */
    .profile-section {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .profile-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-pink));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .profile-avatar:hover {
        transform: scale(1.05);
    }

    .notification-badge {
        position: relative;
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 50%;
        transition: background 0.2s ease;
    }

    .notification-badge:hover {
        background: rgba(139, 92, 246, 0.1);
    }

    .notification-badge .badge {
        position: absolute;
        top: 0;
        right: 0;
        font-size: 0.65rem;
        padding: 0.25rem 0.4rem;
        border-radius: 10px;
    }

    .notification-badge i {
        font-size: 1.2rem;
    }

    .profile-info {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
    }

    .profile-info .fw-bold {
        font-size: 0.95rem;
        color: #1e293b;
    }

    .profile-info small {
        font-size: 0.8rem;
        color: #64748b;
    }

    /* 5. Topbar Inner Container */
    .topbar-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex: 1;
    }

    /* 6. Responsive Rules (Mobile) */
    @media (max-width: 768px) {
        /* Sembunyikan Search Box di mobile */
        .search-box {
            display: none !important;
        }

        /* Sembunyikan detail nama/jabatan di mobile */
        .profile-info {
            display: none !important;
        }

        .profile-section {
            gap: 0.5rem;
        }

        .notification-badge i {
            font-size: 1.1rem;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            font-size: 0.9rem;
        }
    }

    /* ------------------------------------- */
    /* END: Topbar Specific Styles */
    /* ------------------------------------- */
</style>

{{-- ============================== --}}
{{-- 3. HTML Topbar (Konten) --}}
{{-- ============================== --}}
<nav class="top-navbar">
    <div class="topbar-content">
        <div class="topbar-left">
            {{-- Tombol Toggle Sidebar (Hanya Mobile) --}}
            <button class="sidebar-toggle d-md-none" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>

            {{-- Search Box (Hanya Desktop) --}}
            <div class="search-box d-none d-md-block">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Cari siswa atau tugas...">
            </div>
        </div>

        {{-- Profile Section --}}
        <div class="profile-section">

            {{-- Avatar/Inisial --}}
            <a href="{{ route('admin.profile.edit') }}" class="text-decoration-none">
                <div class="profile-avatar" title="{{ auth()->user()->name ?? 'Guru' }}">
                    {{-- Ambil 2 inisial nama Guru --}}
                    {{ Str::limit(auth()->user()->name, 1, '') }}{{ Str::limit(explode(' ', auth()->user()->name)[1] ?? 'GR', 1, '') }}
                </div>
            </a>

            {{-- Info Profil (Nama & Jabatan, Hanya Desktop) --}}
            <div class="profile-info d-none d-md-block">
                
                {{-- PERBAIKAN 1: Tampilkan Nama Pengguna (bukan lagi 'Guru Mata Pelajaran') --}}
                <div class="fw-bold">{{ auth()->user()->name ?? 'Guru' }}</div>
                
                {{-- PERBAIKAN 2: Tampilkan Nama Mapel (Mengambil dari relasi) --}}
                <small class="text-muted">Guru Mapel {{ auth()->user()->mataPelajaran->first()->nama_mapel ?? 'TaskMate Guru' }}</small>
                
            </div>
        </div>
    </div>
</nav>