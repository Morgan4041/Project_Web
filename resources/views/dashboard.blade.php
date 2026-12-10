@extends('layouts.app')

@section('content')
<!-- ==================== HEADER SAMBUTAN (GRADIENT BANNER) ==================== -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow border-0" style="background: linear-gradient(135deg, #0ea5e9 0%, #4f46e5 100%); border-radius: 16px; overflow: hidden; position: relative;">
            <!-- Ornamen Background Ikon Abstrak -->
            <i class="fa-solid fa-graduation-cap position-absolute text-white" style="font-size: 180px; opacity: 0.1; right: -20px; top: -30px; transform: rotate(-15deg);"></i>
            <div class="position-absolute" style="width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; bottom: -100px; left: 10%;"></div>
            
            <div class="card-body p-4 p-md-5 position-relative z-1">
                <h2 class="fw-bolder text-white mb-2" style="letter-spacing: -0.5px;">Selamat Datang, {{ Auth::user()->nama }}! 👋</h2>
                <p class="mb-0 text-white fs-6 opacity-75">
                    Anda masuk ke dalam sistem sebagai 
                    <span class="badge bg-white text-primary fw-bold ms-1 shadow-sm px-3 py-2" style="border-radius: 8px;">{{ Auth::user()->role }}</span>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- ==================== RINGKASAN KEHADIRAN GURU HARI INI (KHUSUS TU) ==================== -->
@if(Auth::user()->role == 'TU')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold small mb-1">Total Guru</div>
                    <h3 class="fw-bolder text-dark mb-0">{{ $total_guru ?? 0 }}</h3>
                    <small class="text-muted" style="font-size: 12px;">Terdaftar aktif</small>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                    <i class="fa-solid fa-chalkboard-user fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold small mb-1">Hadir / Mengajar</div>
                    <h3 class="fw-bolder text-success mb-0">{{ $guru_hadir ?? 0 }}</h3>
                    <small class="text-muted" style="font-size: 12px;">Pertemuan hari ini</small>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.15); color: #059669;">
                    <i class="fa-solid fa-user-check fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold small mb-1">Izin / Sakit / Dinas</div>
                    <h3 class="fw-bolder text-warning mb-0">{{ $guru_izin_sakit ?? 0 }}</h3>
                    <small class="text-muted" style="font-size: 12px;">Pertemuan hari ini</small>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background: rgba(245, 158, 11, 0.15); color: #d97706;">
                    <i class="fa-solid fa-file-medical fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 16px;">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted fw-semibold small mb-1">Tidak Hadir / Kosong</div>
                    <h3 class="fw-bolder text-danger mb-0">{{ $guru_tidak_hadir ?? 0 }}</h3>
                    <small class="text-muted" style="font-size: 12px;">
                        Perlu tindak lanjut: <strong class="text-danger">{{ $tindak_lanjut_pending ?? 0 }}</strong>
                    </small>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px; background: rgba(239, 68, 68, 0.15); color: #dc2626;">
                    <i class="fa-solid fa-user-xmark fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    <!-- ==================== KIRI: PAPAN PENGUMUMAN ==================== -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0" style="border-radius: 16px;">
            <!-- Header dengan Gradasi Teks -->
            <div class="card-header bg-white border-bottom pt-4 pb-3" style="border-radius: 16px 16px 0 0;">
                <h5 class="fw-bolder mb-0" style="background: linear-gradient(90deg, #2563eb, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    <i class="fa-solid fa-bullhorn me-2" style="color: #2563eb;"></i> Papan Pengumuman
                </h5>
            </div>
            
            <div class="card-body p-4" style="background: #f8fafc; border-radius: 0 0 16px 16px;">
                @forelse($pengumuman as $info)
                    <div class="card border-0 shadow-sm mb-4 position-relative overflow-hidden" style="border-radius: 12px;">
                        <!-- Garis Aksen Kiri -->
                        <div class="position-absolute h-100" style="width: 5px; background: linear-gradient(to bottom, #3b82f6, #8b5cf6); left: 0; top: 0;"></div>
                        
                        <div class="card-body ps-4 ms-2 py-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <h6 class="fw-bold text-dark mb-0 fs-5">{{ $info->judul }}</h6>
                                <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #2563eb;">
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($info->tanggal_mulai)->format('d M Y') }}
                                    @if($info->tanggal_mulai !== $info->tanggal_selesai)
                                        - {{ \Carbon\Carbon::parse($info->tanggal_selesai)->format('d M Y') }}
                                    @endif
                                </span>
                            </div>
                            <hr class="opacity-10 mt-2 mb-3">
                            <p class="mb-0 text-secondary" style="line-height: 1.6; font-size: 14.5px;">{{ $info->isi }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        <div class="d-inline-flex justify-content-center align-items-center rounded-circle mb-3 shadow-sm" style="width: 80px; height: 80px; background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);">
                            <i class="fa-solid fa-envelope-open-text fs-2 text-primary"></i>
                        </div>
                        <h6 class="fw-bold text-dark fs-5 mb-1">Belum ada pengumuman</h6>
                        <p class="mb-0 text-muted">Informasi terbaru dari sekolah akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- ==================== KANAN: INFORMASI SESI & AGENDA TERDEKAT ==================== -->
    <div class="col-md-4">
        
        <!-- Kotak 1: Informasi Sesi -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px; background: linear-gradient(180deg, #ffffff 0%, #f1f5f9 100%);">
            <div class="card-header bg-transparent border-bottom pt-4 pb-3">
                <h5 class="fw-bolder mb-0 text-dark">
                    <i class="fa-solid fa-fingerprint text-success me-2"></i> Informasi Sesi
                </h5>
            </div>
            <div class="card-body p-4">
                <ul class="list-group list-group-flush bg-transparent">
                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-bottom border-light">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; background: rgba(16, 185, 129, 0.15); color: #059669;">
                                <i class="fa-solid fa-power-off"></i>
                            </div>
                            <span class="fw-semibold text-secondary">Status Akun</span>
                        </div>
                        <span class="badge bg-success rounded-pill px-3 shadow-sm">{{ Auth::user()->status ?? 'Aktif' }}</span>
                    </li>
                    
                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-bottom border-light">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; background: rgba(245, 158, 11, 0.15); color: #d97706;">
                                <i class="fa-regular fa-calendar-check"></i>
                            </div>
                            <span class="fw-semibold text-secondary">Hari Ini</span>
                        </div>
                        <span class="fw-bold text-dark">{{ date('d M Y') }}</span>
                    </li>
                    
                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 py-3 border-0">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; background: rgba(99, 102, 241, 0.15); color: #4f46e5;">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <span class="fw-semibold text-secondary">Hak Akses</span>
                        </div>
                        <span class="badge bg-primary bg-gradient rounded-pill px-3 shadow-sm">{{ Auth::user()->role }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Kotak 2: Agenda Terdekat (Kalender Khusus) -->
        <div class="card shadow-sm border-0" style="border-radius: 16px;">
            <div class="card-header bg-white border-bottom pt-4 pb-3" style="border-radius: 16px 16px 0 0;">
                <h5 class="fw-bolder mb-0 text-dark">
                    <i class="fa-regular fa-calendar-check text-primary me-2"></i> Agenda Sekolah
                </h5>
            </div>
            <div class="card-body p-4">
                @if(isset($agenda_terdekat) && count($agenda_terdekat) > 0)
                    <div class="d-flex flex-column gap-3">
                        @foreach($agenda_terdekat as $agenda)
                            <div class="d-flex align-items-start p-3 rounded-3 shadow-sm" style="background-color: #f8fafc; border-left: 4px solid #2563eb;">
                                <!-- Ikon Kotak Tanggal Mulai -->
                                <div class="bg-white rounded shadow-sm text-center me-3 flex-shrink-0" style="min-width: 52px; border: 1px solid #e2e8f0;">
                                    <div class="text-white fw-bold" style="background: linear-gradient(135deg, #0ea5e9, #2563eb); font-size: 10px; padding: 2px 0; border-radius: 4px 4px 0 0;">
                                        {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('M') }}
                                    </div>
                                    <div class="fw-bold text-dark" style="font-size: 16px; padding: 4px 0;">
                                        {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d') }}
                                    </div>
                                </div>
                                
                                <!-- Detail Teks Agenda -->
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-start gap-1">
                                        <div class="fw-bold text-dark" style="font-size: 14px;">{{ $agenda->nama_kegiatan }}</div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size: 10.5px;">{{ $agenda->jenis }}</span>
                                    </div>
                                    @if($agenda->tanggal_mulai !== $agenda->tanggal_selesai)
                                        <div class="text-primary fw-medium mt-1" style="font-size: 11.5px;">
                                            <i class="fa-regular fa-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->format('d M Y') }}
                                        </div>
                                    @endif
                                    <div class="text-muted mt-1" style="font-size: 12.5px; line-height: 1.4;">
                                        {{ $agenda->keterangan ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fa-regular fa-calendar-xmark text-secondary opacity-50 mb-2 fs-3"></i>
                        <p class="text-muted mb-0 fw-medium" style="font-size: 13.5px;">Belum ada agenda sekolah.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection