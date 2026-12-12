@extends('layouts.app')

@section('content')
<div class="page-heading">
    <!-- ==================== HEADER HALAMAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Pemantauan Eksekutif &bull; Kepala Sekolah
                </div>
                <h4 class="fw-bold text-dark mb-1">Dashboard Pemantauan Kepala Sekolah</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Ringkasan eksekutif dan rekapitulasi kedisiplinan kehadiran guru
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                @if(($sanggahan_pending ?? 0) > 0)
                    <a href="/kepsek/sanggahan" class="btn btn-warning fw-semibold">
                        <i class="fa-solid fa-scale-balanced me-1"></i> {{ $sanggahan_pending }} Sanggahan Menunggu
                    </a>
                @endif
                <a href="/kepsek/rekap-bulanan" class="btn btn-outline-primary fw-semibold">
                    <i class="fa-solid fa-table-cells me-1"></i> Rekap Matriks Bulanan
                </a>
                <span class="badge bg-light-primary text-primary px-3 py-2" style="font-size: 0.82rem;">
                    <i class="fa-regular fa-calendar-check me-1"></i> {{ \Carbon\Carbon::parse($hari_ini)->format('d M Y') }}
                </span>
            </div>
        </div>
    </div>

    <!-- ==================== FILTER RENTANG TANGGAL ==================== -->
    <div class="card mb-4">
        <div class="card-body p-3">
            <form action="/kepsek/dashboard" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.8rem;">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggal_mulai }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-muted mb-1" style="font-size: 0.8rem;">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tanggal_selesai }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold flex-grow-1">
                        <i class="fa-solid fa-filter me-1"></i> Tampilkan Periode
                    </button>
                    <a href="/kepsek/dashboard" class="btn btn-light border" title="Reset ke Bulan Ini">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== KARTU STATISTIK UTAMA ==================== -->
    <div class="row g-3 mb-4">
        <!-- Total Guru -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 mb-0">
                <div class="card-body px-4 py-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon blue flex-shrink-0">
                            <i class="fa-solid fa-users fs-5"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Total Guru</h6>
                            <h4 class="font-extrabold mb-0">{{ $jumlah_guru }}</h4>
                            <small class="text-muted" style="font-size: 0.74rem;">Terdaftar di sistem</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sesi Hadir / Mengajar -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 mb-0">
                <div class="card-body px-4 py-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon green flex-shrink-0">
                            <i class="fa-solid fa-user-check fs-5"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Hadir / Mengajar</h6>
                            <h4 class="font-extrabold text-success mb-0">{{ $jumlah_guru_hadir }}</h4>
                            <small class="text-muted" style="font-size: 0.74rem;">Total sesi terlaksana</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sesi Tidak Hadir / Tugas -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 mb-0">
                <div class="card-body px-4 py-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon red flex-shrink-0">
                            <i class="fa-solid fa-user-xmark fs-5"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Tidak Hadir / Tugas</h6>
                            <h4 class="font-extrabold text-danger mb-0">{{ $jumlah_guru_tidak_hadir }}</h4>
                            <small class="text-muted" style="font-size: 0.74rem;">Pada periode dipilih</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sanggahan Pending -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 mb-0">
                <div class="card-body px-4 py-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stats-icon purple flex-shrink-0">
                            <i class="fa-solid fa-scale-balanced fs-5"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold mb-1" style="font-size: 0.82rem;">Sanggahan</h6>
                            <h4 class="font-extrabold text-warning mb-0">{{ $sanggahan_pending ?? 0 }}</h4>
                            <small class="text-muted" style="font-size: 0.74rem;">Menunggu keputusan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== PANEL TAB PEMANTAUAN (TIDAK MENUMPUK) ==================== -->
