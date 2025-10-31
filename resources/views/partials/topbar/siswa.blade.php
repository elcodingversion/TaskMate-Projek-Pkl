{{-- resources/views/components/topbar/siswa.blade.php --}}

{{-- ========================================================= --}}
{{-- 1. LINK CSS EKSTERNAL --}}
{{-- ========================================================= --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

{{-- ========================================================= --}}
{{-- 2. CSS INTERNAL TOPBAR --}}
{{-- ========================================================= --}}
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

    /* Desktop: Topbar mulai dari kanan sidebar */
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
            padding: 0.5rem 1rem; /* Padding lebih kecil untuk mobile */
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
        line-height: 1; /* Penting agar tidak ada padding tambahan */
    }

    .sidebar-toggle:hover {
        background: var(--primary-purple);
        color: white;
        transform: scale(1.05);
    }

    .sidebar-toggle i {
        font-size: 1.3rem;
    }

    /* 3. Profile Section */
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

    /* 4. Responsive Rules (Mobile) */
    @media (max-width: 768px) {
        
        /* Sembunyikan detail nama/jabatan di mobile */
        .profile-info { 
            display: none !important; 
        }

        .profile-section {
            gap: 0.5rem;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            font-size: 0.9rem;
        }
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
    }

    /* ------------------------------------- */
    /* END: Topbar Specific Styles */
    /* ------------------------------------- */
</style>

{{-- ========================================================= --}}
{{-- 3. HTML TOPBAR (KONTEN) --}}
{{-- ========================================================= --}}
<nav class="top-navbar">
    <div class="topbar-content">
        <div class="topbar-left">
            {{-- Tombol Toggle Sidebar (hanya muncul di mobile/tablet) --}}
            {{-- Menggunakan d-none d-lg-block untuk menyembunyikan di desktop besar --}}
            <button class="sidebar-toggle d-lg-none" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>
        </div>
        
        {{-- Profile Section --}}
        <div class="profile-section">
            
            {{-- Profile Avatar (Link ke halaman profil siswa) --}}
            <a href="{{ route('siswa.profile') }}" class="text-decoration-none" title="Lihat Profil">
                <div class="profile-avatar" title="Kelas {{ auth()->user()->kelas }}">
                    {{-- Ambil Inisial Nama (contoh: Ahmad Dani -> AD) --}}
                    {{-- Menggunakan helper Str::limit untuk kebersihan kode --}}
                    @php
                        $nameParts = explode(' ', auth()->user()->name);
                        $initials = Str::upper(
                            (count($nameParts) > 0 ? substr($nameParts[0], 0, 1) : '') .
                            (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : '')
                        );
                    @endphp
                    {{ $initials }}
                </div>
            </a>
            
            {{-- Profile Info (Hanya tampil di desktop/tablet besar) --}}
            <div class="profile-info d-none d-md-block">
                {{-- Tampilkan nama pengguna --}}
                <div class="fw-bold text-truncate" style="max-width: 150px;">{{ auth()->user()->name }}</div>
                {{-- Tampilkan Kelas Siswa --}}
                <small class="text-muted">Siswa Kelas {{ auth()->user()->kelas }}</small>
            </div>
        </div>
    </div>
</nav>