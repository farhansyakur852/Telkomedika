<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <title>Dashboard</title>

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
            overflow-x: hidden;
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
            color: #cbd5e0;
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
        }

        .nav-link.active {
            background-color: var(--primary-light);
            font-weight: 600;
            color: white;
        }

        /* Main Content Styling */
        .data-dokter {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
        }

        .content-container {
            background-color: white;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 25px;
        }

        /* File Management Cards */
        .file-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            height: 100%;
            overflow: hidden;
        }

        .file-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .file-card .card-header {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border-radius: 10px 10px 0 0 !important;
            padding: 12px 20px;
        }

        .file-card .card-body {
            padding: 20px;
        }

        .file-card h6 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .file-card i {
            margin-right: 8px;
        }

        /* Form Elements */
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(255, 11, 85, 0.25);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        /* Action Buttons */
        .action-btn {
            font-weight: 500;
            letter-spacing: 0.5px;
            padding: 8px 15px;
            border-radius: 6px;
        }

        /* Section Header */
        .section-header {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-color);
        }

        .section-header i {
            margin-right: 10px;
        }

        /* Sidebar Responsive Behavior */
        .sidebar-container {
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-overlay {
            position: fixed;
            top: 56px;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar-container {
                position: fixed;
                left: -250px;
                width: 250px;
                height: calc(100vh - 56px);
                overflow-y: auto;
            }

            .sidebar-container.show {
                left: 0;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .file-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-2 fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand text-white font-weight-bolder" href="#">
                <i class="fas fa-hospital-alt text-white icon-rs"></i>
                <h5 class="d-inline">Telkomedika</h5>
            </a>
            <button class="navbar-toggler" type="button" id="sidebarToggleBtn">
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
                    <li><a class="dropdown-item" href="{{ url('ubahpassword') }}">Ubah Password</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar & dashboard -->
    <div class="row no-gutters" style="margin-top: 56px;">
        <!-- Sidebar Container -->
        <div class="col-md-2 bg-dark p-4 min-vh-100 pt-4 sidebar-container" id="sidebarContainer">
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

        <!-- Main Content -->
        <div class="col-md-10 p-4 main-content" id="mainContent">
            <div class="data-dokter">
                <h5><i class="fas fa-file-alt me-2"></i> MANAJEMEN FILE</h5>
            </div>

            <div class="content-container">
                <h4 class="section-header">
                    <i class="fas fa-folder-open"></i>Manajemen File
                </h4>

                <div class="mb-4">
                    <a href="{{ url('/listfile') }}" class="btn btn-success action-btn">
                        <i class="fas fa-list-ul me-2"></i> Lihat Daftar File
                    </a>
                </div>

                <div class="row g-4">
                    <!-- Enkripsi File -->
                    <div class="col-md-6">
                        <div class="card file-card">
                            <div class="card-header">
                                <i class="fas fa-lock"></i> Enkripsi File
                            </div>
                            <div class="card-body">
                                <form action="{{ route('file.encrypt') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="fileUpload" class="form-label">Upload File</label>
                                        <input type="file" class="form-control" id="fileUpload" name="file"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="encryptKey" class="form-label">Kunci Enkripsi (AES)</label>
                                        <input type="password" class="form-control" id="encryptKey" name="key"
                                            placeholder="Masukkan kunci enkripsi" required>
                                    </div>
                                    <button class="btn btn-primary w-100 action-btn" type="submit">
                                        <i class="fas fa-key me-2"></i> Enkripsi File
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi File -->
                    <div class="col-md-6">
                        <div class="card file-card">
                            <div class="card-header">
                                <i class="fas fa-unlock"></i> Deskripsi File
                            </div>
                            <div class="card-body">
                                <form action="{{ route('file.decrypt') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="fileDecrypt" class="form-label">Upload File Enkripsi</label>
                                        <input type="file" class="form-control" id="fileDecrypt" name="file"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="decryptKey" class="form-label">Kunci Deskripsi (AES)</label>
                                        <input type="password" class="form-control" id="decryptKey" name="key"
                                            placeholder="Masukkan kunci deskripsi" required>
                                    </div>
                                    <button class="btn btn-warning w-100 action-btn" type="submit">
                                        <i class="fas fa-unlock-alt me-2"></i> Deskripsi File
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltip Initialization
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

            // Sidebar Toggle Functionality
            const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
            const sidebarContainer = document.getElementById('sidebarContainer');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');

            // Function to toggle sidebar
            function toggleSidebar() {
                sidebarContainer.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
                
                // Save state to local storage
                localStorage.setItem('sidebarState', sidebarContainer.classList.contains('show') ? 'open' : 'closed');
            }

            // Event listeners
            sidebarToggleBtn.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', toggleSidebar);

            // Check local storage for sidebar state on mobile
            function checkSidebarState() {
                if (window.innerWidth <= 768) {
                    const sidebarState = localStorage.getItem('sidebarState');
                    if (sidebarState === 'open') {
                        sidebarContainer.classList.add('show');
                        sidebarOverlay.classList.add('show');
                    }
                } else {
                    // On desktop, always show sidebar
                    sidebarContainer.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                }
            }

            // Initialize on load
            checkSidebarState();

            // Handle window resize
            window.addEventListener('resize', checkSidebarState);
        });
    </script>
</body>

</html>