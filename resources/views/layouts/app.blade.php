<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Kehadiran Guru - {{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}</title>

    <!-- Mazer Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Sejajarkan tinggi header sidebar dengan navbar atas */
        .sidebar-wrapper .sidebar-header {
            height: 74px;
            padding: 0 1.75rem !important;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #e9ecef;
        }
        .navbar-top {
            height: 74px;
        }
        /* Penyesuaian ikon Font Awesome & badge di menu Mazer */
        .sidebar-wrapper .menu .sidebar-link {
            display: flex;
            align-items: center;
        }
        .sidebar-wrapper .menu .sidebar-link i {
            width: 1.25rem;
            text-align: center;
            font-size: 1rem;
        }
        .sidebar-wrapper .menu .sidebar-title {
            font-size: 0.75rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-top: 1.25rem;
        }
        /* Kartu bersih dan profesional */
        .card {
            border: 1px solid #e9ecef;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        }
        .card-header {
            border-bottom: 1px solid #f1f3f5;
        }

        /* ==================== OPTIMASI GLOBAL CETAK (PRINT) ==================== */
        @media print {
            html, body {
                background: #fff !important;
                color: #000 !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Sembunyikan elemen navigasi & chrome web */
            #sidebar,
            .sidebar-wrapper,
            #main > header,
            .navbar-top,
            #main-content > footer,
            .no-print,
            .d-print-none {
                display: none !important;
            }

            /* Reset margin-left 300px bawaan Mazer agar konten penuh selebar kertas */
            #app,
            #main,
            #main-content,
            .page-content,
            .page-heading {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                height: auto !important;
                display: block !important;
                background: #fff !important;
            }

            /* Hilangkan bayangan & border kartu pembungkus */
            .card {
                border: none !important;
                box-shadow: none !important;
                background: transparent !important;
                margin-bottom: 0 !important;
            }
            .card-header,
            .card-body {
                padding-left: 0 !important;
                padding-right: 0 !important;
                background: transparent !important;
            }

            /* Pastikan tabel tidak terpotong container scroll */
            .table-responsive {
                overflow: visible !important;
                width: 100% !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div id="app">
        <!-- SIDEBAR MAZER -->
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="logo">
                            <a href="/dashboard" class="d-flex align-items-center text-decoration-none">
                                <i class="fa-solid fa-graduation-cap text-primary fs-4 me-2"></i>
                                <span class="fw-bold fs-4 text-primary" style="letter-spacing: 0.5px;">MONITERA</span>
                            </a>
                        </div>
                        <div class="sidebar-toggler x">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>

                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu Utama</li>

                        <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }}">
                            <a href="/dashboard" class="sidebar-link">
                                <i class="fa-solid fa-house"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <!-- MENU TATA USAHA (TU) -->
                        @if(Auth::check() && Auth::user()->role == 'TU')
                            <li class="sidebar-title">Data Master</li>
                            <li class="sidebar-item {{ request()->is('tu/data-master*') ? 'active' : '' }}">
                                <a href="/tu/data-master" class="sidebar-link">
                                    <i class="fa-solid fa-chalkboard-user"></i>
                                    <span>Data Guru</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/data-sekretaris*') ? 'active' : '' }}">
                                <a href="/tu/data-sekretaris" class="sidebar-link">
                                    <i class="fa-solid fa-user-pen"></i>
                                    <span>Data Sekretaris</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/data-kelas*') ? 'active' : '' }}">
                                <a href="/tu/data-kelas" class="sidebar-link">
                                    <i class="fa-solid fa-chalkboard"></i>
                                    <span>Data Kelas</span>
                                </a>
                            </li>

                            <li class="sidebar-title">Jadwal</li>
                            <li class="sidebar-item {{ request()->is('tu/data-jadwal*') ? 'active' : '' }}">
                                <a href="/tu/data-jadwal" class="sidebar-link">
                                    <i class="fa-solid fa-calendar-alt"></i>
                                    <span>Data Jadwal</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/kalender-khusus*') ? 'active' : '' }}">
                                <a href="/tu/kalender-khusus" class="sidebar-link">
                                    <i class="fa-solid fa-calendar-day"></i>
                                    <span>Kalender Khusus</span>
                                </a>
                            </li>

                            <li class="sidebar-title">Presensi</li>
                            <li class="sidebar-item {{ request()->is('tu/presensi-guru*') ? 'active' : '' }}">
                                <a href="/tu/presensi-guru" class="sidebar-link">
                                    <i class="fa-solid fa-clipboard-user"></i>
                                    <span>Presensi Guru</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/rekap-bulanan*') ? 'active' : '' }}">
                                <a href="/tu/rekap-bulanan" class="sidebar-link">
                                    <i class="fa-solid fa-table-cells"></i>
                                    <span>Rekap Matriks Bulanan</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/tindak-lanjut*') ? 'active' : '' }}">
                                <a href="/tu/tindak-lanjut" class="sidebar-link">
                                    <i class="fa-solid fa-file-signature"></i>
                                    <span>Tindak Lanjut</span>
                                    @if(($badgeTindakLanjutPending ?? 0) > 0)
                                        <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.7rem;" title="{{ $badgeTindakLanjutPending }} tindak lanjut belum selesai">
                                            {{ $badgeTindakLanjutPending }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/kunci-presensi*') ? 'active' : '' }}">
                                <a href="/tu/kunci-presensi" class="sidebar-link">
                                    <i class="fa-solid fa-lock"></i>
                                    <span>Kunci Presensi</span>
                                </a>
                            </li>

                            <li class="sidebar-title">Pengaturan Sistem</li>
                            <li class="sidebar-item {{ request()->is('tu/pengaturan*') ? 'active' : '' }}">
                                <a href="/tu/pengaturan" class="sidebar-link">
                                    <i class="fa-solid fa-gear"></i>
                                    <span>Pengaturan</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/audit-log*') ? 'active' : '' }}">
                                <a href="/tu/audit-log" class="sidebar-link">
                                    <i class="fa-solid fa-list-check"></i>
                                    <span>Audit Log</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('tu/pengumuman*') ? 'active' : '' }}">
                                <a href="/tu/pengumuman" class="sidebar-link">
                                    <i class="fa-solid fa-bullhorn"></i>
                                    <span>Pengumuman</span>
                                </a>
                            </li>
                        @endif

                        <!-- MENU KEPALA SEKOLAH -->
                        @if(Auth::check() && Auth::user()->role == 'Kepala Sekolah')
                            <li class="sidebar-title">Menu Kepala Sekolah</li>
                            <li class="sidebar-item {{ request()->is('kepsek/dashboard*') ? 'active' : '' }}">
                                <a href="/kepsek/dashboard" class="sidebar-link">
                                    <i class="fa-solid fa-chart-pie"></i>
                                    <span>Pemantauan</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('kepsek/rekap-bulanan*') ? 'active' : '' }}">
                                <a href="/kepsek/rekap-bulanan" class="sidebar-link">
                                    <i class="fa-solid fa-table-cells"></i>
                                    <span>Rekap Matriks Bulanan</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('kepsek/sanggahan*') ? 'active' : '' }}">
                                <a href="/kepsek/sanggahan" class="sidebar-link">
                                    <i class="fa-solid fa-scale-balanced"></i>
                                    <span>Sanggahan Guru</span>
                                    @if(($badgeSanggahanPending ?? 0) > 0)
                                        <span class="badge bg-warning text-dark rounded-pill ms-auto fw-bold" style="font-size: 0.7rem;" title="{{ $badgeSanggahanPending }} sanggahan menunggu validasi">
                                            {{ $badgeSanggahanPending }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                        @endif

                        <!-- MENU SEKRETARIS KELAS -->
                        @if(Auth::check() && Auth::user()->role == 'Sekretaris')
                            <li class="sidebar-title">Menu Sekretaris</li>
                            <li class="sidebar-item {{ request()->is('sekretaris/presensi-kelas*') ? 'active' : '' }}">
                                <a href="/sekretaris/presensi-kelas" class="sidebar-link">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                    <span>Input Presensi</span>
                                    @if(($badgeBelumAbsenSekre ?? 0) > 0)
                                        <span class="badge bg-primary rounded-pill ms-auto" style="font-size: 0.7rem;" title="{{ $badgeBelumAbsenSekre }} mata pelajaran hari ini belum dicatat">
                                            {{ $badgeBelumAbsenSekre }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                        @endif

                        <!-- MENU GURU -->
                        @if(Auth::check() && Auth::user()->role == 'Guru')
                            <li class="sidebar-title">Menu Guru</li>
                            <li class="sidebar-item {{ request()->is('guru/jadwal-saya*') ? 'active' : '' }}">
                                <a href="/guru/jadwal-saya" class="sidebar-link">
                                    <i class="fa-solid fa-calendar-week"></i>
                                    <span>Jadwal Saya</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('guru/kehadiran-saya*') ? 'active' : '' }}">
                                <a href="/guru/kehadiran-saya" class="sidebar-link">
                                    <i class="fa-solid fa-user-check"></i>
                                    <span>Kehadiran Saya</span>
                                </a>
                            </li>
                            <li class="sidebar-item {{ request()->is('guru/sanggahan*') ? 'active' : '' }}">
                                <a href="/guru/sanggahan" class="sidebar-link">
                                    <i class="fa-solid fa-hand-paper"></i>
                                    <span>Ajukan Sanggahan</span>
                                    @if(($badgeSanggahanGuru ?? 0) > 0)
                                        <span class="badge bg-info text-dark rounded-pill ms-auto fw-bold" style="font-size: 0.7rem;" title="{{ $badgeSanggahanGuru }} sanggahan sedang diproses">
                                            {{ $badgeSanggahanGuru }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                        @endif

                        <!-- PENGATURAN AKUN -->
                        @if(Auth::check())
                            <li class="sidebar-title">Akun</li>
                            <li class="sidebar-item {{ request()->is('ubah-password*') ? 'active' : '' }}">
                                <a href="/ubah-password" class="sidebar-link">
                                    <i class="fa-solid fa-key"></i>
                                    <span>Ubah Password</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <form action="{{ route('logout') }}" method="POST" id="logout-form-sidebar">
                                    @csrf
                                    <a href="#" class="sidebar-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
                                        <i class="fa-solid fa-right-from-bracket text-danger"></i>
                                        <span>Logout Sistem</span>
                                    </a>
                                </form>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <!-- AREA KONTEN UTAMA (FULL HEIGHT FLEX) -->
        <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
            <header>
                <nav class="navbar navbar-expand navbar-light navbar-top border-bottom bg-white">
                    <div class="container-fluid">
                        <a href="#" class="burger-btn d-block">
                            <i class="bi bi-justify fs-3"></i>
                        </a>

                        <div class="ms-3 d-none d-md-block">
                            <span class="fw-semibold text-dark" style="font-size: 0.92rem;">
                                Sistem Monitoring Kehadiran Guru
                            </span>
                        </div>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <div class="dropdown ms-auto">
                                @if(Auth::check())
                                    <a href="#" data-bs-toggle="dropdown" aria-expanded="false" class="text-decoration-none">
                                        <div class="user-menu d-flex align-items-center">
                                            <div class="user-name text-end me-3">
                                                <h6 class="mb-0 text-gray-600 fw-bold" style="font-size: 0.9rem;">{{ Auth::user()->nama }}</h6>
                                                <p class="mb-0 text-sm text-primary fw-semibold" style="font-size: 0.75rem;">{{ Auth::user()->role }}</p>
                                            </div>
                                            <div class="user-img d-flex align-items-center">
                                                <div class="avatar avatar-md">
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=435ebe&color=fff&bold=true" alt="Avatar">
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border" aria-labelledby="dropdownMenuButton" style="min-width: 12rem;">
                                        <li>
                                            <h6 class="dropdown-header">Halo, {{ Auth::user()->nama }}!</h6>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="/ubah-password">
                                                <i class="fa-solid fa-key me-2 text-muted"></i> Ubah Password
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                @else
                                    <span class="text-muted fw-medium">Tamu</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </nav>
            </header>

            <!-- KONTEN DINAMIS & FOOTER MENEMPEL DI BAWAH -->
            <div id="main-content" class="flex-grow-1 d-flex flex-column">
                <div class="page-content">
                    @yield('content')
                </div>

                <footer class="mt-auto pt-3 border-top">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted gap-2" style="font-size: 0.85rem;">
                        <div>
                            &copy; {{ date('Y') }} <strong>{{ \App\Models\Pengaturan::ambil('nama_sekolah', 'Monitera') }}</strong>
                        </div>
                        <div>
                            Sistem Informasi Monitoring Kehadiran Guru
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- Mazer Core JS -->
    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>

    @stack('scripts')
</body>
</html>