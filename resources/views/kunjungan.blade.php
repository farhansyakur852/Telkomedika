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

        /* Visit Management Section */
        .visit-management h4 {
            color: var(--primary-color);
            font-weight: 600;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-color);
            margin-bottom: 25px;
        }

        /* Button Styling */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
            transition: all 0.3s;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background-color: #FF4785;
            border-color: #FF4785;
            transform: translateY(-2px);
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(255, 11, 85, 0.1);
            transition: all 0.3s;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(255, 11, 85, 0.15);
        }

        .card h6 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }

        /* Action Buttons */
        .action-buttons {
            margin-bottom: 20px;
        }

        .action-buttons .btn {
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .action-buttons .btn i {
            margin-right: 5px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .col-md-6 {
                margin-bottom: 20px;
            }

            .action-buttons .btn {
                width: 100%;
                margin-right: 0;
            }
        }

        #sidebar.hide {
            transform: translateX(-250px);
        }

        #sidebar {
            transition: transform 0.3s ease;
        }

        #mainContent {
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 992px) {
            #sidebar {
                position: absolute;
                z-index: 1050;
                top: 56px;
                left: 0;
            }

            #sidebar.hide {
                transform: translateX(-100%);
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <title>Dashboard Kunjungan</title>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-2 fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand text-white font-weight-bolder" href="#">
                <i class="fas fa-hospital-alt text-white icon-rs"></i>
                <h5 class="d-inline">Telkomedika</h5>
            </a>
            <button class="navbar-toggler d-lg-none" type="button" id="sidebarToggle">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="profile d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=FF0B55&color=fff"
                    alt="Profile" class="avatar" title="Profile anda">
                <p class="text-white font-weight-bold name ms-2 mb-0">{{ auth()->user()->name }}</p> <!-- Dinamis -->
                <i class="fas fa-cogs text-white ms-3 dropdown-toggle" role="button" id="settingsDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;" data-bs-toggle="tooltip"
                    title="Pengaturan"></i>
                <!-- Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="settingsDropdown">
                    <li><a class="dropdown-item" href="{{ url('/profiledit') }}">Edit</a></li>
                    <li><a class="dropdown-item" href="{{ url('/ubahpassword') }}">Ubah Password</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar & dashboard -->
    <div class="d-flex" style="margin-top: 56px;">
        <div id="sidebar" class="bg-dark p-4 min-vh-100" style="width: 250px;">
            <ul class="nav flex-column sidebar">
                <!-- Semua role bisa lihat Dashboard -->
                <li class="nav-item">
                    <a class="nav-link text-white {{ Request::is('dashboard*') ? 'active' : '' }}"
                        href="{{ url('/dashboard') }}">
                        <i class="fas fa-chart-pie mr-4"></i> DASHBOARD
                    </a>
                </li>
                <hr class="bg-secondary">

                @if (auth()->user()->role == 'dokter')
                    <!-- Menu khusus dokter -->
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('pasien*') ? 'active' : '' }}"
                            href="{{ url('pasien') }}">
                            <i class="fas fa-book-medical mr-4"></i> DATA PASIEN
                        </a>
                    </li>
                    <hr class="bg-secondary">

                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('file*') ? 'active' : '' }}"
                            href="{{ url('file') }}">
                            <i class="fas fa-file-alt"></i> FILE
                        </a>
                    </li>
                    <hr class="bg-secondary">
                @elseif(auth()->user()->role == 'staff')
                    <!-- Menu khusus staf -->
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('tambahdata*') ? 'active' : '' }}"
                            href="{{ route('tambahdatapasien.create') }}">
                            <i class="fas fa-user-plus me-2"></i> TAMBAH DATA
                        </a>
                    </li>
                    <hr class="bg-secondary">
                    <li class="nav-item">
                        <a class="nav-link text-white {{ Request::is('kunjungan*') ? 'active' : '' }}"
                            href="{{ url('kunjungan') }}">
                            <i class="fas fa-users"></i> KUNJUNGAN
                        </a>
                    </li>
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

        <div id="mainContent" class="flex-grow-1">
            <div class="data-dokter text-white mt-2 p-3">
                <h5><i class="fas fa-users me-2"></i>MANAJEMEN KUNJUNGAN</h5>
            </div>
            <div class="container bg-light border border-secondary border-2 mb-5">
                <div class="container mt-4 visit-management">
                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="kunjungan.html" class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>Daftar Kunjungan Terbaru
                        </a>
                        <a href="export.html" class="btn btn-success">
                            <i class="fas fa-file-export me-2"></i>Ekspor Laporan
                        </a>
                        <a href="{{ route('pengaturan') }}" class="btn btn-secondary">
                            <i class="fas fa-cog me-2"></i>Pengaturan Sistem
                        </a>
                    </div>

                    <h4 class="mb-4"><i class="fas fa-chart-bar me-2"></i>Ringkasan Statistik Kunjungan</h4>

                    <div class="row">
                        <!-- Kunjungan Harian -->
                        <div class="col-md-6 mb-4">
                            <div class="card shadow p-4">
                                <h6><i class="fas fa-calendar-day me-2"></i>Kunjungan Harian</h6>
                                <div class="chart-container">
                                    <canvas id="kunjunganHarianChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Pertumbuhan Pasien -->
                        <div class="col-md-6 mb-4">
                            <div class="card shadow p-4">
                                <h6><i class="fas fa-chart-line me-2"></i>Pertumbuhan Pasien</h6>
                                <div class="chart-container">
                                    <canvas id="pertumbuhanPasienChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Diagnosa Terbanyak -->
                        <div class="col-md-6 mb-4">
                            <div class="card shadow p-4">
                                <h6><i class="fas fa-file-medical me-2"></i>Diagnosa Terbanyak</h6>
                                <div class="chart-container">
                                    <canvas id="diagnosaChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Statistik Tambahan -->
                        <div class="col-md-6 mb-4">
                            <div class="card shadow p-4">
                                <h6><i class="fas fa-info-circle me-2"></i>Informasi Kunjungan</h6>
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="text-center">
                                        <h3 class="text-primary">24</h3>
                                        <small>Kunjungan Hari Ini</small>
                                    </div>
                                    <div class="text-center">
                                        <h3 class="text-success">156</h3>
                                        <small>Kunjungan Minggu Ini</small>
                                    </div>
                                    <div class="text-center">
                                        <h3 class="text-warning">12</h3>
                                        <small>Pasien Baru</small>
                                    </div>
                                </div>
                                <div class="alert alert-primary mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <small>Rata-rata waktu tunggu: 15 menit</small>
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
        // Tooltip Initialization
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        // Chart Initialization
        document.addEventListener('DOMContentLoaded', function() {
            // Kunjungan Harian Chart
            const harianCtx = document.getElementById('kunjunganHarianChart').getContext('2d');
            const harianChart = new Chart(harianCtx, {
                type: 'bar',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                    datasets: [{
                        label: 'Jumlah Kunjungan',
                        data: [12, 19, 15, 20, 18, 10],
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

            // Pertumbuhan Pasien Chart
            const pasienCtx = document.getElementById('pertumbuhanPasienChart').getContext('2d');
            const pasienChart = new Chart(pasienCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    datasets: [{
                        label: 'Pasien Baru',
                        data: [45, 60, 55, 70, 65, 80],
                        backgroundColor: 'rgba(255, 11, 85, 0.1)',
                        borderColor: '#FF0B55',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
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

            // Diagnosa Chart
            const diagnosaCtx = document.getElementById('diagnosaChart').getContext('2d');
            const diagnosaChart = new Chart(diagnosaCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Flu', 'Demam', 'Sakit Kepala', 'Asma', 'Lainnya'],
                    datasets: [{
                        data: [35, 25, 20, 15, 5],
                        backgroundColor: [
                            '#FF0B55',
                            '#FF5C8D',
                            '#FFC2D4',
                            '#D10046',
                            '#FF8EAB'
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
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('hide');
        });

        // Otomatis tampilkan sidebar saat layar besar
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                sidebar.classList.remove('hide');
            }
        });
    });
</script>


</body>

</html>
