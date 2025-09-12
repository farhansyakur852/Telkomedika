<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tambah Riwayat Pasien - Telkomedika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF0B55;
            --primary-dark: #D60948;
            --primary-light: #FF5C8A;
            --accent: #F72585;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --text: #2b2d42;
            --text-light: #6c757d;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 11, 85, 0.03) 0%, rgba(255, 11, 85, 0.03) 90%),
                linear-gradient(to bottom, #ffffff 0%, #f8f9fa 100%);
        }

        .patient-form-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 20px;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .patient-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            border: none;
            background-color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .patient-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 25px 30px;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }

        .card-header::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .card-title {
            font-weight: 600;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            font-size: 1.8rem;
            position: relative;
            z-index: 1;
        }

        .card-title i {
            margin-right: 15px;
            font-size: 2rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .card-body {
            padding: 35px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            font-weight: 500;
            color: var(--text);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }

        .form-label i {
            margin-right: 10px;
            color: var(--primary);
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .form-control, 
        .form-select {
            border-radius: 10px;
            padding: 14px 18px;
            border: 1px solid #e9ecef;
            transition: all 0.3s;
            font-size: 0.95rem;
            height: auto;
            box-shadow: none;
        }

        .form-control:focus, 
        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(255, 11, 85, 0.15);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: space-between;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 14px 30px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
            letter-spacing: 0.5px;
            color: white;
            text-transform: uppercase;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(255, 11, 85, 0.3);
            flex: 1;
            max-width: 200px;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 11, 85, 0.4);
            color: white;
        }

        .btn-save:active {
            transform: translateY(0);
        }

        .btn-back {
            background: white;
            border: 1px solid #e0e0e0;
            color: var(--text-light);
            padding: 14px 30px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
            text-transform: uppercase;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex: 1;
            max-width: 200px;
        }

        .btn-back:hover {
            background: #f8f9fa;
            color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border-color: #ddd;
            text-decoration: none;
        }

        .btn-back:active {
            transform: translateY(0);
        }

        /* Custom form styling */
        .history-form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .history-input-group {
            display: flex;
            gap: 15px;
        }

        .history-input {
            flex: 1;
        }

        .history-input input[type="text"],
        .history-input input[type="date"] {
            width: 100%;
            padding: 14px 18px;
            border-radius: 10px;
            border: 1px solid #e9ecef;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .history-input input[type="text"]:focus,
        .history-input input[type="date"]:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(255, 11, 85, 0.15);
            outline: none;
        }

        .history-input label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
            font-size: 0.95rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .patient-form-container {
                padding: 15px;
                margin: 1rem auto;
            }

            .card-header {
                padding: 20px;
            }

            .card-body {
                padding: 25px;
            }

            .card-title {
                font-size: 1.5rem;
            }

            .card-title i {
                font-size: 1.6rem;
            }

            .button-group {
                flex-direction: column;
                gap: 10px;
            }

            .btn-save,
            .btn-back {
                width: 100%;
                max-width: none;
            }
        }

        @media (max-width: 576px) {
            .history-input-group {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container patient-form-container">
        <div class="card patient-card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-user-edit"></i> Tambah Riwayat
                </h2>
            </div>
            <div class="card-body">
                <form class="history-form" action="{{ route('riwayat.store', ['nik' => $pasien->nik]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="nik_pasien" value="{{ $pasien->getOriginal('nik') }}">
                    
                    <div class="history-input-group">
                        <div class="history-input">
                            <label for="riwayat"><i class="fas fa-file-medical me-2"></i>Riwayat Penyakit</label>
                            <input type="text" id="riwayat" name="riwayat" placeholder="Masukkan riwayat penyakit" required>
                        </div>
                        
                        <div class="history-input">
                            <label for="tanggal"><i class="fas fa-calendar-alt me-2"></i>Tanggal</label>
                            <input type="date" id="tanggal" name="tanggal" value="{{ now()->toDateString() }}" required>
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <a href="{{ url('pasien') }}" class="btn-back">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add animation when elements come into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.patient-card').forEach(card => {
            observer.observe(card);
        });

        // Set minimum date to today for the date input
        document.getElementById('tanggal').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>