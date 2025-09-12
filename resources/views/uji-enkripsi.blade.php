<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji Enkripsi AES-256</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f9f9f9;
        }

        h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            vertical-align: top;
            word-break: break-word;
        }

        th {
            background-color: #2c3e50;
            color: #fff;
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .alert {
            padding: 15px;
            background-color: #e74c3c;
            color: white;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h2>Uji Enkripsi AES-256 Data Pasien</h2>

    @if (isset($error))
        <div class="alert">{{ $error }}</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Field</th>
                    <th>Plaintext</th>
                    <th>Panjang Plaintext</th>
                    <th>Ciphertext (Base64)</th>
                    <th>Panjang Cipher (Base64)</th>
                    <th>Ciphertext (Hex)</th>
                    <th>Panjang Cipher (Hex)</th>
                    <th>Waktu Enkripsi (detik)</th>
                    <th>Waktu Dekripsi (detik)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($encryptedData as $key => $cipher)
                    @php
                        $base64 = $cipher;
                        $decoded = base64_decode($cipher); // raw binary
                        $hex = bin2hex($decoded);
                    @endphp
                    <tr>
                        <td>{{ ucfirst($key) }}</td>
                        <td>{{ $decryptedData[$key] }}</td>
                        <td>{{ strlen($decryptedData[$key]) }}</td>
                        <td>{{ $base64 }}</td>
                        <td>{{ strlen($base64) }}</td>
                        <td>{{ $hex }}</td>
                        <td>{{ strlen($hex) }}</td>
                        <td>{{ number_format($timingData[$key]['encrypt_time'], 6) }}</td>
                        <td>{{ number_format($timingData[$key]['decrypt_time'], 6) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
