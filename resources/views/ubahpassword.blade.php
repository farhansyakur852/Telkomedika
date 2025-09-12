<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password - Telkomedika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #FF0B55;
            --primary-dark: #D60948;
            --primary-light: #FF5C8A;
            --accent-color: #F72585;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .password-card {
            max-width: 500px;
            margin: 0 auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 20px;
            border-bottom: none;
        }
        
        .card-title {
            font-weight: 600;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .card-title i {
            margin-right: 10px;
            font-size: 24px;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(255, 11, 85, 0.15);
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            padding: 12px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            color: white;
        }
        
        .btn-submit:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            transform: translateY(-2px);
        }
        
        .btn-back {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            color: #555;
            padding: 12px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
            text-align: center;
            display: block;
        }
        
        .btn-back:hover {
            background: #e9ecef;
            transform: translateY(-2px);
            color: var(--primary-dark);
            text-decoration: none;
        }
        
        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
        }
        
        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }
        
        .strength-meter {
            height: 5px;
            background: #e9ecef;
            border-radius: 3px;
            margin-top: 8px;
            overflow: hidden;
        }
        
        .strength-meter-fill {
            height: 100%;
            width: 0;
            transition: width 0.3s;
        }
        
        .requirements {
            font-size: 13px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 3px;
        }
        
        .requirement i {
            margin-right: 5px;
            font-size: 12px;
        }
        
        .requirement.valid {
            color: #28a745;
        }
        
        .button-group {
            margin-top: 20px;
        }
        
        @media (max-width: 768px) {
            .password-card {
                margin: 20px;
            }
            
            .card-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card password-card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-key"></i> Ubah Password
                        </h4>
                    </div>
                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success mb-4">
                                <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any()))
                            <div class="alert alert-danger mb-4">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                             @method('PUT')  <!-- ini penting supaya Laravel menganggap ini PUT -->
                            <div class="mb-4">
                                <label class="form-label">Password Baru</label>
                                <div class="password-container">
                                    <input type="password" id="password" name="password" class="form-control" required>
                                    <i class="fas fa-eye toggle-password" onclick="togglePassword('password')"></i>
                                </div>
                                <div class="strength-meter">
                                    <div class="strength-meter-fill" id="strength-meter"></div>
                                </div>
                                <div class="requirements">
                                    <div class="requirement" id="length-req">
                                        <i class="fas fa-circle"></i> Minimal 8 karakter
                                    </div>
                                    <div class="requirement" id="number-req">
                                        <i class="fas fa-circle"></i> Mengandung angka
                                    </div>
                                    <div class="requirement" id="special-req">
                                        <i class="fas fa-circle"></i> Mengandung karakter khusus
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Konfirmasi Password</label>
                                <div class="password-container">
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                                    <i class="fas fa-eye toggle-password" onclick="togglePassword('password_confirmation')"></i>
                                </div>
                            </div>
                            
                            <div class="button-group">
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-save me-2"></i> Simpan Password Baru
                                </button>
                                <a href="{{ route('dashboard') }}" class="btn btn-back">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const icon = passwordInput.nextElementSibling;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Password strength meter
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const meter = document.getElementById('strength-meter');
            const lengthReq = document.getElementById('length-req');
            const numberReq = document.getElementById('number-req');
            const specialReq = document.getElementById('special-req');
            
            // Check requirements
            const hasLength = password.length >= 8;
            const hasNumber = /\d/.test(password);
            const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
            
            // Update requirement indicators
            lengthReq.className = hasLength ? 'requirement valid' : 'requirement';
            numberReq.className = hasNumber ? 'requirement valid' : 'requirement';
            specialReq.className = hasSpecial ? 'requirement valid' : 'requirement';
            
            if (hasLength) lengthReq.innerHTML = '<i class="fas fa-check-circle"></i> Minimal 8 karakter';
            else lengthReq.innerHTML = '<i class="fas fa-circle"></i> Minimal 8 karakter';
            
            if (hasNumber) numberReq.innerHTML = '<i class="fas fa-check-circle"></i> Mengandung angka';
            else numberReq.innerHTML = '<i class="fas fa-circle"></i> Mengandung angka';
            
            if (hasSpecial) specialReq.innerHTML = '<i class="fas fa-check-circle"></i> Mengandung karakter khusus';
            else specialReq.innerHTML = '<i class="fas fa-circle"></i> Mengandung karakter khusus';
            
            // Calculate strength
            let strength = 0;
            if (hasLength) strength += 1;
            if (hasNumber) strength += 1;
            if (hasSpecial) strength += 1;
            
            // Update meter
            meter.style.width = (strength * 33.33) + '%';
            meter.style.backgroundColor = 
                strength === 0 ? '#dc3545' :
                strength === 1 ? '#ffc107' :
                strength === 2 ? '#fd7e14' : '#28a745';
        });
    </script>
</body>
</html>