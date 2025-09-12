<!DOCTYPE html>
<html>
<head>
    <title>Halaman Staff - Antrian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #FFF5F7;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(255, 11, 85, 0.1);
            padding: 30px;
        }

        h2 {
            color: #FF0B55;
            margin-bottom: 20px;
            font-size: 28px;
            text-align: center;
        }

        .success-message {
            background-color: #E8F5E9;
            color: #4CAF50;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .btn-kembali {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #FFE5EC;
            color: #FF0B55;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-kembali:hover {
            background-color: #FF0B55;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(255, 11, 85, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #FFE5EC;
        }

        th {
            background-color: #FF0B55;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #FFF5F7;
        }

        tr:hover {
            background-color: #FFE5EC;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-menunggu {
            color: #FF9800;
        }

        .status-dipanggil {
            color: #2196F3;
        }

        .status-selesai {
            color: #4CAF50;
        }

        .action-form {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        select {
            padding: 8px 12px;
            border: 2px solid #FFE5EC;
            border-radius: 6px;
            background-color: white;
            color: #555;
            font-size: 14px;
            transition: all 0.3s;
        }

        select:focus {
            outline: none;
            border-color: #FF0B55;
            box-shadow: 0 0 0 3px rgba(255, 11, 85, 0.2);
        }

        .btn {
            padding: 8px 16px;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 14px;
        }

        .btn-update {
            background-color: #FF0B55;
            color: white;
        }

        .btn-update:hover {
            background-color: #E00A4E;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(255, 11, 85, 0.3);
        }

        .decoration {
            height: 4px;
            background: linear-gradient(90deg, #FF0B55, #FF8BAE);
            border-radius: 2px;
            margin: 20px auto;
            width: 100px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Antrian</h2>
        
        <div class="decoration"></div>

        <!-- Tombol Kembali -->
        <a href="/dashboard" class="btn btn-kembali">← Kembali</a>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Nomor Antrian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($antrians as $antrian)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $antrian->nama }}</td>
                        <td>{{ $antrian->nomor_antrian }}</td>
                        <td class="status status-{{ $antrian->status }}">{{ $antrian->status }}</td>
                        <td>
                            <form class="action-form" action="{{ route('staff.antrian.update', $antrian->id) }}" method="POST">
                                @csrf
                                <select name="status">
                                    <option value="menunggu" {{ $antrian->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="dipanggil" {{ $antrian->status == 'dipanggil' ? 'selected' : '' }}>Dipanggil</option>
                                    <option value="selesai" {{ $antrian->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                <button type="submit" class="btn btn-update">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
