@extends('layouts.app')

@section('content')
<div class="page-heading mb-4">
    <!-- ==================== HEADER SAMBUTAN BERSIH (GAYA MAZER) ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3"
             style="border-left: 4px solid #162447; border-radius: 0.7rem;">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    {{ \App\Models\Pengaturan::ambil('nama_sekolah', 'SMAN 1 Rawamerta') }} &bull; Dashboard Utama
                </div>
                <h4 class="fw-bold text-dark mb-1">Selamat Datang, {{ Auth::user()->nama }}</h4>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Pantau aktivitas kehadiran guru, pengumuman sekolah, dan agenda akademik terkini.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                <span class="badge bg-light-secondary text-secondary px-3 py-2" style="font-size: 0.8rem;">
                    <i class="fa-regular fa-calendar me-1"></i> {{ $hari_indo }}, {{ \Carbon\Carbon::parse($hari_ini)->format('d M Y') }}
                </span>
                <span class="badge bg-primary px-3 py-2" style="font-size: 0.8rem;">
                    <i class="fa-solid fa-shield-halved me-1"></i> {{ Auth::user()->role }}
                </span>
            </div>
        </div>
    </div>

    <!-- ==================== BANNER SOROTAN PENGUMUMAN AKTIF ==================== -->
    @if($pengumuman->isNotEmpty())
        @php $pengumumanUtama = $pengumuman->first(); @endphp
        <div class="alert alert-light-primary border border-primary border-opacity-25 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 p-3 px-4" role="alert">
            <div class="d-flex align-items-start gap-3">
                <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 mt-1" style="width: 38px; height: 38px;">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge bg-primary" style="font-size: 0.68rem;">PENGUMUMAN TERBARU</span>
                        <strong class="text-dark" style="font-size: 0.95rem;">{{ $pengumumanUtama->judul }}</strong>
                    </div>
                    <div class="text-secondary" style="font-size: 0.86rem; line-height: 1.5;">
                        {{ \Illuminate\Support\Str::limit($pengumumanUtama->isi, 180) }}
                    </div>
                </div>
            </div>
            <a href="#papanPengumuman" class="btn btn-sm btn-outline-primary fw-semibold flex-shrink-0">
                Lihat Semua ({{ $pengumuman->count() }})
            </a>
        </div>
    @endif

    <!-- ==================== RINGKASAN KEHADIRAN HARI INI (TU) ==================== -->
    @if(Auth::user()->role === 'TU')
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stats-icon blue flex-shrink-0">
                                <i class="fa-solid fa-chalkboard-user fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Total Guru</h6>
                                <h4 class="font-extrabold mb-0">{{ $total_guru ?? 0 }}</h4>
                                <small class="text-muted" style="font-size: 0.74rem;">Terdaftar aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stats-icon green flex-shrink-0">
                                <i class="fa-solid fa-user-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Hadir / Mengajar</h6>
                                <h4 class="font-extrabold text-success mb-0">{{ $guru_hadir ?? 0 }}</h4>
                                <small class="text-muted" style="font-size: 0.74rem;">Pertemuan hari ini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stats-icon purple flex-shrink-0">
                                <i class="fa-solid fa-file-medical fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Izin / Sakit / Dinas</h6>
                                <h4 class="font-extrabold text-warning mb-0">{{ $guru_izin_sakit ?? 0 }}</h4>
                                <small class="text-muted" style="font-size: 0.74rem;">Pertemuan hari ini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stats-icon red flex-shrink-0">
                                <i class="fa-solid fa-user-xmark fs-5"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Tidak Hadir</h6>
                                <h4 class="font-extrabold text-danger mb-0">{{ $guru_tidak_hadir ?? 0 }}</h4>
                                <small class="text-muted" style="font-size: 0.74rem;">Pertemuan hari ini</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ==================== RINGKASAN CEPAT (KEPALA SEKOLAH) ==================== -->
    @if(Auth::user()->role === 'Kepala Sekolah')
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Hadir Hari Ini</h6>
                            <h4 class="font-extrabold text-success mb-0">{{ $guru_hadir ?? 0 }} Sesi</h4>
                        </div>
                        <a href="/kepsek/dashboard" class="btn btn-sm btn-light-primary text-primary fw-semibold">
                            Pemantauan <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Tidak Hadir / Izin Hari Ini</h6>
                            <h4 class="font-extrabold text-danger mb-0">{{ ($guru_tidak_hadir ?? 0) + ($guru_izin_sakit ?? 0) }} Sesi</h4>
                        </div>
                        <a href="/kepsek/rekap-bulanan" class="btn btn-sm btn-light-info text-info fw-semibold">
                            Matriks <i class="fa-solid fa-table-cells ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Sanggahan Menunggu</h6>
                            <h4 class="font-extrabold text-warning mb-0">{{ $sanggahan_pending ?? 0 }} Ajuan</h4>
                        </div>
                        <a href="/kepsek/sanggahan" class="btn btn-sm btn-warning fw-semibold">
                            Validasi <i class="fa-solid fa-scale-balanced ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ==================== RINGKASAN CEPAT (GURU) ==================== -->
    @if(Auth::user()->role === 'Guru' && !empty($info_peran))
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Jadwal Mengajar Hari Ini</h6>
                            <h4 class="font-extrabold text-primary mb-0">{{ $info_peran['jadwal_hari_ini'] ?? 0 }} Kelas</h4>
                        </div>
                        <a href="/guru/jadwal-saya" class="btn btn-sm btn-light-primary text-primary fw-semibold">
                            Jadwal <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Kehadiran Bulan Ini</h6>
                            <h4 class="font-extrabold text-success mb-0">{{ $info_peran['hadir_bulan_ini'] ?? 0 }} Sesi</h4>
                        </div>
                        <a href="/guru/kehadiran-saya" class="btn btn-sm btn-light-success text-success fw-semibold">
                            Riwayat <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Sanggahan Diproses</h6>
                            <h4 class="font-extrabold text-warning mb-0">{{ $info_peran['sanggahan_aktif'] ?? 0 }} Ajuan</h4>
                        </div>
                        <a href="/guru/sanggahan" class="btn btn-sm btn-light-warning text-warning fw-semibold">
                            Sanggahan <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ==================== RINGKASAN CEPAT (SEKRETARIS) ==================== -->
    @if(Auth::user()->role === 'Sekretaris' && !empty($info_peran))
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Kelas Binaan Anda</h6>
                            <h4 class="font-extrabold text-primary mb-0">Kelas {{ $info_peran['nama_kelas'] ?? '-' }}</h4>
                        </div>
                        <a href="/sekretaris/presensi-kelas" class="btn btn-primary fw-semibold">
                            <i class="fa-solid fa-clipboard-list me-1"></i> Input Presensi Hari Ini
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card h-100 mb-0">
                    <div class="card-body px-4 py-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Progres Presensi Hari Ini ({{ $hari_indo }})</h6>
                            <h4 class="font-extrabold text-success mb-0">
                                {{ $info_peran['sudah_diabsen'] ?? 0 }} / {{ $info_peran['total_mapel_hari_ini'] ?? 0 }} Mapel Tercatat
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- ==================== KIRI: PAPAN PENGUMUMAN ==================== -->
        <div class="col-lg-8" id="papanPengumuman">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-bullhorn text-primary me-2"></i> Papan Pengumuman
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light-primary text-primary">
                            {{ count($pengumuman) }} Informasi Aktif
                        </span>
                        @if(Auth::user()->role === 'TU')
                            <a href="/tu/pengumuman" class="btn btn-sm btn-outline-primary fw-semibold">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Kelola
                            </a>
                        @endif
                    </div>
                </div>

                <div class="card-body pt-3">
                    @forelse($pengumuman as $info)
                        <div class="p-3 mb-3 rounded-3 bg-white" style="border: 1px solid #e2e8f0; border-left: 4px solid #435ebe;">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 1rem;">{{ $info->judul }}</h6>
                                    <small class="text-muted" style="font-size: 0.76rem;">
                                        <i class="fa-regular fa-user me-1"></i> Diterbitkan oleh: <strong>{{ $info->pembuat->nama ?? 'Tata Usaha' }}</strong>
                                    </small>
                                </div>
                                @if($info->tanggal_mulai)
                                    <span class="badge bg-light-primary text-primary" style="font-size: 0.75rem;">
                                        <i class="fa-regular fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($info->tanggal_mulai)->format('d M Y') }}
                                        @if($info->tanggal_selesai && $info->tanggal_mulai !== $info->tanggal_selesai)
                                            &ndash; {{ \Carbon\Carbon::parse($info->tanggal_selesai)->format('d M Y') }}
                                        @endif
                                    </span>
                                @endif
                            </div>
                            <p class="mb-0 text-secondary" style="line-height: 1.6; font-size: 0.9rem; white-space: pre-line;">{{ $info->isi }}</p>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <div class="d-inline-flex justify-content-center align-items-center rounded-3 mb-3 bg-light-primary text-primary" style="width: 64px; height: 64px;">
                                <i class="fa-solid fa-envelope-open-text fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Belum ada pengumuman aktif</h6>
                            <p class="mb-0 text-muted" style="font-size: 0.88rem;">Informasi terbaru dari sekolah akan ditampilkan di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ==================== KANAN: INFORMASI SESI & AGENDA SEKOLAH ==================== -->
        <div class="col-lg-4">
            <!-- Kotak 1: Informasi Sesi -->
            <div class="card mb-4">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-user-shield text-primary me-2"></i> Informasi Sesi
                    </h5>
                </div>
                <div class="card-body pt-2">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light-success text-success p-2 me-3 rounded-3">
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                <span class="fw-medium text-secondary">Status Akun</span>
                            </div>
                            <span class="badge bg-light-success text-success px-3">{{ Auth::user()->status ?? 'Aktif' }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light-warning text-warning p-2 me-3 rounded-3">
                                    <i class="fa-regular fa-calendar"></i>
                                </span>
                                <span class="fw-medium text-secondary">Tanggal</span>
                            </div>
                            <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ \Carbon\Carbon::parse($hari_ini)->format('d M Y') }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom-0 pb-1">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light-primary text-primary p-2 me-3 rounded-3">
                                    <i class="fa-solid fa-id-badge"></i>
                                </span>
                                <span class="fw-medium text-secondary">Hak Akses</span>
                            </div>
                            <span class="badge bg-light-primary text-primary px-3">{{ Auth::user()->role }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Kotak 2: Agenda Sekolah -->
            <div class="card mb-0">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-regular fa-calendar-check text-primary me-2"></i> Agenda Sekolah
                    </h5>
                </div>
                <div class="card-body pt-3">
                    @if(isset($agenda_terdekat) && count($agenda_terdekat) > 0)
                        <div class="d-flex flex-column gap-3">
                            @foreach($agenda_terdekat as $agenda)
                                <div class="d-flex align-items-start p-3 rounded-3 bg-white" style="border: 1px solid #e2e8f0;">
                                    <!-- Kotak Tanggal Solid -->
                                    <div class="rounded-2 text-center me-3 flex-shrink-0 overflow-hidden" style="min-width: 50px; border: 1px solid #cbd5e1;">
                                        <div class="text-white fw-bold text-uppercase" style="background-color: #162447; font-size: 0.65rem; padding: 2px 0;">
                                            {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('M') }}
                                        </div>
                                        <div class="fw-bold text-dark bg-white" style="font-size: 1rem; padding: 4px 0;">
                                            {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d') }}
                                        </div>
                                    </div>

                                    <!-- Detail Agenda -->
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $agenda->nama_kegiatan }}</div>
                                            <span class="badge bg-light-primary text-primary flex-shrink-0" style="font-size: 0.7rem;">{{ $agenda->jenis }}</span>
                                        </div>
                                        @if($agenda->tanggal_mulai !== $agenda->tanggal_selesai)
                                            <div class="text-primary fw-medium mt-1" style="font-size: 0.75rem;">
                                                <i class="fa-regular fa-clock me-1"></i>
                                                {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->format('d M Y') }}
                                            </div>
                                        @endif
                                        <div class="text-muted mt-1" style="font-size: 0.8rem; line-height: 1.4;">
                                            {{ $agenda->keterangan ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fa-regular fa-calendar-xmark text-muted opacity-50 mb-2 fs-3"></i>
                            <p class="text-muted mb-0" style="font-size: 0.85rem;">Belum ada agenda sekolah terdekat.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection