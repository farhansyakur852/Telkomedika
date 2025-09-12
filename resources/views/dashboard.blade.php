<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        :root {
            --primary-color: #FF0B55;
            --primary-light: rgba(255, 11, 85, 0.1);
            --primary-dark: #D10046;
            --secondary-color: #FF5C8D;
            --accent-color: #FFC2D4;
            --light-color: #FFF5F8;
            --dark-color: #2E2E2E;
            --success-color: #28A745;
            --warning-color: #FFC107;
            --danger-color: #DC3545;
            --info-color: #17A2B8;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar Styling */
        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand h5 {
            display: inline-block;
            font-weight: 700;
            margin-left: 8px;
        }

        .icon-rs {
            font-size: 1.5rem;
        }

        .profile img {
            width: 30px;
            height: 30px;
            object-fit: cover;
        }

        .name {
            font-size: 0.9rem;
        }

        /* Sidebar Styling */
        .sidebar {
            position: sticky;
            top: 70px;
        }

        .nav-link {
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(3px);
        }

        .nav-link i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        .nav-link.active {
            background-color: var(--primary-light);
            font-weight: 600;
        }

        /* Mobile Sidebar */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                top: 56px;
                left: -250px;
                width: 250px;
                height: calc(100vh - 56px);
                z-index: 1000;
                background-color: #343a40;
                transition: all 0.3s;
                overflow-y: auto;
            }

            .sidebar.show {
                left: 0;
            }

            .sidebar-backdrop {
                position: fixed;
                top: 56px;
                left: 0;
                width: 100%;
                height: calc(100vh - 56px);
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 999;
                display: none;
            }

            .main-content {
                margin-left: 0 !important;
            }
        }

        /* Main Content Styling */
        .data-dokter {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .container.bg-light {
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 20px;
        }

        /* Dashboard Cards */
        .stat-card {
            border: none;
            border-radius: 10px;
            color: white;
            transition: all 0.3s;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-card .card-body {
            padding: 1.5rem;
            z-index: 2;
        }

        .stat-card i {
            font-size: 2.5rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            top: 20px;
            z-index: 1;
        }

        .stat-card h6 {
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card h4 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .card-primary {
            background-color: var(--primary-color);
        }

        .card-success {
            background-color: var(--success-color);
        }

        .card-warning {
            background-color: var(--warning-color);
        }

        .card-danger {
            background-color: var(--danger-color);
        }

        /* Chart Cards */
        .chart-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            height: 100%;
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .chart-card .card-header {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border-radius: 10px 10px 0 0 !important;
        }

        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }

        /* Welcome Header */
        .welcome-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(255, 11, 85, 0.2);
            position: relative;
            overflow: hidden;
        }

        .welcome-header::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .welcome-header::after {
            content: "";
            position: absolute;
            bottom: -80px;
            right: -30px;
            width: 250px;
            height: 250px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .welcome-header h5 {
            font-weight: 700;
            position: relative;
            z-index: 2;
            margin-bottom: 0.5rem;
        }

        .welcome-header p {
            opacity: 0.9;
            position: relative;
            z-index: 2;
            margin-bottom: 0;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .stat-card {
                margin-bottom: 15px;
            }

            .chart-card {
                margin-bottom: 20px;
            }

            .welcome-header {
                text-align: center;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <title>Dashboard</title>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-2 fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand text-white font-weight-bolder" href="#">
                <i class="fas fa-hospital-alt text-white icon-rs"></i>
                <h5 class="d-inline">Telkomedika</h5>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <div class="profile ms-auto d-flex align-items-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=FF0B55&color=fff"
                        alt="Profile" class="avatar" title="Profile anda">
                    <p class="text-white font-weight-bold name ms-2 mb-0">{{ auth()->user()->name }}</p>
                    <i class="fas fa-cogs text-white ms-3 dropdown-toggle" role="button" id="settingsDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;"
                        data-bs-toggle="tooltip" title="Pengaturan"></i>
                    <!-- Dropdown Menu -->
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="settingsDropdown">
                        <li><a class="dropdown-item" href="{{ url('/profiledit') }}">Edit</a></li>
                        <li><a class="dropdown-item" href="{{ url('/ubahpassword') }}">Ubah Password</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar Backdrop (Mobile Only) -->
    <div class="sidebar-backdrop"></div>

    <!-- Sidebar & dashboard -->
    <div class="row no-gutters" style="margin-top: 56px;">
        <div class="col-md-2 bg-dark p-4 min-vh-100 pt-4 sidebar" id="sidebar">
            <ul class="nav flex-column">
                <!-- Semua role bisa lihat Dashboard -->
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('dashboard*') ? 'active' : '' }}"
                        href="{{ url('/dashboard') }}">
                        <i class="fas fa-chart-pie mr-4"></i> DASHBOARD
                    </a>
                </li>
                <hr class="bg-secondary">

                @if (auth()->user()->role == 'admin')
                    <!-- Menu khusus dokter -->
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('aktivitas*') ? 'active' : '' }}"
                            href="{{ url('aktivitas') }}">
                            <i class="fas fa-book-medical mr-4"></i> AKTIVITAS
                        </a>
                    </li>
                    <hr class="bg-secondary">
                @elseif (auth()->user()->role == 'dokter')
                    <!-- Menu khusus dokter -->
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('pasien*') ? 'active' : '' }}"
                            href="{{ url('pasien') }}">
                            <i class="fas fa-book-medical mr-4"></i> DATA PASIEN
                        </a>
                    </li>
                    <hr class="bg-secondary">

                    {{-- <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('file*') ? 'active' : '' }}"
                            href="{{ url('file') }}">
                            <i class="fas fa-file-alt"></i> FILE
                        </a>
                    </li>
                    <hr class="bg-secondary"> --}}
                @elseif (auth()->user()->role == 'staff')
                    <!-- Menu khusus staf -->
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('tambahdatapasien*') ? 'active' : '' }}"
                            href="{{ route('tambahdatapasien.create') }}">
                            <i class="fas fa-user-plus me-2"></i> TAMBAH DATA
                        </a>
                    </li>
                    <hr class="bg-secondary">
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('antrian*') ? 'active' : '' }}"
                            href="{{ url('antrianstaff') }}">
                            <i class="fas fa-users"></i> ANTRIAN
                        </a>
                        <hr class="bg-secondary">
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('staff/pesan') ? 'active' : '' }}"
                            href="{{ route('staff.pesan') }}">
                            <i class="fas fa-envelope"></i> LIHAT PESAN
                        </a>
                        <hr class="bg-secondary">
                @endif

                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link text-white bg-transparent border-0">
                            <i class="fas fa-sign-out-alt"></i> LOGOUT
                        </button>
                    </form>
                    <hr class="bg-secondary">
                </li>
            </ul>
        </div>

        <div class="col-md-10 main-content">
            <!-- Welcome Header -->
            <div class="welcome-header">
                <h5><i class="fas fa-hospital-user me-2"></i>SELAMAT DATANG DI DASHBOARD</h5>
                <p>Selamat bekerja, {{ auth()->user()->name }}! Berikut ringkasan aktivitas hari ini.</p>
            </div>

            <div class="container bg-light border border-secondary border-2 mb-5">
                <div class="container mt-4">
                    <div class="row">
                        <!-- Jumlah Pasien -->
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="stat-card card-primary">
                                <div class="card-body">
                                    <h6><i class="fas fa-users me-2"></i>Jumlah Pasien</h6>
                                    <h4>{{ $jumlahPasien }}</h4>
                                </div>
                                <i class="fas fa-user-injured"></i>
                            </div>
                        </div>

                        <!-- Kunjungan Hari Ini -->
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="stat-card card-success">
                                <div class="card-body">
                                    <h6><i class="fas fa-calendar-day me-2"></i>Kunjungan Hari Ini</h6>
                                    <h4>{{ $kunjunganHariIni }}</h4>
                                </div>
                                <i class="fas fa-notes-medical"></i>
                            </div>
                        </div>

                        <!-- Jumlah Dokter -->
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="stat-card card-warning">
                                <div class="card-body">
                                    <h6><i class="fas fa-user-md me-2"></i>Dokter Aktif</h6>
                                    <h4>{{ $jumlahDokter }}</h4>
                                </div>
                                <i class="fas fa-user-md"></i>
                            </div>
                        </div>

                        <!-- Total Laporan -->
                        <div class="col-md-6 col-lg-3 mb-4">
                            <div class="stat-card card-danger">
                                <div class="card-body">
                                    <h6><i class="fas fa-file-medical me-2"></i>Total Kunjungan</h6>
                                    <h4>87</h4>
                                </div>
                                <i class="fas fa-file-medical"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container mt-5">
                    <div class="row">
                        <!-- Bar Chart -->
                        <div class="col-md-6 mb-4">
                            <div class="chart-card card">
                                <div class="card-header">
                                    <i class="fas fa-chart-bar me-2"></i>Grafik Kunjungan per Bulan
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="kunjunganChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Doughnut Chart -->
                        <div class="col-md-6 mb-4">
                            <div class="chart-card card">
                                <div class="card-header">
                                    <i class="fas fa-chart-pie me-2"></i>Kategori Pasien
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="kategoriChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Mobile Sidebar Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.querySelector('.sidebar-backdrop');
            const navbarToggler = document.querySelector('.navbar-toggler');

            // Toggle sidebar when navbar toggler is clicked
            navbarToggler.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                backdrop.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
            });

            // Close sidebar when backdrop is clicked
            backdrop.addEventListener('click', function() {
                sidebar.classList.remove('show');
                backdrop.style.display = 'none';
            });

            // Close sidebar when a nav link is clicked (mobile only)
            if (window.innerWidth < 992) {
                const navLinks = document.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        sidebar.classList.remove('show');
                        backdrop.style.display = 'none';
                    });
                });
            }

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('show');
                    backdrop.style.display = 'none';
                }
            });

            // Tooltip Initialization
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

            // Chart Initialization
            // Kunjungan Chart
            const kunjunganCtx = document.getElementById('kunjunganChart').getContext('2d');
            const kunjunganChart = new Chart(kunjunganCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                        'Des'
                    ],
                    datasets: [{
                        label: 'Jumlah Kunjungan',
                        data: [120, 190, 150, 200, 180, 100, 140, 160, 175, 195, 210, 230],
                        backgroundColor: '#FF0B55',
                        borderColor: '#D10046',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Kategori Pasien Chart
            const kategoriCtx = document.getElementById('kategoriChart').getContext('2d');
            const kategoriChart = new Chart(kategoriCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Anak-anak', 'Dewasa', 'Lansia', 'Ibu Hamil'],
                    datasets: [{
                        data: [35, 45, 15, 5],
                        backgroundColor: [
                            '#FF0B55',
                            '#FF5C8D',
                            '#FFC2D4',
                            '#D10046'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>
