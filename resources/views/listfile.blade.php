<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar File</title>

    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">

    <!-- Bootstrap CSS & FontAwesome -->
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
            --gray-color: #6C757D;
            --success-color: #28A745;
            --warning-color: #FFC107;
            --danger-color: #DC3545;
        }

        body {
            background-color: var(--light-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-color);
        }

        .container {
            max-width: 1200px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--accent-color);
        }

        .page-title {
            color: var(--primary-color);
            font-weight: 600;
            margin: 0;
        }

        .btn-back {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .search-box {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .search-box .form-control {
            padding-left: 40px;
            border-radius: 20px;
            border: 1px solid var(--accent-color);
            box-shadow: 0 2px 8px rgba(255, 11, 85, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: var(--primary-color);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(255, 11, 85, 0.1);
            overflow: hidden;
            background-color: white;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 14px 12px;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: var(--primary-light);
        }

        .table td,
        .table th {
            vertical-align: middle;
            padding: 12px;
            border-color: rgba(0, 0, 0, 0.05);
        }

        .badge {
            padding: 6px 10px;
            font-weight: 500;
            font-size: 0.75rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-sm {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            transition: all 0.2s;
        }

        .btn-info {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-info:hover {
            background-color: #FF4785;
            border-color: #FF4785;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .btn-danger:hover {
            background-color: #C82333;
            border-color: #BD2130;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
        }

        .file-icon {
            margin-right: 8px;
            color: var(--primary-color);
        }

        .file-pdf {
            color: #E63946;
        }

        .file-excel {
            color: #2A9D8F;
        }

        .status-badge {
            min-width: 100px;
            display: inline-block;
            text-align: center;
        }

        /* Empty state styling */
        .empty-state {
            text-align: center;
            padding: 30px;
            color: var(--gray-color);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 15px;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5">
        <div class="page-header">
            <div>
                <a href="{{ url('/file') }}" class="btn btn-back btn-sm mb-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <h3 class="page-title">📂 Daftar File</h3>
            </div>
        </div>

        <!-- Kolom Pencarian -->
        <div class="search-box mb-4">
            <i class="fas fa-search"></i>
            <input type="text" class="form-control" id="searchInput" placeholder="Cari file...">
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID File</th>
                            <th>Nama File</th>
                            <th>Nama Enkripsi</th>
                            <th>Ukuran</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="fileTableBody">
                        @forelse ($files as $file)
                            <tr>
                                <td>{{ $file->id }}</td>
                                <td>
                                    <i
                                        class="far fa-file{{ pathinfo($file->name, PATHINFO_EXTENSION) == 'pdf' ? '-pdf file-pdf' : (pathinfo($file->name, PATHINFO_EXTENSION) == 'xlsx' ? '-excel file-excel' : '-alt') }} file-icon"></i>
                                    {{ $file->name }}
                                </td>
                                <td>{{ $file->path }}</td>
                                <td>
                                    @php
                                        $fullPath = storage_path('app/public/' . $file->path);
                                        $size = file_exists($fullPath) ? filesize($fullPath) : 0;
                                        $sizeFormatted =
                                            $size >= 1048576
                                                ? round($size / 1048576, 2) . ' MB'
                                                : round($size / 1024, 2) . ' KB';
                                    @endphp
                                    {{ $sizeFormatted }}
                                </td>
                                <td>{{ $file->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if ($file->type == 'encrypted')
                                        <span class="badge bg-success status-badge">Terenkripsi</span>
                                    @elseif($file->type == 'decrypted')
                                        <span class="badge bg-warning text-dark status-badge">Terdekripsi</span>
                                    @else
                                        <span class="badge bg-secondary status-badge">Unknown</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ asset('storage/' . $file->path) }}" target="_blank"
                                            class="btn btn-sm btn-info" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('file.delete', $file->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus file ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyState">
                                <td colspan="7" class="empty-state">
                                    <i class="fas fa-file-exclamation"></i>
                                    <h5>Tidak ada file tersedia</h5>
                                    <p>Belum ada file yang diupload</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Search Script -->
    <script>
        document.getElementById("searchInput").addEventListener("input", function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#fileTableBody tr");
            let hasResults = false;

            rows.forEach(row => {
                let cells = row.getElementsByTagName("td");
                let match = false;
                for (let i = 0; i < cells.length; i++) {
                    if (cells[i].textContent.toLowerCase().includes(filter)) {
                        match = true;
                        hasResults = true;
                        break;
                    }
                }
                row.style.display = match ? "" : "none";
            });

            // Show empty state if no results
            let emptyState = document.getElementById("emptyState");
            if (!hasResults && rows.length > 0) {
                if (!emptyState) {
                    emptyState = document.createElement("tr");
                    emptyState.id = "emptyState";
                    emptyState.innerHTML = `
                        <td colspan="7" class="empty-state">
                            <i class="fas fa-file-exclamation"></i>
                            <h5>Tidak ada hasil ditemukan</h5>
                            <p>Coba gunakan kata kunci lain</p>
                        </td>
                    `;
                    document.getElementById("fileTableBody").appendChild(emptyState);
                }
                emptyState.style.display = "";
            } else if (emptyState) {
                emptyState.style.display = "none";
            }
        });
    </script>
</body>

</html>
