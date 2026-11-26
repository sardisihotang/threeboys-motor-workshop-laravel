<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ $globalBengkel->nama_bengkel ?? 'Nama Bengkel' }}</title>
    
    <!-- Favicon Dinamis -->
    @if(isset($globalBengkel) && $globalBengkel->favicon)
        <link rel="icon" type="image/x-icon" href="{{ asset($globalBengkel->favicon) }}">
    @else
        <link rel="icon" type="image/x-icon" href="https://ui-avatars.com/api/?name=TB&background=4f46e5&color=fff&rounded=true">
    @endif

    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Base Styling - Premium Background */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1rem;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        /* WATERMARK LOGO RAKSASA DI BACKGROUND */
        .bg-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 85vh; /* Ukuran sangat besar */
            height: 85vh;
            object-fit: contain;
            opacity: 0.04; /* Sangat transparan, elegan */
            z-index: -1;
            pointer-events: none;
            filter: grayscale(100%); /* Dibuat abu-abu agar tidak tabrakan warna */
        }

        /* Kotak Login (Efek Glassmorphism Modern) */
        .login-card {
            width: 100%;
            max-width: 360px; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05), 0 5px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.8);
            padding: 2.5rem 2rem;
        }

        /* Wadah Logo Bulat (Diperbesar) */
        .logo-container {
            width: 110px; /* Diperbesar dari 80px */
            height: 110px;
            margin: 0 auto 1.5rem auto;
            border-radius: 50%;
            background: #ffffff;
            padding: 4px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f3f4f6;
        }

        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .logo-container i {
            font-size: 3rem;
            color: #4f46e5;
        }

        /* Label & Input Form */
        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 0.3rem;
        }

        .input-group-text, .form-control, .btn-eye {
            font-size: 0.85rem;
            padding: 0.6rem 0.8rem;
            border: 1px solid #d1d5db;
            background-color: #f9fafb;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
        }

        .form-control:focus ~ .btn-eye,
        .form-control:focus ~ .input-group-text,
        .input-group:focus-within .input-group-text {
            border-color: #4f46e5;
            background-color: #ffffff;
            color: #4f46e5;
        }

        .btn-eye {
            border-left: none;
            color: #6b7280;
            border-top-right-radius: 6px;
            border-bottom-right-radius: 6px;
            cursor: pointer;
        }

        .form-check-input {
            width: 1.1em;
            height: 1.1em;
            border: 2px solid #6b7280;
            cursor: pointer;
            margin-top: 1px;
        }
        .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .form-check-label {
            font-size: 0.75rem;
            color: #1f2937;
            font-weight: 600;
            cursor: pointer;
            padding-left: 3px;
        }

        /* Tombol Login */
        .btn-primary-custom {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            border: none;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-top: 1rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.35);
            color: white;
        }

        @media (max-width: 575.98px) {
            .login-card {
                padding: 2rem 1.5rem;
                max-width: 330px; 
            }
            .logo-container {
                width: 90px;
                height: 90px;
                margin-bottom: 1.2rem;
            }
            .logo-container i {
                font-size: 2.5rem;
            }
            .bg-watermark {
                width: 95vw;
                height: 95vw;
                opacity: 0.03;
            }
        }
    </style>
</head>
<body>

    <!-- PEMANGGILAN LOGO SEBAGAI WATERMARK BACKGROUND -->
    @if(isset($globalBengkel) && $globalBengkel->logo)
        <img src="{{ asset($globalBengkel->logo) }}" alt="Watermark" class="bg-watermark">
    @endif

    <div class="login-card position-relative">
        
        <!-- Pengecekan Logo Bengkel -->
        <div class="logo-container">
            @if(isset($globalBengkel) && $globalBengkel->logo)
                <img src="{{ asset($globalBengkel->logo) }}" alt="Logo Bengkel">
            @else
                <i class="bi bi-wrench-adjustable-circle"></i>
            @endif
        </div>

        <div class="text-center mb-4">
            <h5 class="fw-bold text-dark mb-0">{{ $globalBengkel->nama_bengkel ?? 'Threeboys POS' }}</h5>
            <small class="text-muted" style="font-size: 0.75rem;">Sistem Manajemen & Kasir Bengkel</small>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 text-center rounded-3 mb-3" style="font-size: 0.75rem; border-left: 4px solid #dc2626;">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Username Akses</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0 text-muted" style="border-radius: 6px 0 0 6px;"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control border-start-0 ps-0" value="{{ old('username') }}" placeholder="Ketik username..." required autofocus>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password Sandi</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0 text-muted" style="border-radius: 6px 0 0 6px;"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" id="inputPassword" class="form-control border-start-0 border-end-0 ps-0" placeholder="Ketik password..." required>
                    <button class="btn btn-eye border" type="button" onclick="togglePassword()" tabindex="-1">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-2 mt-1">
                <div class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Ingat Sesi Saya</label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary-custom w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i> MASUK SISTEM
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <small class="text-muted" style="font-size: 0.65rem;">
                <!-- DYNAMIC COPYRIGHT YEAR -->
                &copy; 
                @php
                    $startYear = isset($globalBengkel->created_at) ? $globalBengkel->created_at->format('Y') : date('Y');
                    $currentYear = date('Y');
                @endphp
                {{ $startYear == $currentYear ? $startYear : $startYear . ' - ' . $currentYear }} 
                Hak Cipta Dilindungi.
            </small>
        </div>
    </div>

    <!-- Script untuk fitur melihat password -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("inputPassword");
            const eyeIcon = document.getElementById("eyeIcon");
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                passwordInput.type = "password";
                eyeIcon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }
    </script>
</body>
</html>