<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hasil Pencarian Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<div class="container my-5">
    <h2>Hasil Pencarian Dokter untuk: "{{ $namaDokter }}"</h2>

    @if($dokters->count() > 0)
        <ul class="list-group mt-3">
            @foreach ($dokters as $dokter)
                <li class="list-group-item">
                    {{ $dokter->name }} &mdash; {{ $dokter->email }}
                </li>
            @endforeach
        </ul>
    @else
        <p class="mt-3">Dokter tidak ditemukan.</p>
    @endif

    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Kembali</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

{{-- <form action="{{ url('/') }}" method="GET">
                            <div class="mb-3">
                                <label for="namaDokter" class="form-label">Nama Dokter</label>
                                <input type="text" class="form-control" id="namaDokter" name="namaDokter"
                                    placeholder="Masukkan nama dokter" value="{{ request('namaDokter') }}">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i> Cari Dokter
                            </button>
                        </form>
                    </div>
                    @if (request('namaDokter'))
                        <div class="mt-3">
                            <h6>Hasil Pencarian untuk: "{{ $namaDokter }}"</h6>

                            @if ($dokters && count($dokters) > 0)
                                <ul class="list-group mt-2">
                                    @foreach ($dokters as $dokter)
                                        <li class="list-group-item">
                                            <strong>Dokter : {{ $dokter->name }}</strong><br>
                                            <small class="text-muted">{{ $dokter->specialization }}</small><br>
                                            <span class="badge bg-primary">{{ $dokter->email }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <div class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-circle me-2"></i> Dokter tidak ditemukan.
                                </div>
                            @endif
                        </div>
                    @endif --}}