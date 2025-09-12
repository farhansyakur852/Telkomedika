<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Dekripsi Payload</title>
    <style>
        :root {
            --primary: #5e60ce;
            --primary-dark: #4e4ec9;
            --secondary: #7400b8;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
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
            max-width: 900px;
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
            padding-bottom: 15px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 2px;
        }

        .result-section {
            margin-bottom: 30px;
        }

        .result-section strong {
            display: block;
            color: var(--primary-dark);
            margin-bottom: 12px;
            font-size: 18px;
            font-weight: 600;
        }

        pre {
            background-color: #f5f7ff;
            padding: 20px;
            border-radius: var(--border-radius);
            border-left: 4px solid var(--primary);
            font-family: 'Courier New', Courier, monospace;
            font-size: 15px;
            line-height: 1.5;
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-x: auto;
            margin-bottom: 20px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }

        .execution-time {
            background-color: #e6f7ff;
            padding: 15px;
            border-radius: var(--border-radius);
            margin: 25px 0;
            font-size: 16px;
            text-align: center;
            border-left: 4px solid var(--success);
        }

        .execution-time strong {
            color: var(--secondary);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 14px 28px;
            font-size: 16px;
            font-weight: 500;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(94, 96, 206, 0.2);
            position: relative;
            overflow: hidden;
        }

        .btn-back:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(94, 96, 206, 0.3);
        }

        .btn-back::before {
            content: '←';
            margin-right: 8px;
            transition: var(--transition);
        }

        .btn-back:hover::before {
            transform: translateX(-5px);
        }

        @media (max-width: 768px) {
            .container {
                padding: 30px;
            }
            
            h2 {
                font-size: 24px;
            }
            
            pre {
                padding: 15px;
                font-size: 14px;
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
            
            .btn-back {
                width: 100%;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hasil Dekripsi Payload</h2>

        <div class="result-section">
            <strong>Plaintext:</strong>
            <pre>{{ $plaintext }}</pre>
        </div>

        <div class="result-section">
            <strong>Payload (Base64):</strong>
            <pre>{{ $payloadBase64 }}</pre>
        </div>

        <div class="execution-time">
            <strong>Waktu dekripsi:</strong> {{ $elapsedMs }} detik
        </div>

        <a href="{{ route('decrypt.payload.form') }}" class="btn-back">Kembali ke Form Dekripsi Payload</a>
    </div>
</body>
</html>