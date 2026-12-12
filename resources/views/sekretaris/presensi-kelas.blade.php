@extends('layouts.app')

@section('content')
<div class="page-heading">
    <!-- Notifikasi Berhasil -->
    @if(session('success'))
        <div class="alert alert-light-success color-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Notifikasi Error / Terkunci -->
    @if(session('error'))
        <div class="alert alert-light-danger color-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-lock me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-light-danger color-danger alert-dismissible fade show mb-4" role="alert">
            <div class="fw-bold mb-1">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> Terjadi kesalahan:
            </div>
            <ul class="mb-0 ps-3" style="font-size: 0.88rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- ==================== HEADER HALAMAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Presensi Kelas &bull; Sekretaris
                </div>
                <h4 class="fw-bold text-dark mb-1">
                    Presensi Kehadiran Guru {{ $kelas ? '— Kelas ' . $kelas->nama_kelas : '' }}
                </h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Hari <strong>{{ $hari_indo }}</strong>, {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}
                    @if($kelas?->waliKelas?->user)
                        &bull; Wali Kelas: <strong>{{ $kelas->waliKelas->user->nama }}</strong>
                    @endif
                </p>
            </div>

            <!-- Pemilih Tanggal -->
            <form action="/sekretaris/presensi-kelas" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <input type="date" name="tanggal" class="form-control" style="width: auto;" value="{{ $tanggal }}" max="{{ date('Y-m-d') }}">
                <button type="submit" class="btn btn-primary fw-semibold flex-shrink-0">
                    <i class="fa-solid fa-calendar-check me-1"></i> Lihat
                </button>
                @if($tanggal !== date('Y-m-d'))
                    <a href="/sekretaris/presensi-kelas" class="btn btn-light border fw-semibold flex-shrink-0">
                        Hari Ini
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- ==================== BANNER INFO GURU PENGGANTI (INVAL) DARI TU ==================== -->
    @if(isset($inval_map) && $inval_map->isNotEmpty())
        <div class="alert alert-light-info border border-info border-opacity-25 mb-4 p-3 px-4" role="alert">
            <div class="d-flex align-items-start gap-3">
                <div class="bg-info text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 mt-1" style="width: 38px; height: 38px;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div class="w-100">
                    <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">
                        Informasi Penugasan Guru Pengganti (Inval) dari Tata Usaha
                    </div>
                    <ul class="mb-0 ps-3 text-secondary" style="font-size: 0.86rem;">
                        @foreach($inval_map as $tlInval)
                            @php
                                $jdwInval = $tlInval->presensiGuru?->pertemuan?->jadwal;
                            @endphp
                            <li class="mb-1">
                                <strong>{{ $jdwInval->mata_pelajaran ?? 'Mata Pelajaran' }}</strong>
                                ({{ $jdwInval ? substr($jdwInval->jam_mulai, 0, 5) . ' - ' . substr($jdwInval->jam_selesai, 0, 5) : '-' }}):
                                Digantikan oleh <strong class="text-primary">{{ $tlInval->guruPengganti->user->nama ?? '-' }}</strong>
                                @if(!empty($tlInval->catatan))
                                    &mdash; <span class="fst-italic text-muted">Catatan TU: "{{ $tlInval->catatan }}"</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- ==================== BANNER PERINGATAN KUNCI / KALENDER KHUSUS ==================== -->
    @if($status_kunci['terkunci'])
        <div class="alert alert-light-danger color-danger d-flex align-items-start mb-4" role="alert">
            <i class="fa-solid fa-lock fs-4 me-3 mt-1"></i>
            <div>
                <div class="fw-bold">Akses Input Presensi Ditutup / Terkunci</div>
                <div style="font-size: 0.86rem;">{{ $status_kunci['alasan'] }}</div>
            </div>
        </div>
    @elseif(!empty($status_kunci['kunci']))
        @php
            $jamBatas = $status_kunci['kunci']->batas_waktu_input
                ?? $status_kunci['kunci']->jam_tutup
                ?? $status_kunci['kunci']->jam_batas
                ?? $status_kunci['kunci']->batas_waktu
                ?? null;
        @endphp
        @if($jamBatas)
            <div class="alert alert-light-warning color-warning d-flex align-items-center mb-4" role="alert">
                <i class="fa-solid fa-hourglass-half fs-5 me-3"></i>
                <div style="font-size: 0.86rem;">
                    <strong>Perhatian Batas Waktu:</strong> Input presensi hari ini akan otomatis ditutup pada pukul <strong>{{ substr($jamBatas, 0, 5) }} WIB</strong>.
                </div>
            </div>
        @endif
    @endif

    <!-- ==================== DAFTAR JADWAL & FORM INPUT PRESENSI ==================== -->
    @if($kelas)
        @php
            $totalMapel = count($jadwal_hari);
            $sudahTercatat = $presensi_map->count();
        @endphp

        <!-- Form Tersembunyi untuk Simpan Massal (Desktop & Mobile) -->
        <form id="formSimpanSemuaPresensi" action="/sekretaris/presensi-kelas" method="POST" class="d-none">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
            <div id="containerInputMassal"></div>
        </form>

        <div class="card mb-0">
            <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-clipboard-list text-primary me-2"></i> Jadwal Pelajaran Hari {{ $hari_indo }}
                    </h5>
                    <span class="badge bg-light-success text-success px-3 py-2">
                        Tercatat: {{ $sudahTercatat }} / {{ $totalMapel }} Mapel
                    </span>
                </div>

                @if(!$status_kunci['terkunci'] && $totalMapel > 0)
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm btn-outline-success fw-semibold px-3 btn-tandai-semua-hadir">
                            <i class="fa-solid fa-check-double me-1"></i> Tandai Semua Hadir
                        </button>
                        <button type="button" class="btn btn-sm btn-primary fw-semibold px-3 btn-trigger-simpan-semua">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Semua Presensi
                        </button>
                    </div>
                @endif
            </div>

            <!-- TAMPILAN DESKTOP -->
            <div class="card-body p-0 d-none d-lg-block" id="wrapperPresensiDesktop">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <tr>
                                <th class="py-3 px-4" width="5%">No</th>
                                <th class="py-3" width="13%">Jam Pelajaran</th>
                                <th class="py-3" width="17%">Mata Pelajaran</th>
                                <th class="py-3" width="22%">Guru Pengajar &amp; Info Inval</th>
                                <th class="py-3" width="18%">Status Kehadiran</th>
                                <th class="py-3" width="15%">Keterangan</th>
                                <th class="py-3 text-center px-4" width="10%">Simpan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwal_hari as $index => $jdw)
                                @php
                                    $rekaman = $presensi_map->get($jdw->id_jadwal);
                                    $inval = isset($inval_map) ? $inval_map->get($jdw->id_jadwal) : null;
                                    $formId = 'formDesktopPresensi' . $jdw->id_jadwal;
                                @endphp
                                <tr class="baris-presensi-item" data-jadwal-id="{{ $jdw->id_jadwal }}">
                                    <td class="px-4 text-muted fw-semibold">
                                        <form id="{{ $formId }}" action="/sekretaris/presensi-kelas" method="POST">
                                            @csrf
                                            <input type="hidden" name="id_jadwal" value="{{ $jdw->id_jadwal }}">
                                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                                        </form>
                                        {{ $index + 1 }}
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark">
                                            {{ substr($jdw->jam_mulai, 0, 5) }} - {{ substr($jdw->jam_selesai, 0, 5) }}
                                        </span>
                                        @if($jdw->ruang)
                                            <div class="text-muted" style="font-size: 0.78rem;">Ruang: {{ $jdw->ruang }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light-primary text-primary px-2 py-1" style="font-size: 0.78rem;">
                                            {{ $jdw->mata_pelajaran }}
                                        </span>
                                        <div class="text-muted mt-1 fw-medium" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-layer-group me-1"></i> Pertemuan ke-{{ $pertemuan_ke_map[$jdw->id_jadwal] ?? 1 }}
                                        </div>
                                        <button type="button"
                                                class="btn btn-link btn-sm p-0 mt-1 text-decoration-none fw-semibold"
                                                style="font-size: 0.74rem;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalRiwayatPertemuan{{ $jdw->id_jadwal }}">
                                            <i class="fa-solid fa-clock-rotate-left me-1"></i> Cek Riwayat ({{ $jdw->pertemuan->count() }})
                                        </button>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $jdw->guru->user->nama ?? 'Guru #' . $jdw->id_guru }}</div>

                                        @if($inval?->guruPengganti?->user)
                                            <div class="mt-1 p-2 rounded-2 bg-light-info border border-info border-opacity-25" style="font-size: 0.76rem;">
                                                <div class="fw-bold text-info">
                                                    <i class="fa-solid fa-user-plus me-1"></i> Inval: {{ $inval->guruPengganti->user->nama }}
                                                </div>
                                                @if(!empty($inval->catatan))
                                                    <div class="text-dark mt-1">Catatan TU: {{ $inval->catatan }}</div>
                                                @endif
                                            </div>
                                        @endif

                                        @if($rekaman)
                                            <span class="badge bg-light-success text-success mt-1 d-inline-block" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-check-circle me-1"></i> Tercatat: {{ $rekaman->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <select form="{{ $formId }}" name="status" class="form-select form-select-sm select-status-presensi" {{ $status_kunci['terkunci'] ? 'disabled' : '' }} required>
                                            <option value="">-- Pilih Status --</option>
                                            @foreach(['Mengajar', 'Hadir', 'Memberi Tugas', 'Meninggalkan Kelas', 'Izin', 'Sakit', 'Dinas Luar', 'Diganti Guru Lain', 'Tanpa Keterangan'] as $st)
                                                <option value="{{ $st }}" {{ ($rekaman->status ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input form="{{ $formId }}" type="text" name="keterangan" class="form-control form-control-sm input-keterangan-presensi" value="{{ $rekaman->keterangan ?? '' }}" placeholder="Catatan (opsional)..." {{ $status_kunci['terkunci'] ? 'disabled' : '' }}>
                                    </td>
                                    <td class="text-center px-4">
                                        @if($status_kunci['terkunci'])
                                            <button type="button" class="btn btn-sm btn-secondary w-100" disabled>
                                                <i class="fa-solid fa-lock me-1"></i> Terkunci
                                            </button>
                                        @else
                                            <button form="{{ $formId }}" type="submit" class="btn btn-sm btn-outline-primary fw-semibold w-100" title="Simpan baris ini saja">
                                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                        <p class="mb-0 fw-medium">Tidak ada jadwal aktif untuk kelas {{ $kelas->nama_kelas }} pada hari {{ $hari_indo }}.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAMPILAN MOBILE / HP -->
            <div class="card-body p-3 d-lg-none" id="wrapperPresensiMobile">
                @forelse($jadwal_hari as $index => $jdw)
                    @php
                        $rekaman = $presensi_map->get($jdw->id_jadwal);
                        $inval = isset($inval_map) ? $inval_map->get($jdw->id_jadwal) : null;
                    @endphp
                    <div class="card border shadow-none mb-3 baris-presensi-item {{ $rekaman ? 'border-success border-opacity-50' : '' }}" data-jadwal-id="{{ $jdw->id_jadwal }}">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                        <span class="badge bg-light-primary text-primary">{{ $jdw->mata_pelajaran }}</span>
                                        <span class="badge bg-light text-secondary border" style="font-size: 0.72rem;">
                                            Pertemuan ke-{{ $pertemuan_ke_map[$jdw->id_jadwal] ?? 1 }}
                                        </span>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $jdw->guru->user->nama ?? 'Guru #' . $jdw->id_guru }}</h6>
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm py-0 px-2"
                                            style="font-size: 0.74rem;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalRiwayatPertemuan{{ $jdw->id_jadwal }}">
                                        <i class="fa-solid fa-clock-rotate-left me-1"></i> Cek Riwayat Pertemuan ({{ $jdw->pertemuan->count() }})
                                    </button>
                                </div>
                                <span class="badge bg-light text-dark border text-nowrap">
                                    <i class="fa-regular fa-clock me-1"></i>{{ substr($jdw->jam_mulai, 0, 5) }} - {{ substr($jdw->jam_selesai, 0, 5) }}
                                </span>
                            </div>

                            @if($inval?->guruPengganti?->user)
                                <div class="p-2 rounded-2 bg-light-info border border-info border-opacity-25 mb-2" style="font-size: 0.78rem;">
                                    <div class="fw-bold text-info">
                                        <i class="fa-solid fa-user-plus me-1"></i> Guru Pengganti (Inval): {{ $inval->guruPengganti->user->nama }}
                                    </div>
                                    @if(!empty($inval->catatan))
                                        <div class="text-dark mt-1">Catatan TU: {{ $inval->catatan }}</div>
                                    @endif
                                </div>
                            @endif

                            @if($rekaman)
                                <div class="mb-3">
                                    <span class="badge bg-light-success text-success" style="font-size: 0.74rem;">
                                        <i class="fa-solid fa-check-circle me-1"></i> Sudah Tercatat: {{ $rekaman->status }}
                                    </span>
                                </div>
                            @endif

                            <form action="/sekretaris/presensi-kelas" method="POST">
                                @csrf
                                <input type="hidden" name="id_jadwal" value="{{ $jdw->id_jadwal }}">
                                <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                                <div class="mb-2">
                                    <label class="form-label fw-semibold small text-muted mb-1">Status Kehadiran</label>
                                    <select name="status" class="form-select select-status-presensi" {{ $status_kunci['terkunci'] ? 'disabled' : '' }} required>
                                        <option value="">-- Pilih Status Kehadiran --</option>
                                        @foreach(['Mengajar', 'Hadir', 'Memberi Tugas', 'Meninggalkan Kelas', 'Izin', 'Sakit', 'Dinas Luar', 'Diganti Guru Lain', 'Tanpa Keterangan'] as $st)
                                            <option value="{{ $st }}" {{ ($rekaman->status ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted mb-1">Keterangan (Opsional)</label>
                                    <input type="text" name="keterangan" class="form-control input-keterangan-presensi" value="{{ $rekaman->keterangan ?? '' }}" placeholder="Tulis catatan kelas jika ada..." {{ $status_kunci['terkunci'] ? 'disabled' : '' }}>
                                </div>

                                @if($status_kunci['terkunci'])
                                    <button type="button" class="btn btn-secondary w-100 fw-semibold" disabled>
                                        <i class="fa-solid fa-lock me-1"></i> Input Terkunci
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-outline-primary w-100 fw-semibold">
                                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Baris Ini
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-2 opacity-50 d-block"></i>
                        <p class="mb-0 fw-medium">Tidak ada jadwal aktif untuk kelas {{ $kelas->nama_kelas }} pada hari {{ $hari_indo }}.</p>
                    </div>
                @endforelse
            </div>

            <!-- FOOTER AKSI MASSAL BAWAH TABEL -->
            @if(!$status_kunci['terkunci'] && $totalMapel > 0)
                <div class="card-footer bg-light py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        <i class="fa-solid fa-circle-info text-primary me-1"></i>
                        Gunakan <strong>Simpan Semua Presensi</strong> untuk menyimpan seluruh jadwal yang sudah dipilih statusnya sekaligus.
                    </small>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-outline-success fw-semibold px-3 btn-tandai-semua-hadir">
                            <i class="fa-solid fa-check-double me-1"></i> Tandai Semua Hadir
                        </button>
                        <button type="button" class="btn btn-primary fw-bold px-4 btn-trigger-simpan-semua">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Semua Presensi
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <!-- ==================== MODAL RIWAYAT PERTEMUAN PER MAPEL ==================== -->
        @foreach($jadwal_hari as $jdw)
            <div class="modal fade" id="modalRiwayatPertemuan{{ $jdw->id_jadwal }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-light px-4">
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">
                                    <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>
                                    Riwayat Pertemuan &mdash; {{ $jdw->mata_pelajaran }}
                                </h5>
                                <small class="text-muted">
                                    Guru: <strong>{{ $jdw->guru->user->nama ?? '-' }}</strong> &bull;
                                    Jadwal: {{ $jdw->hari }}, {{ substr($jdw->jam_mulai, 0, 5) }} - {{ substr($jdw->jam_selesai, 0, 5) }} WIB
                                </small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="font-size: 0.86rem;">
                                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem;">
                                        <tr>
                                            <th class="py-2 px-4">Pertemuan</th>
                                            <th class="py-2">Tanggal</th>
                                            <th class="py-2">Status Kehadiran Guru</th>
                                            <th class="py-2 px-4">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($jdw->pertemuan as $idxP => $ptm)
                                            @php
                                                $presensiPtm = $ptm->presensiGuru->first();
                                            @endphp
                                            <tr>
                                                <td class="px-4 fw-bold text-primary">
                                                    Pertemuan ke-{{ $idxP + 1 }}
                                                </td>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($ptm->tanggal)->translatedFormat('l, d M Y') }}
                                                </td>
                                                <td>
                                                    @if($presensiPtm)
                                                        @php
                                                            $badgeClass = in_array($presensiPtm->status, ['Hadir', 'Mengajar'])
                                                                ? 'bg-light-success text-success'
                                                                : (in_array($presensiPtm->status, ['Izin', 'Sakit', 'Dinas Luar', 'Diganti Guru Lain', 'Memberi Tugas'])
                                                                    ? 'bg-light-warning text-warning'
                                                                    : 'bg-light-danger text-danger');
                                                        @endphp
                                                        <span class="badge {{ $badgeClass }} px-2 py-1">
                                                            {{ $presensiPtm->status }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-light-danger text-danger px-2 py-1">
                                                            <i class="fa-solid fa-circle-exclamation me-1"></i> Belum Diabsen
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-4 text-muted">
                                                    {{ $presensiPtm->keterangan ?? '-' }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    Belum ada riwayat pertemuan yang tercatat untuk mata pelajaran ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer bg-light px-4 d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                Jika terdapat tanggal pertemuan lampau yang terlewat/belum diabsen, laporkan tanggalnya ke <strong>Tata Usaha (TU)</strong> untuk input susulan.
                            </small>
                            <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function getActiveWrapper() {
        const desktopWrap = document.getElementById('wrapperPresensiDesktop');
        if (desktopWrap && desktopWrap.offsetParent !== null) {
            return desktopWrap;
        }
        return document.getElementById('wrapperPresensiMobile');
    }

    // 1. Tombol "Tandai Semua Hadir"
    document.querySelectorAll('.btn-tandai-semua-hadir').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const selects = document.querySelectorAll('.select-status-presensi:not(:disabled)');
            let adaYangKosong = false;

            selects.forEach(function (sel) {
                if (sel.value === '') {
                    adaYangKosong = true;
                }
            });

            // Jika masih ada yang kosong, isi yang kosong saja agar tidak menimpa status khusus (misal Izin/Sakit).
            // Jika semua sudah terisi, ubah seluruhnya ke "Hadir".
            selects.forEach(function (sel) {
                if (!adaYangKosong || sel.value === '') {
                    sel.value = 'Hadir';
                }
            });
        });
    });

    // 2. Tombol "Simpan Semua Presensi"
    document.querySelectorAll('.btn-trigger-simpan-semua').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const activeWrap = getActiveWrapper();
            const formMassal = document.getElementById('formSimpanSemuaPresensi');
            const container = document.getElementById('containerInputMassal');

            if (!activeWrap || !formMassal || !container) return;

            container.innerHTML = '';
            let jumlahDipilih = 0;

            activeWrap.querySelectorAll('.baris-presensi-item').forEach(function (row) {
                const jadwalId = row.getAttribute('data-jadwal-id');
                const selectStatus = row.querySelector('.select-status-presensi');
                const inputKet = row.querySelector('.input-keterangan-presensi');

                if (jadwalId && selectStatus && selectStatus.value.trim() !== '') {
                    const inpStatus = document.createElement('input');
                    inpStatus.type = 'hidden';
                    inpStatus.name = 'presensi[' + jadwalId + '][status]';
                    inpStatus.value = selectStatus.value;
                    container.appendChild(inpStatus);

                    const inpKet = document.createElement('input');
                    inpKet.type = 'hidden';
                    inpKet.name = 'presensi[' + jadwalId + '][keterangan]';
                    inpKet.value = inputKet ? inputKet.value : '';
                    container.appendChild(inpKet);

                    jumlahDipilih++;
                }
            });

            if (jumlahDipilih === 0) {
                alert('Pilih minimal satu status kehadiran guru terlebih dahulu sebelum menekan Simpan Semua Presensi.');
                return;
            }

            formMassal.submit();
        });
    });
});
</script>
@endpush