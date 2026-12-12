<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Monitoring Kehadiran Guru | {{ \App\Models\Pengaturan::ambil('nama_sekolah', 'SMAN 1 Rawamerta') }}</title>

    <!-- Mazer Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* Palet warna selaras dengan identitas gedung & gerbang SMAN 1 Rawamerta */
            --school-navy: #162447;
            --school-navy-light: #1f3466;
            --school-terracotta: #d95d24;
            --school-gold: #f59e0b;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 1.5rem;
            background-color: #1e293b;
            background-image:
                linear-gradient(135deg, rgba(15, 23, 42, 0.80) 0%, rgba(22, 36, 71, 0.72) 100%),
                url("{{ asset('assets/static/images/bg-sekolah.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .login-container {
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        /* Panel Identitas Sekolah (Kiri) */
        .brand-side {
            background: linear-gradient(160deg, var(--school-navy) 0%, var(--school-navy-light) 70%, #2a437c 100%);
            color: #ffffff;
            padding: 3rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            border-right: 4px solid var(--school-terracotta);
        }

        .logo-box {
            width: 84px;
            height: 84px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.1);
            border: 1.5px solid rgba(245, 158, 11, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            backdrop-filter: blur(4px);
        }

        .logo-box img {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }

        .accent-line {
            width: 44px;
            height: 4px;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--school-terracotta), var(--school-gold));
            margin: 1rem 0;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 1.5rem 0 0 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 0.65rem;
        }

        .feature-list li i {
            color: var(--school-gold);
            width: 16px;
            text-align: center;
        }

        /* Panel Form Login (Kanan) */
        .form-side {
            padding: 3rem 2.75rem;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .system-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background-color: #fff7ed;
            color: var(--school-terracotta);
            border: 1px solid #fed7aa;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            padding: 0.35rem 0.85rem;
            border-radius: 99px;
            text-transform: uppercase;
            width: fit-content;
            margin-bottom: 0.9rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.45rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .icon-left {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.95rem;
            z-index: 4;
        }

        .input-custom {
            height: 46px;
            padding-left: 2.7rem;
            padding-right: 2.7rem;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-size: 0.92rem;
            color: #1e293b;
            transition: all 0.2s ease;
        }

        .input-custom:focus {
            border-color: var(--school-navy-light);
            box-shadow: 0 0 0 0.2rem rgba(31, 52, 102, 0.14);
        }

        .btn-eye {
            position: absolute;
            top: 50%;
            right: 0.75rem;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #94a3b8;
            padding: 0.25rem 0.4rem;
            cursor: pointer;
            z-index: 4;
        }

        .btn-eye:hover {
            color: var(--school-navy);
        }

        .btn-masuk {
            height: 46px;
            background-color: var(--school-navy);
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.02em;
            transition: all 0.2s ease;
        }

        .btn-masuk:hover {
            background-color: var(--school-navy-light);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(22, 36, 71, 0.28);
        }

        .copyright-text {
            margin-top: 1.25rem;
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.82rem;
            text-align: center;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
        }

        @media (max-width: 767.98px) {
            .brand-side {
                padding: 2rem 1.75rem;
                border-right: none;
                border-bottom: 4px solid var(--school-terracotta);
            }
            .form-side {
                padding: 2rem 1.75rem;
            }
            .feature-list {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="row g-0">
            <!-- KOLOM KIRI: IDENTITAS SEKOLAH -->
            <div class="col-md-5 brand-side">
                <div>
                    <div class="logo-box">
                        <img src="{{ asset('assets/static/images/logo-sekolah.png') }}"
                             alt="Logo Sekolah"
                             onerror="this.style.display='none'; document.getElementById('fallback-crest').style.display='block';">
                        <i id="fallback-crest" class="fa-solid fa-graduation-cap text-warning fs-1" style="display: none;"></i>
                    </div>

                    <div class="text-uppercase fw-semibold text-warning" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                        Portal Akademik & Kepegawaian
                    </div>
                    <h4 class="fw-bold text-white mt-1 mb-0" style="line-height: 1.35;">
                        {{ \App\Models\Pengaturan::ambil('nama_sekolah', 'SMAN 1 Rawamerta') }}
                    </h4>

                    <div class="accent-line"></div>

                    <p class="mb-0" style="font-size: 0.88rem; color: rgba(255,255,255,0.82); line-height: 1.6;">
                        Sistem Informasi Monitoring Kehadiran Guru berbasis digital untuk pencatatan jadwal, presensi kelas, dan rekapitulasi bulanan.
                    </p>

                    <ul class="feature-list">
                        <li><i class="fa-solid fa-circle-check"></i> Pemantauan Kehadiran Real-Time</li>
                        <li><i class="fa-solid fa-circle-check"></i> Rekapitulasi Kehadiran Bulanan</li>
                        <li><i class="fa-solid fa-circle-check"></i> Verifikasi & Sanggahan Terintegrasi</li>
                    </ul>
                </div>

                <div class="pt-3 mt-3 border-top border-white border-opacity-10" style="font-size: 0.78rem; color: rgba(255,255,255,0.65);">
                    <i class="fa-solid fa-location-dot me-1 text-warning"></i> Kabupaten Karawang, Jawa Barat
                </div>
            </div>

            <!-- KOLOM KANAN: FORM LOGIN -->
            <div class="col-md-7 form-side">
                <div class="system-badge">
                    <i class="fa-solid fa-shield-halved"></i> MONITERA SYSTEM
                </div>

                <h3 class="fw-bold text-dark mb-1">Selamat Datang</h3>
                <p class="text-muted mb-4" style="font-size: 0.9rem;">
                    Silakan masuk menggunakan akun Guru, Sekretaris, Kepala Sekolah, atau Tata Usaha.
                </p>

                <!-- Pesan Sukses (misalnya setelah logout) -->
                @if(session('success'))
                    <div class="alert alert-success py-2 px-3 rounded-3 mb-3 d-flex align-items-center" style="font-size: 0.86rem;">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Pesan Error Login / Akun Nonaktif -->
                @if($errors->any() || session('error'))
                    <div class="alert alert-danger py-2 px-3 rounded-3 mb-3 d-flex align-items-center" style="font-size: 0.86rem;">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <span>{{ $errors->first() ?: session('error') }}</span>
                    </div>
                @endif

                <form action="/login" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label">Username atau Email</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user icon-left"></i>
                            <input type="text"
                                   id="username"
                                   name="username"
                                   class="form-control input-custom"
                                   placeholder="Masukkan username atau email"
                                   value="{{ old('username') }}"
                                   autocomplete="username"
                                   autofocus
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="login_password" class="form-label">Kata Sandi</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock icon-left"></i>
                            <input type="password"
                                   id="login_password"
                                   name="password"
                                   class="form-control input-custom"
                                   placeholder="Masukkan kata sandi"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="btn-eye" onclick="toggleLoginPass()" title="Tampilkan/Sembunyikan Password">
                                <i id="icon_eye" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-masuk">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="copyright-text">
        &copy; {{ date('Y') }} <strong>{{ \App\Models\Pengaturan::ambil('nama_sekolah', 'SMAN 1 Rawamerta') }}</strong> &mdash; Sistem Monitoring Kehadiran Guru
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