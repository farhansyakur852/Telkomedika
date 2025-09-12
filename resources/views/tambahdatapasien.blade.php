<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #FF0B55;
            --primary-light: #FF5C8A;
            --primary-dark: #D1003D;
            --text-light: #F8F9FA;
            --text-dark: #212529;
            --bg-light: #FFFFFF;
            --bg-dark: #F1F1F1;
        }

        body {
            padding-top: 80px;
            background-color: var(--bg-dark);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .profile img {
            width: 32px;
            height: 32px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .profile img:hover {
            transform: scale(1.1);
        }

        .profile .name {
            font-size: 0.9rem;
        }

        .profile i {
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .profile i:hover {
            transform: rotate(30deg);
        }

        .form-container {
            background-color: var(--bg-light);
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .form-header {
            background-color: var(--primary-color);
            padding: 15px 20px;
            color: var(--text-light);
        }

        .form-body {
            padding: 25px;
        }

        .form-control,
        .form-select {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(255, 11, 85, 0.25);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 8px 20px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: var(--text-light);
        }

        hr {
            opacity: 0.1;
            margin: 1.5rem 0;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 768px) {
            .form-body {
                padding: 15px;
            }

            .row.mb-3 {
                margin-bottom: 1rem !important;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-2 fixed-top">
        <div class="container">
            <a class="navbar-brand text-white" href="#">
                <i class="fas fa-hospital-alt me-2"></i>
                <span class="fw-bold">Telkomedika</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="profile d-flex align-items-center ms-auto">
                <div class="d-flex align-items-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=FF0B55&color=fff"
                        alt="Profile" class="avatar" title="Profile anda">
                    <p class="text-white font-weight-bold name ms-2 mb-0">{{ auth()->user()->name }}</p>
                    <!-- Dinamis -->
                </div>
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

    <!-- Main Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="form-container mb-5">
                    <div class="form-header">
                        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> DATA PENDAFTARAN PASIEN</h5>
                    </div>
                    <div class="form-body">
                        <form action="{{ route('tambahdatapasien.store') }}" method="POST">
                            @csrf

                            <div class="row mb-4">
                                <label for="nama" class="col-sm-4 col-form-label fw-bold">Nama Lengkap</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent"><i
                                                class="fas fa-user text-muted"></i></span>
                                        <input type="text" class="form-control" id="nama" name="nama"
                                            placeholder="Masukkan Nama Lengkap" required>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="row mb-4">
                                <label for="nik" class="col-sm-4 col-form-label fw-bold">NIK</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent"><i
                                                class="fas fa-id-card text-muted"></i></span>
                                        <input type="text" class="form-control" id="nik" name="nik"
                                            placeholder="Masukkan Nomor Induk Kependudukan" required>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="row mb-4">
                                <label for="nomor" class="col-sm-4 col-form-label fw-bold">Nomor HP</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent"><i
                                                class="fas fa-phone text-muted"></i></span>
                                        <input type="text" class="form-control" id="nomor" name="nomor"
                                            placeholder="Masukkan Nomor HP Aktif" required>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="row mb-4">
                                <label for="alamat" class="col-sm-4 col-form-label fw-bold">Alamat</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent"><i
                                                class="fas fa-map-marker-alt text-muted"></i></span>
                                        <input type="text" class="form-control" id="alamat" name="alamat"
                                            placeholder="Masukkan Alamat Lengkap" required>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="row mb-4">
                                <label for="tanggal_lahir" class="col-sm-4 col-form-label fw-bold">Tanggal
                                    Lahir</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent"><i
                                                class="fas fa-calendar-alt text-muted"></i></span>
                                        <input type="date" class="form-control" id="tanggal_lahir"
                                            name="tanggal_lahir" required>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="row mb-4">
                                <label for="riwayat" class="col-sm-4 col-form-label fw-bold">Riwayat Penyakit</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent"><i
                                                class="fas fa-notes-medical text-muted"></i></span>
                                        <textarea class="form-control" id="riwayat" name="riwayat" placeholder="Masukkan Riwayat Penyakit (jika ada)"
                                            rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary me-3">
                                    <i class="fas fa-save me-2"></i> Simpan Data
                                </button>
                                <a href="{{ url('/dashboard') }}" class="btn btn-outline">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST SUCCESS NOTIFIKASI -->
    @if (session('success'))
        <div class="toast show align-items-center text-white bg-success border-0" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Auto-show toast and redirect
        document.addEventListener('DOMContentLoaded', function() {
            const toastEl = document.querySelector('.toast');
            if (toastEl) {
                const toast = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                toast.show();

                setTimeout(() => {
                    window.location.href = "{{ url('/dashboard') }}";
                }, 3000);
            }
        });
    </script>
</body>

</html>
