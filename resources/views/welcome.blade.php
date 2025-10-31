<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMate - Manajemen Tugas Sekolah</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        :root {
            --background-color: linear-gradient(135deg, #fdfbfb 0%, #ebedff 25%, #e0f7ff 50%, #fce7f3 100%);
            --primary-color: #8b5cf6;
            --secondary-color: #06b6d4;
            --accent-color: #ec4899;
            --text-dark: #1f2937;
            --text-light: #6b7280;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            padding-top: 70px;
        }
        /* Navbar Styling */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .nav-link {
            font-weight: 500;
            color: var(--text-dark) !important;
            transition: all 0.3s ease;
            position: relative;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .nav-link:hover {
            color: var(--primary-color) !important;
            transform: translateY(-2px);
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        /* Dropdown Styling */
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 0.5rem 0;
            animation: fadeIn 0.3s ease-out;
            min-width: 150px;
        }
        .dropdown-item {
            padding: 8px 15px;
            transition: background-color 0.2s ease;
            font-size: 0.9rem;
        }
        .dropdown-item:hover {
            background-color: var(--primary-color);
            color: white;
        }
        .dropdown-item:first-child {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .dropdown-item:last-child {
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Button Styling */
        .btn-primary {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
            background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
        }
        /* Mengatur ulang ukuran tombol Login */
        .btn-primary.dropdown-toggle {
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
            border-radius: 20px;
        }
        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
        }
        /* Hero Section */
        .hero {
            background: var(--background-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }
        .hero p {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 2rem;
        }
        .hero-image {
            position: relative;
        }
        .hero-mockup {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .hero-mockup:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
        }
        /* Features Section */
        .features {
            padding: 100px 0;
            background: #fff;
        }
        .feature-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem 2rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .feature-card h5 {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        .feature-card p {
            color: var(--text-light);
            font-size: 0.95rem;
        }
        /* How It Works Section */
        .how-it-works {
            padding: 100px 0;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        .step-card {
            text-align: center;
            position: relative;
            padding: 2rem;
        }
        .step-number {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            font-size: 2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
            transition: all 0.3s ease;
        }
        .step-card:hover .step-number {
            transform: scale(1.1);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.4);
        }
        .step-card h5 {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        .step-card p {
            color: var(--text-light);
        }
        /* Preview Section */
        .preview {
            padding: 100px 0;
            background: #fff;
        }
        .preview-mockup {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .preview-mockup:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
        }
        .preview-mockup img {
            width: 100%;
            height: auto;
        }
        /* About Section */
        .about {
            padding: 100px 0;
            background: linear-gradient(135deg, #fef7ff 0%, #f0f9ff 100%);
        }
        .about-image {
            background: url('https://via.placeholder.com/500x400/8b5cf6/ffffff?text=About+Us') no-repeat center center/cover;
            height: 400px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        /* Contact Section */
        .contact {
            background: #f8fafc;
            padding: 100px 0;
        }
        .form-control {
            border-radius: 10px;
        }
        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--text-dark) 0%, #111827 100%);
            color: #fff;
            padding: 60px 0 30px;
        }
        .footer h5 {
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #fff;
        }
        .footer a {
            color: #d1d5db;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .footer a:hover {
            color: var(--primary-color);
        }
        .social-links a {
            font-size: 1.5rem;
        }
        .footer-bottom {
            border-top: 1px solid #374151;
            margin-top: 2rem;
            padding-top: 2rem;
            text-align: center;
            color: #9ca3af;
        }
        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        /* Section Title */
        .section-title {
            text-align: center;
            margin-bottom: 3.5rem;
        }
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }
        .section-title p {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }
        /* Responsive */
        @media (max-width: 992px) {
            .about-image {
                height: 300px;
                margin-top: 2rem;
            }
        }
        @media (max-width: 768px) {
            .hero {
                text-align: center;
            }
            .hero h1 {
                font-size: 2.5rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .hero-buttons .btn {
                width: auto;
                margin-bottom: 1rem;
            }
            .section-title h2 {
                font-size: 2rem;
            }
            .section-title p {
                font-size: 0.9rem;
            }
            .feature-card, .step-card {
                margin-bottom: 2rem;
            }
            .about .col-lg-6 {
                margin-bottom: 2rem;
            }
            .about-image {
                height: 250px;
                margin-top: 0;
            }
            .footer .col-md-4 {
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                </i>TaskMate
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">Cara Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                </ul>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="loginDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-2"></i>Login
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="loginDropdown">
                        <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                        <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1>Kelola Tugas Sekolah dengan Mudah & Teratur</h1>
                        <p>TaskMate membantu guru mengatur tugas dan siswa mengelola submission dengan praktis. Sistem manajemen tugas modern untuk pendidikan yang lebih efisien.</p>
                        <div class="hero-buttons d-grid d-md-block">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-md-3 mb-2 mb-md-0">
                                <i class="bi bi-rocket-takeoff me-2"></i>Mulai Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-image text-center">
                        <div class="floating">
                            <svg class="hero-mockup" width="500" height="400" viewBox="0 0 500 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="500" height="400" rx="20" fill="url(#gradient1)"/>
                                <rect x="20" y="60" width="460" height="320" rx="15" fill="white" opacity="0.95"/>
                                <rect x="40" y="80" width="100" height="8" rx="4" fill="#8b5cf6"/>
                                <rect x="160" y="80" width="150" height="8" rx="4" fill="#e5e7eb"/>
                                <rect x="330" y="80" width="80" height="8" rx="4" fill="#e5e7eb"/>
                                <rect x="40" y="110" width="130" height="80" rx="8" fill="#f8fafc" stroke="#e5e7eb"/>
                                <rect x="185" y="110" width="130" height="80" rx="8" fill="#f8fafc" stroke="#e5e7eb"/>
                                <rect x="330" y="110" width="130" height="80" rx="8" fill="#f8fafc" stroke="#e5e7eb"/>
                                <rect x="40" y="210" width="420" height="40" rx="8" fill="#fef7ff" stroke="#e879f9"/>
                                <rect x="40" y="260" width="420" height="40" rx="8" fill="#f0f9ff" stroke="#06b6d4"/>
                                <rect x="40" y="310" width="420" height="40" rx="8" fill="#ecfdf5" stroke="#10b981"/>
                                <circle cx="70" cy="140" r="15" fill="#8b5cf6" opacity="0.2"/>
                                <circle cx="215" cy="140" r="15" fill="#06b6d4" opacity="0.2"/>
                                <circle cx="360" cy="140" r="15" fill="#ec4899" opacity="0.2"/>
                                <defs>
                                    <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#fdfbfb"/>
                                        <stop offset="25%" style="stop-color:#ebedff"/>
                                        <stop offset="50%" style="stop-color:#e0f7ff"/>
                                        <stop offset="100%" style="stop-color:#fce7f3"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="features" class="features">
        <div class="container">
            <div class="section-title">
                <h2>Fitur Utama TaskMate</h2>
                <p>Semua yang Anda butuhkan untuk manajemen tugas sekolah yang efektif dan terorganisir</p>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">📌</div>
                        <h5>Manajemen Tugas</h5>
                        <p>Guru dapat dengan mudah membuat, mengedit, dan menghapus tugas. Atur deadline dan kategori tugas dengan praktis.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">👨‍🏫</div>
                        <h5>Submission Siswa</h5>
                        <p>Siswa dapat mengumpulkan jawaban tugas dengan mudah. Upload file, tulis jawaban, dan pantau status submission.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h5>Laporan Otomatis</h5>
                        <p>Dashboard lengkap untuk memantau progress siswa. Analisis dan statistik otomatis untuk evaluasi pembelajaran.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">🔒</div>
                        <h5>Akses Aman</h5>
                        <p>System login yang aman dengan role-based access. Data terlindungi dengan enkripsi tingkat enterprise.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Cara Kerja TaskMate</h2>
                <p>Tiga langkah sederhana untuk mengelola tugas sekolah dengan lebih efisien</p>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-12">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h5>Guru Membuat Tugas</h5>
                        <p>Guru login ke dashboard, buat tugas baru dengan deskripsi lengkap, tentukan deadline, dan publish ke siswa.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h5>Siswa Mengerjakan & Upload</h5>
                        <p>Siswa melihat daftar tugas, mengerjakan dengan tenang, lalu upload jawaban sebelum deadline berakhir.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h5>Guru Cek & Beri Nilai</h5>
                        <p>Guru review submission siswa, berikan feedback konstruktif, dan input nilai langsung di sistem.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="about" class="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4" style="color: var(--primary-color);">Tentang TaskMate</h2>
                    <p class="lead mb-4">TaskMate adalah platform manajemen tugas sekolah yang dirancang khusus untuk mempermudah komunikasi dan kolaborasi antara guru dan siswa.</p>
                    <p class="mb-4">Dengan interface yang intuitif dan fitur-fitur canggih, TaskMate memungkinkan guru untuk mengelola tugas dengan lebih efisien, sementara siswa dapat mengorganisir dan menyelesaikan tugas mereka dengan lebih baik.</p>
                </div>
    </section>
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>TaskMate</h5>
                    <p>Platform manajemen tugas sekolah yang efisien untuk guru dan siswa.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#how-it-works">Cara Kerja</a></li>
                        <li><a href="#about">Tentang</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-geo-alt me-2"></i>Jl. Contoh No. 123, Jakarta</li>
                        <li><i class="bi bi-envelope me-2"></i>info@taskmate.id</li>
                        <li><i class="bi bi-telephone me-2"></i>+62 812 3456 7890</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">© 2025 TaskMate. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>