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
            color: #333;
        }

        /* Navbar Styling */
        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1rem;
        }

        .navbar-brand h5 {
            display: inline-block;
            font-weight: 700;
            margin-left: 8px;
            color: white;
        }

        .icon-rs {
            font-size: 1.5rem;
            color: white;
        }

        .profile img {
            width: 30px;
            height: 30px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        .name {
            font-size: 0.9rem;
            color: white;
            font-weight: 500;
        }

        /* Sidebar Styling */
        .sidebar-container {
            position: sticky;
            top: 70px;
            height: calc(100vh - 70px);
            overflow-y: auto;
            background-color: #2E2E2E;
        }

        .nav-link {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
            color: #e0e0e0;
            font-weight: 500;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(3px);
            color: white;
        }

        .nav-link i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
            color: var(--accent-color);
        }

        .nav-link.active {
            background-color: var(--primary-light);
            font-weight: 600;
            color: white;
        }

        .nav-link.active i {
            color: var(--primary-color);
        }

        /* Main Content Styling */
        .data-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
        }

        .data-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .data-header i {
            margin-right: 10px;
        }

        .data-container {
            background-color: white;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-top: none;
        }

        /* Table Styling */
        .table {
            margin-bottom: 0;
        }

        .table thead {
            background-color: var(--primary-color);
            color: white;
        }

        .table thead th {
            border-bottom: none;
            padding: 12px 15px;
            font-weight: 600;
        }

        .table tbody tr {
            transition: all 0.2s;
        }

        .table tbody tr:hover {
            background-color: var(--primary-light);
        }

        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
        }

        /* Status Indicators */
        .text-success {
            color: var(--success-color) !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        /* Button Styling */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 11, 85, 0.3);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .data-container {
                padding: 15px;
            }

            .table-responsive {
                border-radius: 0;
            }
        }

        /* Sidebar Toggle */
        #sidebar {
            width: 250px;
            transition: all 0.3s ease;
        }

        #sidebar.hide {
            transform: translateX(-250px);
        }

        #mainContent {
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 992px) {
            #sidebar {
                position: fixed;
                z-index: 1000;
                height: calc(100vh - 56px);
            }

            #mainContent {
                margin-left: 0;
            }
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border-radius: 8px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            padding: 8px 15px;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary-color);
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>

    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <title>Dashboard Kunjungan</title>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark py-2 fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hospital-alt icon-rs"></i>
                <h5 class="d-inline">Telkomedika</h5>
            </a>
            <button class="navbar-toggler" type="button" id="sidebarToggle">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="profile d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=FF0B55&color=fff"
                    alt="Profile" class="avatar" title="Profile anda">
                <p class="name ms-2 mb-0">{{ auth()->user()->name }}</p>
                <i class="fas fa-cog ms-3 dropdown-toggle" role="button" id="settingsDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;" data-bs-toggle="tooltip"
                    title="Pengaturan"></i>
                <!-- Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="settingsDropdown">
                    <li><a class="dropdown-item" href="{{ url('/profiledit') }}"><i
                                class="fas fa-user-edit me-2"></i>Edit Profil</a></li>
                    <li><a class="dropdown-item" href="{{ url('/ubahpassword') }}"><i class="fas fa-key me-2"></i>Ubah
                            Password</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar & dashboard -->
    <div class="d-flex" style="margin-top: 56px;">
        <div id="sidebar" class="bg-dark">
            <div class="sidebar-container p-3">
                <ul class="nav flex-column">
                    <!-- Semua role bisa lihat Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('dashboard*') ? 'active' : '' }}"
                            href="{{ url('/dashboard') }}">
                            <i class="fas fa-chart-pie"></i> DASHBOARD
                        </a>
                    </li>
                    <hr class="bg-secondary my-2">

                    @if (auth()->user()->role == 'admin')
                        <!-- Menu khusus admin -->
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('aktivitas*') ? 'active' : '' }}"
                                href="{{ url('aktivitas') }}">
                                <i class="fas fa-book-medical"></i> AKTIVITAS
                            </a>
                        </li>
                        <hr class="bg-secondary my-2">
                    @elseif (auth()->user()->role == 'dokter')
                        <!-- Menu khusus dokter -->
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pasien*') ? 'active' : '' }}"
                                href="{{ url('pasien') }}">
                                <i class="fas fa-book-medical"></i> DATA PASIEN
                            </a>
                        </li>
                        <hr class="bg-secondary my-2">

                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('file*') ? 'active' : '' }}" href="{{ url('file') }}">
                                <i class="fas fa-file-alt"></i> FILE
                            </a>
                        </li>
                        <hr class="bg-secondary my-2">
                    @elseif(auth()->user()->role == 'staff')
                        <!-- Menu khusus staf -->
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('tambahdata*') ? 'active' : '' }}"
                                href="{{ route('tambahdatapasien.create') }}">
                                <i class="fas fa-user-plus"></i> TAMBAH DATA
                            </a>
                        </li>
                        <hr class="bg-secondary my-2">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('kunjungan*') ? 'active' : '' }}"
                                href="{{ url('kunjungan') }}">
                                <i class="fas fa-users"></i> KUNJUNGAN
                            </a>
                        </li>
                        <hr class="bg-secondary my-2">
                    @endif

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link text-start w-100 bg-transparent border-0">
                                <i class="fas fa-sign-out-alt"></i> LOGOUT
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <div id="mainContent" class="flex-grow-1 p-3">
            <div class="data-header">
                <h5><i class="fas fa-users"></i>Aktivitas Dokter & Staff</h5>
            </div>

            <div class="data-container">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Waktu</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Peran</th>
                                <th scope="col">Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $index => $log)
                                <tr>
                                    <td>{{ $logs->firstItem() + $index }}</td>
                                    <td>{{ \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i') }}</td>
                                    <td>{{ $log->user_name }}</td>
                                    <td>{{ ucfirst($log->role) }}</td>
                                    <td>{{ $log->aktivitas }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada aktivitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });

            // Sidebar toggle functionality
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');

            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('hide');
            });

            // Automatically show sidebar on large screens
            function handleResize() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('hide');
                } else {
                    sidebar.classList.add('hide');
                }
            }

            // Initial check
            handleResize();

            // Listen for resize events
            window.addEventListener('resize', handleResize);
        });
    </script>
</body>

</html>
