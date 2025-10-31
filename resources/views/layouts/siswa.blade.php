<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskMate - @yield('title', 'Dashboard')</title>
    
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Bootstrap Icons & Bootstrap CSS sudah di-load dari topbar --}}
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --gradient-bg: linear-gradient(135deg, #fdfbfb 0%, #ebedff 25%, #e0f7ff 50%, #fce7f3 100%);
            --sidebar-width: 280px;
            --topbar-height: 80px;
            --primary-purple: #8b5cf6;
            --primary-blue: #3b82f6;
            --primary-pink: #ec4899;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient-bg);
            min-height: 100vh;
            background-attachment: fixed;
            overflow-x: hidden;
        }

        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 2rem;
            min-height: calc(100vh - var(--topbar-height));
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 768px) {
            :root {
                --topbar-height: 70px;
            }

            #main-content {
                margin-left: 0;
                margin-top: var(--topbar-height);
                padding: 1.5rem 1rem;
            }
        }

        html {
            scroll-behavior: smooth;
        }

        #main-content::-webkit-scrollbar {
            width: 8px;
        }

        #main-content::-webkit-scrollbar-track {
            background: transparent;
        }

        #main-content::-webkit-scrollbar-thumb {
            background: rgba(139, 92, 246, 0.3);
            border-radius: 10px;
        }

        #main-content::-webkit-scrollbar-thumb:hover {
            background: rgba(139, 92, 246, 0.5);
            border-radius: 10px;
        }

        .page-transition {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    {{-- PENTING: Stack untuk styles dari child views --}}
    @stack('styles')
</head>
<body>
    
  {{-- Topbar --}}
    {{-- UBAH: Gunakan sintaks folder.file standar Laravel --}}
    @include('partials.topbar.siswa')
    
    {{-- Sidebar --}}
    @include('partials.sidebar.siswa')
    
    {{-- Main Content --}}
    <main id="main-content" class="page-transition">
        @yield('content')
    </main>

    {{-- Scripts --}}
    @stack('scripts')
    
    {{-- Bootstrap JS sudah di-load dari topbar --}}
</body>
</html>