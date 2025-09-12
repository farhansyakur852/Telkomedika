<!DOCTYPE html>
<html>
<head>
    <title>Cek Status Antrian</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(255, 11, 85, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        
        h2 {
            color: #FF0B55;
            margin-bottom: 25px;
            font-size: 28px;
        }
        
        h3 {
            color: #FF0B55;
            margin: 20px 0 10px;
            font-size: 22px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #FFE5EC;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus {
            border-color: #FF0B55;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 11, 85, 0.2);
        }
        
        button {
            background-color: #FF0B55;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        
        button:hover {
            background-color: #E00A4E;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 11, 85, 0.3);
        }

        .btn-back {
            display: block;
            text-align: center;
            background-color: white;
            color: #FF0B55;
            border: 2px solid #FF0B55;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background-color: #FFF5F7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 11, 85, 0.1);
        }
        
        .decoration {
            height: 4px;
            background: linear-gradient(90deg, #FF0B55, #FF8BAE);
            border-radius: 2px;
            margin: 20px 0;
        }
        
        .result-container {
            background-color: #FFF5F7;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            text-align: left;
        }
        
        .result-item {
            margin-bottom: 10px;
            color: #555;
        }
        
        .result-value {
            font-weight: 600;
            color: #FF0B55;
        }
        
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .not-found {
            color: #FF0B55;
            background-color: #FFE5EC;
            padding: 10px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Cek Status Antrian</h2>
        
        <div class="decoration"></div>

        <form method="POST" action="{{ route('antrian.cek') }}">
            @csrf
            <div class="form-group">
                <label for="nama">Masukkan Nama Anda</label>
                <input type="text" name="nama" id="nama" required placeholder="Nama lengkap sesuai pendaftaran">
            </div>
            <button type="submit">Cek Status</button>
            <a href="#" onclick="history.back()" class="btn-back">Kembali</a>
        </form>

        @if(isset($data))
            <div class="result-container">
                <h3>Hasil Pencarian</h3>
                @if($data)
                    <div class="result-item">Nama: <span class="result-value">{{ $data->nama }}</span></div>
                    <div class="result-item">Nomor Antrian: <span class="result-value">{{ $data->nomor_antrian }}</span></div>
                    <div class="result-item">Status: <span class="status result-value">{{ strtoupper($data->status) }}</span></div>
                @else
                    <div class="not-found">Nama tidak ditemukan dalam sistem antrian.</div>
                @endif
            </div>
        @endif
    </div>
</body>
</html>
