<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TELKOMEDIKA PURWOKERTO - Kesehatan Profesional</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        /* ========== GLOBAL STYLES ========== */
        :root {
            --primary: #FF0B55;
            --primary-dark: #D10046;
            --primary-light: rgba(255, 11, 85, 0.1);
            --secondary: #2D3748;
            --light: #F8F9FA;
            --dark: #1A202C;
            --success: #28A745;
            --warning: #FFC107;
            --info: #17A2B8;
            --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: var(--dark);
            line-height: 1.7;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .display-font {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 4px 30px rgba(255, 11, 85, 0.25);
            padding: 15px 0;
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }

        .navbar-brand span {
            color: var(--warning);
            font-weight: 800;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            padding: 8px 15px;
            margin: 0 5px;
            border-radius: 6px;
            transition: var(--transition);
            position: relative;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 20px;
            height: 2px;
            background: white;
            transition: var(--transition);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            transform: translateX(-50%) scaleX(1);
        }

        /* ========== HERO SECTION ========== */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/hero-bg.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0 80px;
            position: relative;
            margin-bottom: 50px;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('assets/wave.svg');
            background-size: cover;
            background-repeat: no-repeat;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        /* ========== CARD STYLES ========== */
        .card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            height: 100%;
            background-color: white;
            position: relative;
            z-index: 1;
            margin-bottom: 30px;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 11, 85, 0.15);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        }

        .card-body {
            padding: 30px;
        }

        .card-title {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
            font-size: 1.4rem;
            position: relative;
            padding-bottom: 15px;
        }

        .card-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            border-radius: 3px;
        }

        /* ========== BUTTONS ========== */
        .btn {
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: var(--transition);
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            position: relative;
            overflow: hidden;
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 200%;
            height: 200%;
            background: linear-gradient(rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0));
            transform: rotate(30deg);
            transition: var(--transition);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 11, 85, 0.3);
        }

        .btn-primary:hover::after {
            left: 100%;
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning), #FFAB00);
            color: var(--dark);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #1E7E34);
        }

        .btn-info {
            background: linear-gradient(135deg, var(--info), #138496);
        }

        /* ========== FORM STYLES ========== */
        .form-control {
            padding: 14px 18px;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(255, 11, 85, 0.15);
        }

        /* ========== SECTION HEADERS ========== */
        .section-header {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 40px;
            position: relative;
            text-align: center;
            font-size: 2.2rem;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            border-radius: 4px;
        }

        .section-subtitle {
            text-align: center;
            color: var(--secondary);
            margin-bottom: 40px;
            font-size: 1.1rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ========== LIST GROUP ========== */
        .list-group-item {
            border: none;
            padding: 18px 25px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .list-group-item:hover {
            transform: translateX(10px);
            box-shadow: 0 8px 25px rgba(255, 11, 85, 0.1);
        }

        /* ========== FOOTER ========== */
        footer {
            background: var(--secondary);
            color: white;
            padding: 60px 0 30px;
            position: relative;
            margin-top: 100px;
        }

        footer::before {
            content: '';
            position: absolute;
            top: -50px;
            left: 0;
            width: 100%;
            height: 50px;
            background: url('assets/wave-footer.svg');
            background-size: cover;
            background-repeat: no-repeat;
        }

        footer h5 {
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        footer h5::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
        }

        footer p {
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-5px);
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
        }

        /* ========== IMAGES ========== */
        .card-img-top {
            height: 220px;
            object-fit: cover;
            transition: var(--transition);
        }

        .card:hover .card-img-top {
            transform: scale(1.05);
        }

        /* ========== SPECIAL ELEMENTS ========== */
        .futuristic-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: inline-block;
            transition: var(--transition);
        }

        .card:hover .futuristic-icon {
            transform: scale(1.1) rotate(5deg);
        }

        /* Floating animation */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Pulse animation */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 11, 85, 0.4);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(255, 11, 85, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 11, 85, 0);
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* ========== RESPONSIVE ADJUSTMENTS ========== */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }

            .section-header {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-section {
                padding: 100px 0 60px;
            }

            .section-header {
                font-size: 1.8rem;
            }

            .card-body {
                padding: 25px;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.8rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .section-header {
                font-size: 1.5rem;
            }

            .btn {
                padding: 10px 20px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <span>TELKOMEDIKA</span> PURWOKERTO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="fas fa-search me-1"></i> Cari Dokter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#jadwal-dokter">
                            <i class="fas fa-calendar-alt me-1"></i> Jadwal Dokter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">
                            <i class="fas fa-phone-alt me-1"></i> Hubungi Kami
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title display-font">Kesehatan Anda Prioritas Kami</h1>
                    <p class="hero-subtitle">Layanan kesehatan profesional dengan fasilitas modern dan tim dokter
                        berpengalaman untuk memberikan perawatan terbaik bagi Anda dan keluarga.</p>
                    <a href="#services" class="btn btn-primary btn-lg me-3 pulse">
                        <i class="fas fa-calendar-check me-2"></i> Buat Janji
                    </a>
                    <a href="#contact" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-phone-alt me-2"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container my-5">
        <!-- Quick Access Section -->
        <div class="row mb-5" id="services">
            <!-- Cari Dokter Section -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="futuristic-icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <h5 class="card-title">Cari Dokter</h5>
                        </div>

                        {{-- Form pencarian nama dokter --}}
                        <form action="{{ url('/') }}" method="GET">
                            <input type="text" name="nama" placeholder="Masukkan Nama Dokter"
                                value="{{ request('nama') }}">
                            <button type="submit">Cari</button>
                        </form>

                        {{-- Hasil pencarian --}}
                        @if ($dokter)
                            <h5>Hasil Pencarian Dokter: {{ $nama }}</h5>
                            <p>Nama: {{ $dokter->name }}</p>
                            <p>Email: {{ $dokter->email }}</p>
                        @elseif($nama)
                            <p>Dokter dengan nama "{{ $nama }}" tidak ditemukan.</p>
                        @endif
                    </div>
                </div>
            </div>


            <!-- Info Antrian Section -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="futuristic-icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <h5 class="card-title">Info Antrian</h5>
                        </div>
                        <p class="text-center text-muted mb-4">Periksa nomor antrian Anda dan pastikan Anda tiba
                            tepat waktu untuk mendapatkan pelayanan terbaik.</p>
                        <a href="{{ route('antrian.cek.form') }}" class="btn btn-warning w-100">
                            <i class="fas fa-ticket-alt me-2"></i> Cek Status Antrian
                        </a>
                    </div>
                </div>
            </div>

            <!-- Daftar Antrian -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="futuristic-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h5 class="card-title">Pendaftaran Antrian</h5>
                        </div>
                        <p class="text-center text-muted mb-4">Daftar Antri secara online untuk menghemat waktu dan
                            mendapatkan pelayanan lebih cepat.</p>
                        <a href="{{ url('antrian') }}" target="_blank" class="btn btn-danger w-100">
                            <i class="fas fa-file-alt me-2"></i> Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Layanan Unggulan Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="section-header">Layanan Unggulan Kami</h2>
                <p class="section-subtitle">Kami menyediakan berbagai layanan kesehatan berkualitas tinggi dengan
                    standar internasional untuk memenuhi kebutuhan kesehatan Anda.</p>
                <div class="row row-cols-1 row-cols-md-3 g-4 mt-3">
                    <div class="col">
                        <div class="card">
                            <img src="assets/telkomedika.png" class="card-img-top" alt="Layanan Bedah">
                            <div class="card-body">
                                <h5 class="card-title">Layanan Bedah</h5>
                                <p class="card-text">Tim bedah profesional kami dilengkapi dengan teknologi terkini
                                    untuk berbagai prosedur bedah dengan tingkat keberhasilan tinggi.</p>
                                <a href="#" class="btn btn-outline-primary">
                                    <i class="fas fa-plus-circle me-2"></i> Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <img src="assets/cek.jpg" class="card-img-top" alt="Pemeriksaan Kesehatan">
                            <div class="card-body">
                                <h5 class="card-title">Pemeriksaan Kesehatan</h5>
                                <p class="card-text">Paket pemeriksaan kesehatan komprehensif untuk deteksi dini
                                    berbagai penyakit dengan hasil akurat dan cepat.</p>
                                <a href="#" class="btn btn-outline-primary">
                                    <i class="fas fa-plus-circle me-2"></i> Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <img src="assets/rawatjalan.jpg" class="card-img-top" alt="Rawat Jalan">
                            <div class="card-body">
                                <h5 class="card-title">Rawat Jalan</h5>
                                <p class="card-text">Layanan rawat jalan dengan dokter spesialis berbagai bidang
                                    untuk konsultasi dan pengobatan keluhan kesehatan Anda.</p>
                                <a href="#" class="btn btn-outline-primary">
                                    <i class="fas fa-plus-circle me-2"></i> Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fasilitas Rumah Sakit Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="section-header">Fasilitas Modern</h2>
                <p class="section-subtitle">Kami menyediakan fasilitas terbaik untuk kenyamanan dan kesembuhan
                    pasien.
                </p>
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <img src="assets/telkomedika.png" alt="Fasilitas Rumah Sakit"
                            class="img-fluid rounded-3 shadow">
                    </div>
                    <div class="col-lg-6">
                        <ul class="list-group mt-4 mt-lg-0">
                            <li class="list-group-item d-flex align-items-center">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-bed fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Ruang Pemeriksaan</h6>
                                    <p class="mb-0 small text-muted">Ruangan nyaman dengan fasilitas lengkap</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-heartbeat fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Ruang Tunggu</h6>
                                    <p class="mb-0 small text-muted"> Ruang Tunggu yang aman dan dingin
                                    </p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-microscope fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Pelayanan</h6>
                                    <p class="mb-0 small text-muted">Pelayanan Yang Ramah</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-procedures fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Pemeriksaann</h6>
                                    <p class="mb-0 small text-muted">Pemeriksaan Oleh Dokter yang Berpengalaman</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-pills fa-2x"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Pengobatan</h6>
                                    <p class="mb-0 small text-muted">Penyediaan obat lengkap dengan layanan cepat
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Berita Terbaru Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="section-header">Berita & Artikel Kesehatan</h2>
                <p class="section-subtitle">Informasi terbaru seputar kesehatan dan layanan kami.</p>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="card">
                            <img src="assets/vaksin.jpg" class="card-img-top" alt="Berita 1">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted"><i class="far fa-calendar me-1"></i> 15 Juni
                                        2025</small>
                                    <small class="text-primary"><i class="far fa-eye me-1"></i> 1.2k</small>
                                </div>
                                <h5 class="card-title">Vaksinasi Covid-19 untuk Semua Pasien</h5>
                                <p class="card-text">Telkomedika mulai melayani vaksinasi Covid-19 untuk semua
                                    pasien yang memenuhi syarat dengan protokol kesehatan ketat.</p>
                                <a href="#" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-arrow-right me-1"></i> Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <img src="assets/pemeriksaangratis.jpg" class="card-img-top" alt="Berita 2">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted"><i class="far fa-calendar me-1"></i> 5 Juni
                                        2025</small>
                                    <small class="text-primary"><i class="far fa-eye me-1"></i> 2.1k</small>
                                </div>
                                <h5 class="card-title">Program Pemeriksaan Kesehatan Gratis</h5>
                                <p class="card-text">Dapatkan pemeriksaan kesehatan gratis untuk deteksi dini
                                    berbagai penyakit bagi pasien yang mendaftar bulan ini.</p>
                                <a href="#" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-arrow-right me-1"></i> Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <img src="assets/telemedicine.jpg" class="card-img-top" alt="Berita 3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted"><i class="far fa-calendar me-1"></i> 25 Mei
                                        2025</small>
                                    <small class="text-primary"><i class="far fa-eye me-1"></i> 3.5k</small>
                                </div>
                                <h5 class="card-title">Perkenalkan Layanan Telemedicine</h5>
                                <p class="card-text">Telkomedika kini menawarkan layanan konsultasi medis jarak
                                    jauh melalui platform telemedicine yang aman dan nyaman.</p>
                                <a href="#" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-arrow-right me-1"></i> Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <a href="#" class="btn btn-primary px-4">
                        <i class="fas fa-newspaper me-2"></i> Lihat Semua Berita
                    </a>
                </div>
            </div>
        </div>

        <!-- Dokter Spesialis Section -->
        <div class="row mb-5" id="jadwal-dokter">
            <div class="col-12">
                <h2 class="section-header">Jadwal Dokter</h2>
                <p class="section-subtitle">Tim dokter profesional dengan berbagai spesialisasi siap memberikan
                    pelayanan terbaik untuk Anda.</p>
                <div class="row row-cols-2 row-cols-md-4 g-2 mt-4 justify-content-center">
                    <div class="col">
                        <div class="card text-center">
                            <img src="https://randomuser.me/api/portraits/men/1.jpg"
                                class="card-img-top rounded-circle mx-auto mt-3"
                                style="width: 120px; height: 120px; object-fit: cover;" alt="Dr. Andi">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Dr. Andi Wijaya</h5>
                                <small class="text-muted">Dokter Praktek <br> Senin-Jumat <br> 08.00-16.00</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <a href="#" class="btn btn-primary px-4">
                        <i class="fas fa-user-md me-2"></i> Lihat Semua Dokter
                    </a>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="row mb-5" id="contact">
            <div class="col-12">
                <h2 class="section-header">Hubungi Kami</h2>
                <p class="section-subtitle">Silakan hubungi kami untuk informasi lebih lanjut atau pertanyaan
                    tentang layanan kami.</p>
                <div class="row mt-4">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Kirim Pesan</h5>
                                <form action="{{ route('kirim.pesan') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama" id="name" class="form-control"
                                            placeholder="Masukkan nama Anda">
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            placeholder="Masukkan email Anda">
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="tel" name="telepon" id="phone" class="form-control"
                                            placeholder="Masukkan nomor telepon">
                                    </div>
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Pesan</label>
                                        <textarea name="isi" id="message" class="form-control" rows="4" placeholder="Tulis pesan Anda"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-4">Informasi Kontak</h5>
                                <div class="mb-4">
                                    <h6><i class="fas fa-map-marker-alt text-primary me-2"></i> Alamat</h6>
                                    <p class="ms-4">Kawasan Pendidikan Telkom, SMK Telkom Purwokerto, Jl. D.I.
                                        Panjaitan No.128, Purwokerto, Jawa Tengah, Indonesia</p>
                                </div>
                                <div class="mb-4">
                                    <h6><i class="fas fa-phone-alt text-primary me-2"></i> Telepon</h6>
                                    <p class="ms-4">+62 21 23456789 (Hunting)<br>+62 812 3456 7890 (WhatsApp)</p>
                                </div>
                                <div class="mb-4">
                                    <h6><i class="fas fa-envelope text-primary me-2"></i> Email</h6>
                                    <p class="ms-4">info@telkomedika.com<br>customer.service@telkomedika.com</p>
                                </div>
                                <div class="mb-4">
                                    <h6><i class="fas fa-clock text-primary me-2"></i> Jam Operasional</h6>
                                    <p class="ms-4">Senin - Jumat: 08.00 - 16.00 WIB</p>
                                </div>
                                <div class="mt-4">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.715257639693!2d109.2464143147756!3d-7.268060394753819!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fd5c5c5c5c5c5%3A0x5c5c5c5c5c5c5c5!2sSMK%20Telkom%20Purwokerto!5e0!3m2!1sen!2sid!4v1623456789012!5m2!1sen!2sid"
                                        width="100%" height="200" style="border:0;" allowfullscreen=""
                                        loading="lazy"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5><i class="fas fa-hospital me-2"></i> TELKOMEDIKA PURWOKERTO</h5>
                    <p class="mt-3">Kami berkomitmen untuk memberikan pelayanan kesehatan terbaik dengan standar
                        internasional dan teknologi terkini.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5>Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="#">Rawat Jalan</a></li>
                        <li><a href="#">Medical Check Up</a></li>
                        <li><a href="#">Layanan Darah</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5>Fasilitas</h5>
                    <ul class="footer-links">
                        <li><a href="#">Ruang Perawatan</a></li>
                        <li><a href="#">Layanan Yang Ramah</a></li>
                        <li><a href="#">Rawat Jalan</a></li>
                        <li><a href="#">Dokter Berpengalaman</a></li>

                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Newsletter</h5>
                    <p>Dapatkan informasi terbaru tentang kesehatan dan promosi kami dengan berlangganan newsletter.</p>
                    <form class="mt-3">
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Alamat Email"
                                aria-label="Alamat Email" aria-describedby="button-addon2">
                            <button class="btn btn-primary" type="button" id="button-addon2">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    <div class="mt-3">
                        <a href="#" class="btn btn-outline-light me-2">
                            <i class="fab fa-apple me-1"></i> App Store
                        </a>
                        <a href="#" class="btn btn-outline-light">
                            <i class="fab fa-google-play me-1"></i> Play Store
                        </a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p class="mb-0">&copy; 2025 TELKOMEDIKA PURWOKERTO. All rights reserved. | <a href="#"
                        class="text-white">Privacy Policy</a> | <a href="#" class="text-white">Terms of
                        Service</a></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="btn btn-primary btn-lg back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Back to top button
        const backToTopButton = document.getElementById('backToTop');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });

        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>