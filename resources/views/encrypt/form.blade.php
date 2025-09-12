<!DOCTYPE html>
<html>

<head>
    <title>Form Enkripsi</title>
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #4fc3f7;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --success-color: #28a745;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: var(--dark-color);
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        h2 {
            color: var(--secondary-color);
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        h4 {
            color: var(--secondary-color);
            margin: 20px 0 10px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 16px;
            transition: var(--transition);
            resize: vertical;
            min-height: 120px;
        }

        textarea:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(79, 195, 247, 0.2);
        }

        button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            display: block;
            width: 100%;
            max-width: 200px;
            margin: 0 auto;
        }

        button:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: var(--box-shadow);
        }

        .result-container {
            margin-top: 30px;
            padding: 20px;
            background-color: var(--light-color);
            border-radius: var(--border-radius);
            border-left: 4px solid var(--success-color);
        }

        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: var(--border-radius);
            font-family: 'Courier New', Courier, monospace;
            overflow-x: auto;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: var(--border-radius);
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid var(--success-color);
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            button {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Form Enkripsi (AES-256-CBC)</h2>

        @if (session('cipherText'))
            <div class="result-container">
                <h4>Hasil Enkripsi:</h4>
                <p><strong>Base64 (encoded):</strong></p>
                <pre>{{ session('cipherText') }}</pre>
            </div>
        @endif

        <form method="POST" action="{{ route('encrypt.process') }}">
            @csrf
            <div class="form-group">
                <label for="plaintext">Teks yang ingin dienkripsi:</label>
                <textarea name="plaintext" id="plaintext" placeholder="Masukkan teks yang akan dienkripsi...">{{ old('text') }}</textarea>
            </div>
            <label for="iv">IV (opsional, base64 dari 16 byte):</label>
            <input type="text" name="iv" value="{{ old('iv') }}">
            @if ($errors->has('iv'))
                <div style="color:red">{{ $errors->first('iv') }}</div>
            @endif



            <button type="submit">Enkripsi</button>
        </form>
    </div>
</body>

</html>
