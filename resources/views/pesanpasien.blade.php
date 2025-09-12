    <!DOCTYPE html>
<html>
<head>
    <title>Pesan dari Pasien</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background-color: #FFF5F7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(255, 11, 85, 0.1);
        }

        h2 {
            text-align: center;
            color: #FF0B55;
            margin-bottom: 20px;
        }

        .decoration {
            height: 4px;
            background: linear-gradient(90deg, #FF0B55, #FF8BAE);
            border-radius: 2px;
            margin-bottom: 30px;
            width: 100px;
            margin-left: auto;
            margin-right: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #FFE5EC;
        }

        th {
            background-color: #FF0B55;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #FFF5F7;
        }

        tr:hover {
            background-color: #FFE5EC;
        }

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #FF0B55;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-back:hover {
            background-color: #E00A4E;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pesan dari Pasien</h2>
        <div class="decoration"></div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Isi Pesan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesans as $pesan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pesan->nama }}</td>
                        <td>{{ $pesan->email }}</td>
                        <td>{{ $pesan->telepon }}</td>
                        <td>{{ $pesan->isi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada pesan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ url('/dashboard') }}" class="btn-back">← Kembali ke Antrian</a>
    </div>
</body>
</html>
