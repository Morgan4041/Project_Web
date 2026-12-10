<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Monitoring Kehadiran Guru | {{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gradient);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            padding: 20px;
            margin: 0;
        }

        /* --- KARTU LOGIN MODERN --- */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25), 0 10px 10px -5px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .top-accent {
            height: 5px;
            background: var(--primary-gradient);
        }

        .login-header {
            text-align: center;
            padding-top: 30px;
            padding-bottom: 10px;
        }

        .login-header .logo-icon {
            width: 60px;
            height: 60px;
            background: rgba(6, 182, 212, 0.1);
            color: #06b6d4;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 24px;
            margin-bottom: 15px;
            box-shadow: 0 0 0 8px rgba(6, 182, 212, 0.05);
        }

        .login-header h4 {
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .login-header p {
            font-size: 13px;
            color: #64748b;
        }

        /* --- STYLING FORM INPUT --- */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
        }

        .form-control {
            border: 1px solid #cbd5e1;
            padding: 11px 14px;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #06b6d4;
            box-shadow: none;
        }

        .input-group:focus-within {
            border-radius: 8px;
            box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15);
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control,
        .input-group:focus-within .btn-toggle-pass {
            border-color: #06b6d4;
        }

        .btn-toggle-pass {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-left: 0;
            color: #64748b;
        }

        .btn-toggle-pass:hover {
            color: #0f172a;
            background-color: #f1f5f9;
        }

        /* --- TOMBOL UTAMA BERGRADASI --- */
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            border-radius: 8px;
            padding: 12px;
            font-size: 15px;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #0891b2 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }

        /* --- FOOTER KECIL DI BAWAH KARTU --- */
        .login-footer {
            text-align: center;
            padding: 18px;
            font-size: 12px;
            color: #94a3b8;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="top-accent"></div>

        <div class="login-header px-4">
            <div class="logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h4>{{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}</h4>
            <p class="mb-2">Sistem Monitoring Kehadiran Guru</p>
        </div>

        <div class="card-body p-4 pt-2">
            <!-- Pesan Sukses (misalnya setelah logout) -->
            @if(session('success'))
                <div class="alert alert-success p-2 text-center rounded-3 mb-3" style="font-size: 13px;">
                    <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Pesan Error Login / Akun Nonaktif -->
            @if($errors->any() || session('error'))
                <div class="alert alert-danger p-2 text-center rounded-3 mb-3" style="font-size: 13px;">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() ?: session('error') }}
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Username / Email</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="username" class="form-control border-start-0" placeholder="Masukkan username atau email" value="{{ old('username') }}" autocomplete="username" autofocus required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="login_password" name="password" class="form-control border-start-0 border-end-0" placeholder="••••••••" autocomplete="current-password" required>
                        <button type="button" class="btn btn-toggle-pass" onclick="toggleLoginPass()" title="Tampilkan/Sembunyikan Password">
                            <i id="icon_eye" class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sistem
                </button>
            </form>
        </div>

        <div class="login-footer">
            Copyright &copy; {{ date('Y') }} {{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}. All rights reserved.
        </div>
    </div>

    <script>
        function toggleLoginPass() {
            const input = document.getElementById('login_password');
            const icon = document.getElementById('icon_eye');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>