<!-- ==================== PANEL TAB PEMANTAUAN (TIDAK MENUMPUK) ==================== -->
    <div class="card mb-0">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <ul class="nav nav-pills flex-wrap gap-2" id="tabPemantauanKepsek" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold px-3 py-2 d-flex align-items-center gap-2" id="tab-guru-btn" data-bs-toggle="tab" data-bs-target="#pane-guru" type="button" role="tab" aria-controls="pane-guru" aria-selected="true">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        <span>Rekap Per Guru</span>
                        <span class="badge bg-light text-dark border">{{ count($rekap_guru) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-3 py-2 d-flex align-items-center gap-2" id="tab-kelas-btn" data-bs-toggle="tab" data-bs-target="#pane-kelas" type="button" role="tab" aria-controls="pane-kelas" aria-selected="false">
                        <i class="fa-solid fa-school"></i>
                        <span>Rekap Per Kelas</span>
                        <span class="badge bg-light text-dark border">{{ count($rekap_kelas) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-3 py-2 d-flex align-items-center gap-2" id="tab-harian-btn" data-bs-toggle="tab" data-bs-target="#pane-harian" type="button" role="tab" aria-controls="pane-harian" aria-selected="false">
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>Rekap Harian</span>
                        <span class="badge bg-light text-dark border">{{ count($rekap_tanggal) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-3 py-2 d-flex align-items-center gap-2" id="tab-riwayat-btn" data-bs-toggle="tab" data-bs-target="#pane-riwayat" type="button" role="tab" aria-controls="pane-riwayat" aria-selected="false">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Riwayat Pertemuan Mapel</span>
                        <span class="badge bg-light text-dark border">{{ count($data_jadwal ?? []) }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="tab-content" id="tabPemantauanKepsekContent">

                <!-- ==================== TAB 1: REKAP KEHADIRAN PER GURU ==================== -->
                <div class="tab-pane fade show active" id="pane-guru" role="tabpanel" aria-labelledby="tab-guru-btn">
                    <div class="p-3 px-4 border-bottom bg-light bg-opacity-50 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Rekapitulasi Kehadiran Per Guru</h6>
                            <small class="text-muted">Perbandingan total sesi mengajar dan ketidakhadiran setiap guru pada periode terpilih</small>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width: 220px;">
                                <span class="input-group-text bg-white border-end-0 text-muted">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                <input type="text" id="cariGuruKepsek" class="form-control border-start-0" placeholder="Cari nama / NIP guru...">
                            </div>
                            <select id="sortRekapGuru" class="form-select form-select-sm fw-medium" style="width: auto;">
                                <option value="desc" selected>Urutkan: Persentase Tertinggi</option>
                                <option value="asc">Urutkan: Persentase Terendah</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 460px;">
                        <table class="table table-hover align-middle mb-0" id="tabelRekapGuru" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted sticky-top" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="6%">No</th>
                                    <th class="py-3">Nama Guru</th>
                                    <th class="py-3 text-center" width="14%">Hadir</th>
                                    <th class="py-3 text-center" width="14%">Tidak Hadir</th>
                                    <th class="py-3 text-center" width="22%">Tingkat Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rekap_guru as $index => $g)
                                    @php
                                        $totalSesi = $g->total_hadir + $g->total_tidak_hadir;
                                        $persen = $totalSesi > 0 ? round(($g->total_hadir / $totalSesi) * 100) : -1;
                                    @endphp
                                    <tr class="baris-rekap-guru"
                                        data-persen="{{ $persen }}"
                                        data-hadir="{{ $g->total_hadir }}"
                                        data-tidakhadir="{{ $g->total_tidak_hadir }}"
                                        data-sesi="{{ $totalSesi }}">
                                        <td class="px-4 text-muted fw-semibold nomor-urut-guru">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $g->user->nama ?? 'Guru #' . $g->id_guru }}</div>
                                            @if($g->nip)
                                                <small class="text-muted">NIP: {{ $g->nip }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light-success text-success px-3 py-1">{{ $g->total_hadir }} Sesi</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light-danger text-danger px-3 py-1">{{ $g->total_tidak_hadir }} Sesi</span>
                                        </td>
                                        <td class="text-center px-4">
                                            @if($totalSesi > 0)
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <div class="progress flex-grow-1" style="height: 6px; max-width: 110px;">
                                                        <div class="progress-bar {{ $persen >= 80 ? 'bg-success' : ($persen >= 60 ? 'bg-warning' : 'bg-danger') }}" role="progressbar" style="width: {{ $persen }}%;"></div>
                                                    </div>
                                                    <span class="fw-bold {{ $persen >= 80 ? 'text-success' : ($persen >= 60 ? 'text-warning' : 'text-danger') }}" style="min-width: 42px;">
                                                        {{ $persen }}%
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-muted small">Belum ada sesi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-users-slash fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                            <p class="mb-0 fw-medium">Belum ada data guru yang terdaftar.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ==================== TAB 2: REKAP PEMBELAJARAN PER KELAS ==================== -->
                <div class="tab-pane fade" id="pane-kelas" role="tabpanel" aria-labelledby="tab-kelas-btn">
                    <div class="p-3 px-4 border-bottom bg-light bg-opacity-50 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Rekap Keterlaksanaan Pembelajaran Per Kelas</h6>
                            <small class="text-muted">Pantau kelas dengan jam kosong atau ketidakhadiran guru tertinggi</small>
                        </div>
                        <select id="sortRekapKelas" class="form-select form-select-sm fw-medium" style="width: auto;">
                            <option value="default" selected>Urutkan: Urutan Kelas</option>
                            <option value="kosong_desc">Urutkan: Kosong/Izin Terbanyak</option>
                            <option value="terlaksana_desc">Urutkan: Terlaksana Terbanyak</option>
                        </select>
                    </div>

                    <div class="table-responsive" style="max-height: 460px;">
                        <table class="table table-hover align-middle mb-0" id="tabelRekapKelas" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted sticky-top" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="6%">No</th>
                                    <th class="py-3">Kelas</th>
                                    <th class="py-3">Wali Kelas</th>
                                    <th class="py-3 text-center" width="16%">Terlaksana</th>
                                    <th class="py-3 text-center" width="16%">Kosong / Izin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rekap_kelas as $index => $kls)
                                    <tr class="baris-rekap-kelas"
                                        data-index="{{ $index }}"
                                        data-terlaksana="{{ $kls->total_hadir }}"
                                        data-kosong="{{ $kls->total_tidak_hadir }}">
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td class="fw-bold text-dark">{{ $kls->nama_kelas }}</td>
                                        <td class="text-muted">{{ $kls->waliKelas->user->nama ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-light-success text-success px-3 py-1">{{ $kls->total_hadir }} Sesi</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light-danger text-danger px-3 py-1">{{ $kls->total_tidak_hadir }} Sesi</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-school-circle-xmark fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                            <p class="mb-0 fw-medium">Belum ada data kelas yang terdaftar.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ==================== TAB 3: REKAP HARIAN BERDASARKAN TANGGAL ==================== -->
                <div class="tab-pane fade" id="pane-harian" role="tabpanel" aria-labelledby="tab-harian-btn">
                    <div class="p-3 px-4 border-bottom bg-light bg-opacity-50">
                        <h6 class="fw-bold text-dark mb-0">Rekap Harian Berdasarkan Tanggal</h6>
                        <small class="text-muted">Ringkasan jumlah sesi KBM per hari pada rentang tanggal yang dipilih</small>
                    </div>

                    <div class="table-responsive" style="max-height: 460px;">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted sticky-top" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="6%">No</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3 text-center">Total Pertemuan</th>
                                    <th class="py-3 text-center">Hadir / Mengajar</th>
                                    <th class="py-3 text-center">Tidak Hadir / Tugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rekap_tanggal as $index => $rt)
                                    <tr>
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td class="fw-bold text-dark">{{ \Carbon\Carbon::parse($rt->tanggal)->format('d M Y') }}</td>
                                        <td class="text-center fw-semibold">{{ $rt->total_pertemuan }} Sesi</td>
                                        <td class="text-center">
                                            <span class="badge bg-light-success text-success px-3 py-1">{{ $rt->total_hadir }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light-danger text-danger px-3 py-1">{{ $rt->total_tidak_hadir }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-chart-simple fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                            <p class="mb-0 fw-medium">Belum ada rekaman presensi pada rentang tanggal yang dipilih.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ==================== TAB 4: MONITORING & RIWAYAT PERTEMUAN PER MATA PELAJARAN ==================== -->
                <div class="tab-pane fade" id="pane-riwayat" role="tabpanel" aria-labelledby="tab-riwayat-btn">
                    <div class="p-3 px-4 border-bottom bg-light bg-opacity-50 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Monitoring &amp; Riwayat Pertemuan Per Mata Pelajaran</h6>
                            <small class="text-muted">Pantau keterlaksanaan pertemuan ke-1, ke-2, dan seterusnya pada setiap jadwal pelajaran</small>
                        </div>
                        <div style="min-width: 260px;">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                <input type="text" id="cariJadwalKepsek" class="form-control border-start-0" placeholder="Cari guru, mapel, atau kelas...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 460px;">
                        <table class="table table-hover align-middle mb-0" id="tabelJadwalKepsek" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted sticky-top" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="5%">No</th>
                                    <th class="py-3">Guru Pengampu</th>
                                    <th class="py-3">Mata Pelajaran</th>
                                    <th class="py-3">Kelas</th>
                                    <th class="py-3">Hari &amp; Jam</th>
                                    <th class="py-3 text-center">Progres Pertemuan</th>
                                    <th class="py-3 text-center px-4" width="14%">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data_jadwal ?? [] as $index => $jadwal)
                                    @php
                                        $jumlahPertemuan = $jadwal->pertemuan->count();
                                    @endphp
                                    <tr class="baris-jadwal-kepsek">
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $jadwal->guru->user->nama ?? 'Guru Dihapus' }}</div>
                                            @if($jadwal->guru?->nip)
                                                <small class="text-muted">NIP: {{ $jadwal->guru->nip }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light-primary text-primary px-2 py-1" style="font-size: 0.78rem;">
                                                {{ $jadwal->mata_pelajaran }}
                                            </span>
                                            @if(($jadwal->status_jadwal ?? 'Aktif') !== 'Aktif')
                                                <span class="badge bg-light-secondary text-secondary ms-1" style="font-size: 0.7rem;">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light-info text-info px-2 py-1" style="font-size: 0.78rem;">
                                                {{ $jadwal->kelas->nama_kelas ?? 'Kelas #' . $jadwal->id_kelas }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-dark fw-medium">{{ $jadwal->hari }}</div>
                                            <small class="text-muted">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light-primary text-primary px-3 py-1">
                                                <i class="fa-solid fa-list-check me-1"></i> {{ $jumlahPertemuan }} Pertemuan
                                            </span>
                                        </td>
                                        <td class="text-center px-4">
                                            <button type="button" class="btn btn-sm btn-outline-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalRiwayatKepsek{{ $jadwal->id_jadwal }}">
                                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                            <span class="fw-medium">Belum ada data jadwal mata pelajaran yang terdaftar.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL RIWAYAT PERTEMUAN (READ-ONLY KEPSEK) ==================== -->
@foreach($data_jadwal ?? [] as $jadwal)
    @php
        $listPertemuan = $jadwal->pertemuan;
        $totalPertemuan = $listPertemuan->count();
        $jumlahHadir = 0;
        $jumlahIzinTugas = 0;
        $jumlahTanpaKet = 0;

        foreach ($listPertemuan as $pt) {
            $st = $pt->presensiGuru->status ?? $pt->status ?? '';
            if (in_array($st, ['Mengajar', 'Hadir', 'Diganti Guru Lain'])) {
                $jumlahHadir++;
            } elseif (in_array($st, ['Izin', 'Sakit', 'Dinas Luar', 'Memberi Tugas'])) {
                $jumlahIzinTugas++;
            } elseif (in_array($st, ['Tanpa Keterangan', 'Meninggalkan Kelas'])) {
                $jumlahTanpaKet++;
            }
        }
    @endphp

    <div class="modal fade" id="modalRiwayatKepsek{{ $jadwal->id_jadwal }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-1">
                            <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Riwayat Pertemuan Mata Pelajaran
                        </h5>
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                            <span class="fw-semibold text-dark">{{ $jadwal->mata_pelajaran }}</span>
                            <span>&bull;</span>
                            <span>Kelas <strong>{{ $jadwal->kelas->nama_kelas ?? '-' }}</strong></span>
                            <span>&bull;</span>
                            <span>{{ $jadwal->guru->user->nama ?? 'Guru Dihapus' }}</span>
                            <span>&bull;</span>
                            <span>{{ $jadwal->hari }}, {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 text-start bg-light">
                    <!-- Ringkasan Statistik Pertemuan -->
                    <div class="row g-2 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Total Pertemuan</div>
                                <div class="fs-5 fw-bold text-dark">{{ $totalPertemuan }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Hadir / Mengajar</div>
                                <div class="fs-5 fw-bold text-success">{{ $jumlahHadir }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Izin / Tugas / Dinas</div>
                                <div class="fs-5 fw-bold text-warning">{{ $jumlahIzinTugas }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Tanpa Keterangan</div>
                                <div class="fs-5 fw-bold text-danger">{{ $jumlahTanpaKet }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Kronologis Pertemuan ke-1, ke-2, dst. -->
                    <div class="card border shadow-none mb-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                <thead class="table-light text-uppercase text-muted" style="font-size: 0.7rem;">
                                    <tr>
                                        <th class="py-2 px-3" width="18%">Pertemuan</th>
                                        <th class="py-2" width="22%">Tanggal</th>
                                        <th class="py-2" width="25%">Status Kehadiran</th>
                                        <th class="py-2 px-3">Keterangan &amp; Waktu Lapor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($listPertemuan as $pt)
                                        @php
                                            $presensi = $pt->presensiGuru;
                                            $statusHadir = $presensi->status ?? $pt->status ?? 'Belum Diabsen';
                                            $keterangan = $presensi->keterangan ?? $presensi->catatan ?? '-';
                                            $waktuLapor = $presensi->waktu_input ?? $presensi->jam_input ?? $pt->dibuat_pada ?? null;
                                            $guruPengajar = ($pt->id_guru && $pt->id_guru != $jadwal->id_guru)
                                                ? ($pt->guru->user->nama ?? 'Guru Pengganti')
                                                : null;
                                        @endphp
                                        <tr>
                                            <td class="px-3 fw-bold text-primary">
                                                Pertemuan {{ $loop->iteration }}
                                                @if(!empty($pt->jenis) && strtolower($pt->jenis) !== 'reguler')
                                                    <span class="badge bg-light-info text-info d-block mt-1" style="width: fit-content; font-size: 0.68rem;">
                                                        {{ $pt->jenis }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="fw-medium text-dark">
                                                {{ \Carbon\Carbon::parse($pt->tanggal)->format('d M Y') }}
                                            </td>
                                            <td>
                                                @if(in_array($statusHadir, ['Mengajar', 'Hadir']))
                                                    <span class="badge bg-light-success text-success px-2 py-1">
                                                        <i class="fa-solid fa-circle-check me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif($statusHadir === 'Diganti Guru Lain')
                                                    <span class="badge bg-light-primary text-primary px-2 py-1">
                                                        <i class="fa-solid fa-user-group me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif($statusHadir === 'Sakit')
                                                    <span class="badge bg-light-info text-info px-2 py-1">
                                                        <i class="fa-solid fa-notes-medical me-1"></i> Sakit
                                                    </span>
                                                @elseif(in_array($statusHadir, ['Izin', 'Dinas Luar', 'Memberi Tugas']))
                                                    <span class="badge bg-light-warning text-warning px-2 py-1">
                                                        <i class="fa-solid fa-file-lines me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif(in_array($statusHadir, ['Tanpa Keterangan', 'Meninggalkan Kelas']))
                                                    <span class="badge bg-light-danger text-danger px-2 py-1">
                                                        <i class="fa-solid fa-circle-xmark me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light-secondary text-secondary px-2 py-1">
                                                        {{ $statusHadir }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-3 text-muted">
                                                <div>{{ $keterangan ?: '-' }}</div>
                                                @if($guruPengajar)
                                                    <small class="text-primary d-block">Pengganti: {{ $guruPengajar }}</small>
                                                @endif
                                                @if($waktuLapor)
                                                    <small class="text-muted" style="font-size: 0.72rem;">
                                                        <i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($waktuLapor)->format('H:i') }} WIB
                                                    </small>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fa-regular fa-calendar-minus fs-2 text-secondary mb-2 opacity-50 d-block"></i>
                                                <span class="fw-medium">Belum ada riwayat pertemuan yang tercatat untuk mata pelajaran ini.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top bg-white px-4">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Pengurutan Rekap Kehadiran Per Guru (Tertinggi / Terendah)
    const selectSortGuru = document.getElementById('sortRekapGuru');
    const tbodyRekapGuru = document.querySelector('#tabelRekapGuru tbody');

    if (selectSortGuru && tbodyRekapGuru) {
        selectSortGuru.addEventListener('change', function () {
            const mode = this.value;
            const rows = Array.from(tbodyRekapGuru.querySelectorAll('tr.baris-rekap-guru'));

            rows.sort((a, b) => {
                const sesiA = parseInt(a.dataset.sesi, 10);
                const sesiB = parseInt(b.dataset.sesi, 10);

                if (sesiA === 0 && sesiB === 0) return 0;
                if (sesiA === 0) return 1;
                if (sesiB === 0) return -1;

                const persenA = parseInt(a.dataset.persen, 10);
                const persenB = parseInt(b.dataset.persen, 10);
                const hadirA = parseInt(a.dataset.hadir, 10);
                const hadirB = parseInt(b.dataset.hadir, 10);
                const tidakHadirA = parseInt(a.dataset.tidakhadir, 10);
                const tidakHadirB = parseInt(b.dataset.tidakhadir, 10);

                if (mode === 'asc') {
                    if (persenA !== persenB) return persenA - persenB;
                    return tidakHadirB - tidakHadirA;
                } else {
                    if (persenA !== persenB) return persenB - persenA;
                    return hadirB - hadirA;
                }
            });

            rows.forEach((row, idx) => {
                const noCell = row.querySelector('.nomor-urut-guru');
                if (noCell) noCell.textContent = idx + 1;
                tbodyRekapGuru.appendChild(row);
            });
        });
    }

    // 2. Pencarian Cepat Rekap Per Guru
    const inputCariGuru = document.getElementById('cariGuruKepsek');
    if (inputCariGuru) {
        inputCariGuru.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelRekapGuru tbody .baris-rekap-guru');
            rows.forEach(row => {
                const teks = row.textContent.toLowerCase();
                row.style.display = teks.includes(keyword) ? '' : 'none';
            });
        });
    }

    // 3. Pengurutan Rekap Pembelajaran Per Kelas
    const selectSortKelas = document.getElementById('sortRekapKelas');
    const tbodyRekapKelas = document.querySelector('#tabelRekapKelas tbody');

    if (selectSortKelas && tbodyRekapKelas) {
        selectSortKelas.addEventListener('change', function () {
            const mode = this.value;
            const rows = Array.from(tbodyRekapKelas.querySelectorAll('tr.baris-rekap-kelas'));

            rows.sort((a, b) => {
                const indexA = parseInt(a.dataset.index, 10);
                const indexB = parseInt(b.dataset.index, 10);
                const terlaksanaA = parseInt(a.dataset.terlaksana, 10);
                const terlaksanaB = parseInt(b.dataset.terlaksana, 10);
                const kosongA = parseInt(a.dataset.kosong, 10);
                const kosongB = parseInt(b.dataset.kosong, 10);

                if (mode === 'kosong_desc') {
                    if (kosongB !== kosongA) return kosongB - kosongA;
                    return terlaksanaA - terlaksanaB;
                } else if (mode === 'terlaksana_desc') {
                    if (terlaksanaB !== terlaksanaA) return terlaksanaB - terlaksanaA;
                    return kosongA - kosongB;
                } else {
                    return indexA - indexB;
                }
            });

            rows.forEach(row => tbodyRekapKelas.appendChild(row));
        });
    }

    // 4. Pencarian Cepat Monitoring Jadwal
    const inputCari = document.getElementById('cariJadwalKepsek');
    if (inputCari) {
        inputCari.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelJadwalKepsek tbody .baris-jadwal-kepsek');
            rows.forEach(row => {
                const teks = row.textContent.toLowerCase();
                row.style.display = teks.includes(keyword) ? '' : 'none';
            });
        });
    }
});
</script>
@endpush