<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Nomor Antrian</title>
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
        
        .success-message {
            color: #4CAF50;
            background-color: #E8F5E9;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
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
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        
        .btn-primary {
            background-color: #FF0B55;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            flex: 1;
        }
        
        .btn-secondary {
            background-color: white;
            color: #FF0B55;
            border: 2px solid #FF0B55;
            padding: 14px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
            flex: 1;
        }
        
        .btn-primary:hover {
            background-color: #E00A4E;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 11, 85, 0.3);
        }
        
        .btn-secondary:hover {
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Ambil Nomor Antrian</h2>
        
        <div class="decoration"></div>

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <form action="{{ route('ambil.nomor') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" required placeholder="Masukkan nama lengkap Anda">
            </div>

            <div class="button-group">
                <a href="{{ url('/') }}" class="btn-secondary" onclick="history.back()">Kembali</a>
                <button type="submit" class="btn-primary">Ambil Nomor Antrian</button>
            </div>
        </form>
    </div>
</body>
</html>