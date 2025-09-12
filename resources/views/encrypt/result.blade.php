<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Enkripsi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: auto;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin-bottom: 15px;
            background: #f1f1f1;
            padding: 10px;
            border-radius: 6px;
            word-break: break-all;
        }
        strong {
            color: #555;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
        a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hasil Enkripsi</h2>
        <ul>
            <li><strong>Plaintext:</strong> {{ $plaintext }}</li>
            <li><strong>Serialized:</strong> {{ $serialized }}</li>
            <li><strong>IV (base64):</strong> {{ $ivEncoded }}</li>
            <li><strong>Ciphertext (base64):</strong> {{ $ciphertext }}</li>
            <li><strong>Ciphertext (hex):</strong> {{ $cipherHex }}</li>
            <li><strong>MAC:</strong> {{ $mac }}</li>
            <li><strong>Payload (base64):</strong> {{ $jsonPayload }}</li>
            <p>Waktu enkripsi: {{ number_format($elapsed * 1000, 3) }} detik</p>
        </ul>
        <a href="{{ url('/encrypt-form') }}">🔁 Enkripsi Ulang</a>
        <a href="{{ url('/encrypt-ciphertextasli') }}">Tampilkan chipertext asli</a>
    </div>
</body>
</html>
