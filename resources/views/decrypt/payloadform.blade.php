<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Dekripsi Payload</title>
    <style>
        :root {
            --primary: #5e60ce;
            --primary-dark: #4e4ec9;
            --secondary: #7400b8;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --danger: #ef476f;
            --success: #06d6a0;
            --warning: #ffd166;
            --border-radius: 8px;
            --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        body {
            background-color: #f0f4f8;
            color: var(--dark);
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
        }

        h2 {
            color: var(--primary);
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 28px;
            text-align: center;
            position: relative;
        }

        h2::after {
            content: '🔐';
            position: absolute;
            right: 20px;
            opacity: 0.1;
            font-size: 80px;
            z-index: 0;
        }

        .error-container {
            background-color: #ffebee;
            border-left: 4px solid var(--danger);
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
        }

        .error-container ul {
            list-style-type: none;
            color: var(--danger);
            font-weight: 500;
        }

        .error-container li {
            padding: 5px 0;
            display: flex;
            align-items: center;
        }

        .error-container li::before {
            content: '⚠';
            margin-right: 8px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: var(--primary-dark);
            font-size: 16px;
        }

        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 15px;
            transition: var(--transition);
            background-color: var(--light);
            min-height: 180px;
            resize: vertical;
            font-family: 'Courier New', Courier, monospace;
        }

        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(94, 96, 206, 0.2);
        }

        textarea::placeholder {
            color: #adb5bd;
            font-style: italic;
        }

        .btn-submit {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-submit:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(94, 96, 206, 0.2);
        }

        .btn-submit::after {
            content: '→';
            position: absolute;
            right: 20px;
            opacity: 0;
            transition: var(--transition);
        }

        .btn-submit:hover::after {
            opacity: 1;
            right: 15px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 30px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            h2::after {
                font-size: 60px;
                right: 10px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .container {
                padding: 25px 15px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            textarea {
                padding: 12px;
                min-height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Dekripsi Payload (JSON base64)</h2>

        @if ($errors->any())
            <div class="error-container">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('decrypt.payload.process') }}">
            @csrf
            <div class="form-group">
                <label for="payload">Payload (base64):</label>
                <textarea id="payload" name="payload" placeholder="Masukkan payload JSON yang dienkripsi dalam format base64...">{{ old('payload') }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Dekripsi Payload</button>
        </form>
    </div>
</body>
</html>