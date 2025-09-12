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

        /* Custom Navbar Toggler */
        .custom-toggler {
            width: 30px;
            height: 20px;
            position: relative;
            transition: .5s ease-in-out;
            cursor: pointer;
            border: none;
            background: transparent;
            padding: 0;
        }

        .custom-toggler span {
            display: block;
            position: absolute;
            height: 3px;
            width: 100%;
            background: rgba(0, 0, 0, .55);
            border-radius: 3px;
            opacity: 1;
            left: 0;
            transform: rotate(0deg);
            transition: .25s ease-in-out;
        }

        .custom-toggler span:nth-child(1) {
            top: 0;
        }

        .custom-toggler span:nth-child(2),
        .custom-toggler span:nth-child(3) {
            top: 10px;
        }

        .custom-toggler span:nth-child(4) {
            top: 20px;
        }

        .custom-toggler.open span:nth-child(1) {
            top: 10px;
            width: 0%;
            left: 50%;
        }

        .custom-toggler.open span:nth-child(2) {
            transform: rotate(45deg);
        }

        .custom-toggler.open span:nth-child(3) {
            transform: rotate(-45deg);
        }

        .custom-toggler.open span:nth-child(4) {
            top: 10px;
            width: 0%;
            left: 50%;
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

        /* Patient Management Section */
        .patient-management {
            padding: 20px;
        }

        /* Action Buttons */
        .action-buttons .btn {
            margin-right: 8px;
            margin-bottom: 8px;
            transition: all 0.3s;
        }

        .action-buttons .btn:hover {
            transform: translateY(-2px);
        }

        .btn-info {
            background-color: var(--info-color);
            border-color: var(--info-color);
        }

        .btn-info:hover {
            background-color: #138496;
            border-color: #117a8b;
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* Search and Filter */
        .form-search {
            position: relative;
        }

        .form-search .form-control {
            padding-left: 40px;
            border-radius: 20px;
        }

        .form-search::before {
            content: "\f002";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            left: 15px;
            top: 10px;
            color: var(--primary-color);
            z-index: 10;
        }

        .form-select {
            border-radius: 20px;
            padding: 5px 15px;
        }

        /* Table Styling */
        .table-container {
            overflow-x: auto;
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            text-align: center;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: all 0.2s;
        }

        .table tbody tr:hover {
            background-color: var(--primary-light);
        }

        .table td {
            vertical-align: middle;
            text-align: center;
        }

        /* Action Buttons in Table */
        .btn-sm {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
            margin: 2px;
        }

        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
        }

        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        /* Pagination */
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .pagination .page-link {
            color: var(--primary-color);
        }

        /* Modal Styling */
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .action-buttons .btn {
                width: 100%;
                margin-right: 0;
            }

            .form-search {
                margin-top: 10px;
            }

            .table-responsive {
                font-size: 0.9rem;
            }
        }
    </style>

    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <title>Kelola Data Pasien</title>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-2 fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand text-white font-weight-bolder" href="#">
                <i class="fas fa-hospital-alt text-white icon-rs"></i>
                <h5 class="d-inline">Telkomedika</h5>
            </a>
            <button class="custom-toggler" type="button" id="navbarToggler">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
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

                @if (auth()->user()->role == 'dokter')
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

        <div class="col-md-10 main-content">
            <div class="data-dokter text-white mt-2 p-3">
                <h5><i class="fas fa-user-injured me-2"></i>KELOLA DATA PASIEN</h5>
            </div>
            <div class="container bg-light border border-secondary border-2 mb-5 patient-management">
                <!-- Action Buttons -->
                {{-- <div class="action-buttons mb-4">
                    <a href="{{ route('tambahdatapasien.create') }}" class="btn btn-info">
                        <i class="fas fa-user-plus me-2"></i>Tambah Data
                    </a>
                </div> --}}

                <!-- Search and Filter -->
                <form>
                    <div class="row g-2 mb-4">
                        <div class="col-md-2">
                            <div class="input-group">
                                <label class="input-group-text bg-white border-end-0">Show</label>
                                <select id="antrian" class="form-select">
                                    <option selected>10</option>
                                    <option>25</option>
                                    <option>50</option>
                                    <option>100</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-search">
                                <input class="form-control" type="search" placeholder="Cari Pasien..."
                                    aria-label="Search">
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Patient Table -->
                <div class="table-container">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama</th>
                                <th>No Handphone</th>
                                <th>Alamat</th>
                                <th>Tanggal Lahir</th>
                                <th>NIK</th>
                                <th>riwayat</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $index => $p)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->nomor }}</td> <!-- Nomor HP disembunyikan -->
                                    <td>{{ $p->alamat }}</td> <!-- Alamat disembunyikan -->
                                    <td>{{ $p->tanggal_lahir }}</td> <!-- Tanggal lahir disembunyikan -->
                                    <td>••••••••••</td> <!-- NIK disembunyikan -->
                                    <td><a href="#" class="btn btn-info btn-sm view-pasien" title="Lihat"
                                            data-riwayat='@json($p->riwayat_list)'>
                                            <i class="fas fa-eye"></i>
                                        </a></td> <!-- Riwayat disembunyikan -->
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">
                                            <!-- Tombol Edit yang memicu modal -->
                                            <a href="{{ route('pasien.edit', ['nik' => base64_encode($p->getOriginal('nik'))]) }}"
                                                class="btn btn-warning btn-sm" title="Tambah">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form
                                                action="{{ route('hapuspasien', ['nik' => $p->encrypted_nik_url]) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm me-1"
                                                    title="Hapus"
                                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-user-slash fa-2x mb-3"
                                            style="color: var(--accent-color);"></i>
                                        <p class="mb-0">Tidak ada data pasien</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination and Info -->
                <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                    <div>
                        <p class="mb-0">
                            Menampilkan {{ $data->firstItem() ?? 0 }} sampai {{ $data->lastItem() ?? 0 }} dari total
                            {{ $data->total() }} data
                        </p>
                    </div>
                    <div>
                        {{ $data->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalDetailRiwayat" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Riwayat Penyakit Pasien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <textarea id="detailRiwayat" class="form-control" rows="10" readonly></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                '[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });

            // View patient details
            $(document).ready(function() {
                $('.view-pasien').on('click', function() {
                    var riwayats = $(this).data('riwayat');
                    var content = '';

                    if (riwayats.length === 0) {
                        content = 'Tidak ada riwayat penyakit.';
                    } else {
                        riwayats.forEach(function(item) {
                            content += `• [${item.tanggal}] ${item.riwayat}\n`;
                        });
                    }

                    $('#detailRiwayat').val(content);
                    $('#modalDetailRiwayat').modal('show');
                });
            });

            // Mobile Sidebar Toggle
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.querySelector('.sidebar-backdrop');
            const navbarToggler = document.getElementById('navbarToggler');

            // Toggle sidebar when navbar toggler is clicked
            navbarToggler.addEventListener('click', function() {
                this.classList.toggle('open');
                sidebar.classList.toggle('show');
                backdrop.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
            });

            // Close sidebar when backdrop is clicked
            backdrop.addEventListener('click', function() {
                navbarToggler.classList.remove('open');
                sidebar.classList.remove('show');
                backdrop.style.display = 'none';
            });

            // Close sidebar when a nav link is clicked (mobile only)
            if (window.innerWidth < 992) {
                const navLinks = document.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        navbarToggler.classList.remove('open');
                        sidebar.classList.remove('show');
                        backdrop.style.display = 'none';
                    });
                });
            }

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    navbarToggler.classList.remove('open');
                    sidebar.classList.remove('show');
                    backdrop.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>
