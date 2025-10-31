{{-- sidebar.siswa.blade.php --}}
<style>
    /* ... (CSS yang kamu berikan TIDAK perlu diubah) ... */
    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
    }
    
    body { 
        font-family: 'Inter', sans-serif; 
    } 

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 280px;
        height: 100vh;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px); 
        border-right: 1px solid rgba(255, 255, 255, 0.3);
        z-index: 1050;
        transition: transform 0.3s ease;
        box-shadow: 0 8px 32px rgba(139, 92, 246, 0.15);
        display: flex;
        flex-direction: column;
    }

    /* Desktop: Sidebar selalu terbuka */
    @media (min-width: 769px) {
        .sidebar {
            transform: translateX(0) !important;
        }
    }

    /* Mobile: Sidebar default tertutup */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        
        .sidebar.open {
            transform: translateX(0);
        }
    }

    .sidebar-header {
        padding: 2rem 1.5rem 1.5rem;
        text-align: center;
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        flex-shrink: 0;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #8b5cf6, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .sidebar-nav {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow-y: auto;
        padding: 1rem 0;
    }

    /* Custom Scrollbar */
    .sidebar-nav::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-nav::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: rgba(139, 92, 246, 0.3);
        border-radius: 10px;
    }

    .sidebar-nav::-webkit-scrollbar-thumb:hover {
        background: rgba(139, 92, 246, 0.5);
    }

    .nav-main { 
        flex: 1; 
        padding-bottom: 2rem; 
    }
    
    .nav-footer { 
        flex-shrink: 0; 
        border-top: 1px solid rgba(139, 92, 246, 0.1); 
        padding-top: 1rem; 
    }
    
    .nav-item { 
        margin: 0.5rem 1rem; 
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 1rem 1.5rem;
        color: #64748b;
        text-decoration: none;
        border-radius: 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(139, 92, 246, 0.1), transparent);
        transition: left 0.5s ease;
    }

    .nav-link:hover::before { 
        left: 100%; 
    }

    .nav-link:hover, 
    .nav-link.active {
        color: #8b5cf6;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(59, 130, 246, 0.05));
        transform: translateX(5px);
    }

    .nav-link.logout-link:hover {
        color: #dc2626;
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.1), rgba(239, 68, 68, 0.05));
    }

    .nav-link i {
        margin-right: 12px;
        width: 20px;
        text-align: center;
        font-size: 1.1rem;
    }
    
    .nav-submenu {
        list-style: none;
        padding: 0;
        margin: 0.5rem 0 0 0;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }

    .nav-submenu.show { 
        max-height: 200px; /* Cukup besar untuk 2 item */
    }

    .nav-submenu .nav-item { 
        margin: 0.25rem 2rem; 
    }

    .nav-submenu .nav-link {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
    }

    .nav-link .bi-chevron-down { 
        transition: transform 0.3s ease; 
        margin-left: auto;
        font-size: 0.9rem;
    }

    .nav-link .bi-chevron-down.rotated {
        transform: rotate(180deg);
    }

    /* Overlay untuk mobile ketika sidebar terbuka */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1040;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    @media (max-width: 768px) {
        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }
    }
</style>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="bi bi-mortarboard-fill"></i>
            <span>TaskMate</span>
        </div>
    </div>
    
    <div class="sidebar-nav">
        <div class="nav-main">
            
            {{-- 1. Dashboard --}}
            <div class="nav-item">
                {{-- Sesuaikan route ini dengan route dashboard siswa kamu (contoh: 'siswa.dashboard') --}}
                <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i>
                    Dashboard
                </a>
            </div>
            
            {{-- 2. Dropdown Tugas Saya --}}
            <div class="nav-item">
                <a href="#" 
                   class="nav-link {{ request()->routeIs(['siswa.tugas.index', 'siswa.submission.index']) ? 'active' : '' }}" 
                   data-submenu="tugasSayaSubmenu">
                    <i class="bi bi-folder-check"></i>
                    Tugas Saya
                    <i class="bi bi-chevron-down submenu-icon"></i>
                </a>
                <ul class="nav-submenu {{ request()->routeIs(['siswa.tugas.index', 'siswa.submission.index']) ? 'show' : '' }}" id="tugasSayaSubmenu">
                    {{-- Daftar Tugas --}}
                    <li class="nav-item">
                        {{-- Sesuaikan route ini dengan route daftar tugas siswa --}}
                        <a href="{{ route('siswa.tugas.index') }}" class="nav-link">
                            <i class="bi bi-list-task"></i>
                            Daftar Tugas
                        </a>
                    </li>
                    {{-- Submission Saya --}}
                    <li class="nav-item">
                        {{-- Sesuaikan route ini dengan route submission/riwayat tugas siswa --}}
                        <a href="{{ route('siswa.submission.index') }}" class="nav-link">
                            <i class="bi bi-send-check"></i>
                            Submission Saya
                        </a>
                    </li>
                </ul>
            </div>
            
        </div>
        
        <div class="nav-footer">
            {{-- 3. Profile --}}
            <div class="nav-item">
                {{-- Sesuaikan route ini dengan route profile siswa --}}
                <a href="{{ route('siswa.profile') }}" class="nav-link {{ request()->routeIs('siswa.profile') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    Profile
                </a>
            </div>
            
            {{-- 4. Logout (Tidak diubah, karena sudah benar) --}}
            <div class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link logout-link">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
    /* ... (JavaScript yang kamu berikan TIDAK perlu diubah) ... */
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        // Toggle Sidebar (untuk mobile)
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('show');
                
                // Mencegah scroll body ketika sidebar terbuka di mobile
                if (window.innerWidth <= 768) {
                    document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
                }
            });
        }

        // Tutup sidebar ketika overlay diklik (mobile)
        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            });
        }

        // Submenu Toggle
        document.querySelectorAll('[data-submenu]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const submenuId = this.getAttribute('data-submenu');
                const submenu = document.getElementById(submenuId);
                const icon = this.querySelector('.submenu-icon');
                
                // Toggle submenu
                submenu.classList.toggle('show');
                
                // Rotate icon
                if (icon) {
                    icon.classList.toggle('rotated');
                }
            });
        });

        // Tutup sidebar otomatis setelah klik link di mobile
        document.querySelectorAll('.nav-link:not([data-submenu])').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    });

</script>