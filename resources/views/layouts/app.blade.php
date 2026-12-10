<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Monitoring Kehadiran Guru - {{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter & Roboto -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom Style Modern UI / Adminator Next-Gen -->
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --body-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --card-hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* --- SIDEBAR MODERN --- */
        .sidebar {
            width: 270px;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            overflow-y: auto;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 20px rgba(0,0,0,0.05);
            border-right: 1px solid rgba(255, 255, 255, 0.03);
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        
        .sidebar .brand {
            padding: 24px 20px;
            font-size: 18px;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 0.5px;
        }
        
        .brand-text {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-left: 10px;
            font-weight: 800;
        }

        .sidebar .menu-category {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #64748b;
            padding: 0 24px;
            margin-top: 20px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .sidebar a.nav-link-custom {
            color: #94a3b8;
            text-decoration: none;
            padding: 11px 24px;
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            border-left: 3px solid transparent;
            margin: 4px 12px;
            border-radius: 8px;
        }
        
        .sidebar a.nav-link-custom i {
            margin-right: 12px;
            font-size: 16px;
            width: 20px;
            text-align: center;
            transition: transform 0.2s;
        }
        
        .sidebar a.nav-link-custom:hover {
            color: #ffffff;
            background-color: var(--sidebar-hover);
            transform: translateX(3px);
        }

        .sidebar a.nav-link-custom:hover i {
            transform: scale(1.1);
            color: #06b6d4;
        }
        
        .sidebar a.nav-link-custom.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.2) 0%, rgba(6, 182, 212, 0.05) 100%);
            border-left: 3px solid #06b6d4;
            font-weight: 600;
        }
        .sidebar a.nav-link-custom.active i {
            color: #06b6d4;
        }

        /* --- USER CARD DI SIDEBAR --- */
        .user-card-sidebar {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 15px;
            margin: 0 15px 20px 15px;
            text-align: center;
        }

        /* --- MAIN CONTENT & TOPBAR --- */
        .main-content {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .topbar {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 15px 35px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1040;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .avatar-glow {
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.2);
            transition: all 0.3s;
        }
        .avatar-glow:hover {
            box-shadow: 0 0 0 5px rgba(6, 182, 212, 0.4);
        }

        /* --- TOMBOL GRADASI SPESIAL UNTUK AKUN DI SIDEBAR --- */
        .nav-link-gradient {
            background: var(--primary-gradient);
            color: #ffffff !important;
            border-radius: 8px;
            margin: 4px 12px;
            padding: 11px 24px;
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .nav-link-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #0891b2 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
            color: #ffffff !important;
        }
        .nav-link-gradient i {
            margin-right: 12px;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        /* --- TOMBOL UTAMA LAINNYA --- */
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 16px;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #0891b2 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
        }
        
        .btn-outline-light-custom {
            background: rgba(255, 255, 255, 0.05);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.2s;
        }
        .btn-outline-light-custom:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* --- KARTU KONTEN MODERN --- */
        .content { flex: 1; padding: 30px; }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            margin-bottom: 25px;
            transition: all 0.3s ease;
            background: #ffffff;
        }
        .card:hover {
            box-shadow: var(--card-hover-shadow);
        }
        
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 20px 24px;
            font-weight: 600;
        }

        .card-body {
            padding: 24px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                max-height: 45vh;
            }

            .main-content {
                margin-left: 0;
            }

            .content {
                padding: 22px;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <div class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-graduation-cap text-info fs-4"></i> 
            <span class="brand-text">MONITERA</span>
        </div>

        <!-- Info User Login dalam Card Elegan -->
        @if(Auth::check())
            <div class="user-card-sidebar">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=06b6d4&color=fff&bold=true" alt="User" class="rounded-circle avatar-glow mb-2" width="50">
                <div class="text-white fw-semibold text-truncate" style="font-size: 14px;">{{ Auth::user()->nama }}</div>
                <span class="badge mt-2" style="background: var(--primary-gradient); font-weight: 500; font-size: 11px; padding: 5px 10px; border-radius: 20px;">
                    <i class="fa-solid fa-shield-halved me-1"></i>{{ Auth::user()->role }}
                </span>
            </div>
        @endif

        <div class="menu-list pb-5">
            <!-- Dashboard Utama -->
            <a href="/dashboard" class="nav-link-custom"><i class="fa-solid fa-house"></i> Dashboard</a>

            <!-- Menu Khusus Tata Usaha (TU) — Dikelompokkan Sesuai Revisi -->
            @if(Auth::check() && Auth::user()->role == 'TU')
                <div class="menu-category">Data Master</div>
                <a href="/tu/data-master" class="nav-link-custom"><i class="fa-solid fa-chalkboard-user"></i> Data Guru</a>
                <a href="/tu/data-sekretaris" class="nav-link-custom"><i class="fa-solid fa-user-pen"></i> Data Sekretaris</a>
                <a href="/tu/data-kelas" class="nav-link-custom"><i class="fa-solid fa-chalkboard"></i> Data Kelas</a>

                <div class="menu-category">Jadwal</div>
                <a href="/tu/data-jadwal" class="nav-link-custom"><i class="fa-solid fa-calendar-alt"></i> Data Jadwal</a>
                <a href="/tu/kalender-khusus" class="nav-link-custom"><i class="fa-solid fa-calendar-day"></i> Kalender Khusus</a>

                <div class="menu-category">Presensi</div>
                <a href="/tu/presensi-guru" class="nav-link-custom"><i class="fa-solid fa-clipboard-user"></i> Presensi Guru</a>
                <a href="/tu/tindak-lanjut" class="nav-link-custom"><i class="fa-solid fa-file-signature"></i> Tindak Lanjut</a>
                <a href="/tu/kunci-presensi" class="nav-link-custom"><i class="fa-solid fa-lock"></i> Kunci Presensi</a>

                <div class="menu-category">Pengaturan Sistem</div>
                <a href="/tu/pengaturan" class="nav-link-custom"><i class="fa-solid fa-gear"></i> Pengaturan</a>
                <a href="/tu/audit-log" class="nav-link-custom"><i class="fa-solid fa-list-check"></i> Audit Log</a>
                <a href="/tu/pengumuman" class="nav-link-custom"><i class="fa-solid fa-bullhorn"></i> Pengumuman</a>
            @endif

            <!-- Menu Khusus Kepala Sekolah -->
            @if(Auth::check() && Auth::user()->role == 'Kepala Sekolah')
                <div class="menu-category">Menu Kepala Sekolah</div>
                <a href="/kepsek/dashboard" class="nav-link-custom"><i class="fa-solid fa-chart-pie"></i> Pemantauan</a>
                <a href="/kepsek/sanggahan" class="nav-link-custom"><i class="fa-solid fa-scale-balanced"></i> Sanggahan Guru</a>
            @endif

            <!-- Menu Khusus Sekretaris Kelas -->
            @if(Auth::check() && Auth::user()->role == 'Sekretaris')
                <div class="menu-category">Menu Sekretaris</div>
                <a href="/sekretaris/presensi-kelas" class="nav-link-custom"><i class="fa-solid fa-clipboard-list"></i> Input Presensi</a>
            @endif

            <!-- Menu Khusus Guru -->
            @if(Auth::check() && Auth::user()->role == 'Guru')
                <div class="menu-category">Menu Guru</div>
                <a href="/guru/jadwal-saya" class="nav-link-custom"><i class="fa-solid fa-calendar-week"></i> Jadwal Saya</a>
                <a href="/guru/kehadiran-saya" class="nav-link-custom"><i class="fa-solid fa-user-check"></i> Kehadiran Saya</a>
                <a href="/guru/sanggahan" class="nav-link-custom"><i class="fa-solid fa-hand-paper"></i> Ajukan Sanggahan</a>
            @endif

            <!-- Pengaturan Akun & Logout -->
            @if(Auth::check())
                <div class="menu-category mt-4 border-top pt-3 border-secondary border-opacity-25">Akun</div>
                
                <!-- Tombol Ubah Password Bergradasi -->
                <a href="/ubah-password" class="nav-link-gradient">
                    <i class="fa-solid fa-key"></i> Ubah Password
                </a>
                
                <div class="px-3 mt-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light-custom w-100 py-2" style="border-radius: 8px;">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout Sistem
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- MAIN CONTENT AREA -->
    <div class="main-content">
        
        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h5 class="mb-0 fw-bold text-dark d-none d-md-block" style="letter-spacing: -0.5px;">
                    <i class="fa-solid fa-gauge-high text-primary me-2"></i>Sistem Monitoring Kehadiran Guru
                </h5>
            </div>
            <div class="user-profile d-flex align-items-center">
                @if(Auth::check())
                    <div class="text-end me-3 d-none d-md-block">
                        <div class="fw-bold text-dark" style="font-size: 14px;">{{ Auth::user()->nama }}</div>
                        <div class="text-muted" style="font-size: 11px; font-weight: 500;">{{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}</div>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=06b6d4&color=fff&bold=true" alt="User" class="rounded-circle avatar-glow" width="40" height="40">
                @else
                    <span class="me-3 fw-medium text-muted">Tamu</span>
                    <i class="fa-solid fa-circle-user text-muted fs-3"></i>
                @endif
            </div>
        </div>

        <!-- TEMPAT KONTEN DINAMIS BERUBAH -->
        <div class="content">
            @yield('content')
        </div>

        <!-- FOOTER -->
        <footer class="text-center text-muted fs-6 py-4 mt-auto border-top bg-white">
            <small>Copyright &copy; {{ date('Y') }} <strong>{{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}</strong>. Designed with Modern UI.</small>
        </footer>

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script untuk menandai menu aktif otomatis -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let currentUrl = window.location.pathname;
            let navLinks = document.querySelectorAll('.sidebar a.nav-link-custom');
            navLinks.forEach(link => {
                let href = link.getAttribute('href');
                if(currentUrl.includes(href) && href !== '/') {
                    navLinks.forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                } else if(currentUrl === href) {
                    navLinks.forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>