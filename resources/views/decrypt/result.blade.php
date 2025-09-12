<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Dekripsi</title>
    <style>
        :root {
            --primary: #4cc9f0;
            --primary-dark: #3aa9dc;
            --secondary: #4895ef;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --success: #38b000;
            --border-radius: 10px;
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
            background-color: #f0f8ff;
            color: var(--dark);
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 40px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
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
            background: linear-gradient(to bottom, var(--primary), var(--success));
        }

        h2 {
            color: var(--primary-dark);
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 28px;
            position: relative;
            padding-left: 15px;
        }

        h2::before {
            content: '🔓';
            position: absolute;
            left: -5px;
        }

        .result-list {
            list-style: none;
            margin: 30px 0;
        }

        .result-item {
            background-color: var(--light);
            margin-bottom: 20px;
            padding: 20px;
            border-radius: var(--border-radius);
            border: 1px solid rgba(72, 149, 239, 0.2);
            transition: var(--transition);
            position: relative;
        }

        .result-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
            border-color: rgba(72, 149, 239, 0.4);
        }

        .result-item strong {
            color: var(--primary-dark);
            font-weight: 600;
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .result-item pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 15px;
            color: var(--dark);
            line-height: 1.5;
            margin: 0;
        }

        .execution-time {
            background-color: #e6f7ff;
            padding: 15px;
            border-radius: var(--border-radius);
            margin: 25px 0;
            border-left: 4px solid var(--secondary);
            font-size: 15px;
        }

        .execution-time strong {
            color: var(--secondary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 28px;
            font-size: 16px;
            font-weight: 500;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(76, 201, 240, 0.3);
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(76, 201, 240, 0.4);
        }

        .btn i {
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 30px;
                margin: 20px auto;
            }
            
            h2 {
                font-size: 24px;
            }
            
            .result-item {
                padding: 15px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .container {
                padding: 20px 15px;
            }
            
            h2 {
                font-size: 22px;
            }
            
            .btn {
                width: 100%;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hasil Dekripsi</h2>
        
        <ul class="result-list">
            <li class="result-item">
                <strong>Plaintext</strong>
                <pre>{{ $plaintext }}</pre>
            </li>
        </ul>
        
        <div class="execution-time">
            <strong>Waktu dekripsi:</strong> {{ $elapsedMs }} detik
        </div>
        
        <a href="{{ url('/decrypt-form') }}" class="btn">
            <i>↻</i> Dekripsi Ulang
        </a>
    </div>
</body>
</html> 