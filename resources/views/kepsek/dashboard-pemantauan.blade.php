@extends('layouts.app')

@section('content')

<!-- Judul Halaman & Info Tanggal -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Dashboard Pemantauan Kepala Sekolah</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Ringkasan eksekutif dan rekapitulasi kedisiplinan kehadiran guru</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if(($sanggahan_pending ?? 0) > 0)
            <a href="/kepsek/sanggahan" class="btn btn-warning fw-bold shadow-sm">
                <i class="fa-solid fa-scale-balanced me-1"></i> {{ $sanggahan_pending }} Sanggahan Menunggu
            </a>
        @endif
        <span class="badge shadow-sm px-3 py-2 fs-6 text-white" style="background: linear-gradient(135deg, #0ea5e9, #2563eb); border-radius: 8px;">
            <i class="fa-regular fa-calendar-check me-2"></i> {{ \Carbon\Carbon::parse($hari_ini)->format('d M Y') }}
        </span>
    </div>
</div>

<!-- FILTER RENTANG TANGGAL -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="/kepsek/dashboard" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggal_mulai }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small text-muted mb-1">Sampai Tanggal</label>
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

<!-- KARTU STATISTIK UTAMA -->
<div class="row g-3 mb-4">
    <!-- Total Guru -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-radius: 14px;">
            <i class="fa-solid fa-users position-absolute text-white" style="font-size: 80px; opacity: 0.15; right: -10px; bottom: -10px;"></i>
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background: rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-users fs-6"></i>
                    </div>
                    <span class="fw-semibold text-white-50" style="font-size: 13px;">Total Guru Terdaftar</span>
                </div>
                <h2 class="mb-0 fw-bolder">{{ $jumlah_guru }}</h2>
            </div>
        </div>
    </div>

    <!-- Sesi Hadir / Mengajar -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); border-radius: 14px;">
            <i class="fa-solid fa-user-check position-absolute text-white" style="font-size: 80px; opacity: 0.15; right: -10px; bottom: -10px;"></i>
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background: rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-user-check fs-6"></i>
                    </div>
                    <span class="fw-semibold text-white-50" style="font-size: 13px;">Sesi Hadir / Mengajar</span>
                </div>
                <h2 class="mb-0 fw-bolder">{{ $jumlah_guru_hadir }}</h2>
            </div>
        </div>
    </div>

    <!-- Sesi Tidak Hadir / Tugas -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #f43f5e 0%, #be123c 100%); border-radius: 14px;">
            <i class="fa-solid fa-user-xmark position-absolute text-white" style="font-size: 80px; opacity: 0.15; right: -10px; bottom: -10px;"></i>
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background: rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-user-xmark fs-6"></i>
                    </div>
                    <span class="fw-semibold text-white-50" style="font-size: 13px;">Sesi Tidak Hadir / Tugas</span>
                </div>
                <h2 class="mb-0 fw-bolder">{{ $jumlah_guru_tidak_hadir }}</h2>
            </div>
        </div>
    </div>

    <!-- Sanggahan Pending -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%); border-radius: 14px;">
            <i class="fa-solid fa-scale-balanced position-absolute text-white" style="font-size: 80px; opacity: 0.15; right: -10px; bottom: -10px;"></i>
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; background: rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-scale-balanced fs-6"></i>
                    </div>
                    <span class="fw-semibold text-white-50" style="font-size: 13px;">Sanggahan Menunggu</span>
                </div>
                <h2 class="mb-0 fw-bolder">{{ $sanggahan_pending ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- REKAP PER GURU & REKAP PER KELAS -->
<div class="row g-4 mb-4">
    <!-- Rekap Per Guru -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-chalkboard-user text-primary me-2"></i> Rekap Kehadiran Per Guru
                </h6>
                <div class="d-flex align-items-center gap-2">
                    <label for="sortRekapGuru" class="small text-muted mb-0 text-nowrap">
                        <i class="fa-solid fa-arrow-up-wide-short me-1"></i>Urutkan:
                    </label>
                    <select id="sortRekapGuru" class="form-select form-select-sm fw-medium" style="width: auto; border-radius: 8px;">
                        <option value="desc" selected>Persentase Tertinggi</option>
                        <option value="asc">Persentase Terendah</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 380px;">
                    <table class="table table-hover align-middle mb-0" id="tabelRekapGuru" style="font-size: 14px;">
                        <thead class="bg-light text-uppercase text-muted sticky-top" style="font-size: 11px;">
                            <tr>
                                <th class="py-3 px-4">Guru</th>
                                <th class="py-3 text-center">Hadir</th>
                                <th class="py-3 text-center">Tidak Hadir</th>
                                <th class="py-3 text-center">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekap_guru as $g)
                                @php
                                    $totalSesi = $g->total_hadir + $g->total_tidak_hadir;
                                    $persen = $totalSesi > 0 ? round(($g->total_hadir / $totalSesi) * 100) : -1;
                                @endphp
                                <tr class="baris-rekap-guru"
                                    data-persen="{{ $persen }}"
                                    data-hadir="{{ $g->total_hadir }}"
                                    data-tidakhadir="{{ $g->total_tidak_hadir }}"
                                    data-sesi="{{ $totalSesi }}">
                                    <td class="px-4">
                                        <div class="fw-bold text-dark">{{ $g->user->nama ?? 'Guru #' . $g->id_guru }}</div>
                                        @if($g->nip)
                                            <small class="text-muted">NIP: {{ $g->nip }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">{{ $g->total_hadir }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">{{ $g->total_tidak_hadir }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($totalSesi > 0)
                                            <span class="fw-bold {{ $persen >= 80 ? 'text-success' : ($persen >= 60 ? 'text-warning' : 'text-danger') }}">
                                                {{ $persen }}%
                                            </span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data guru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Per Kelas -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-school text-info me-2"></i> Rekap Pembelajaran Per Kelas
                </h6>
                <div class="d-flex align-items-center gap-1">
                    <select id="sortRekapKelas" class="form-select form-select-sm fw-medium" style="width: auto; border-radius: 8px;" title="Urutkan Rekap Kelas">
                        <option value="default" selected>Urutan Kelas</option>
                        <option value="kosong_desc">Kosong/Izin Terbanyak</option>
                        <option value="terlaksana_desc">Terlaksana Terbanyak</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 380px;">
                    <table class="table table-hover align-middle mb-0" id="tabelRekapKelas" style="font-size: 14px;">
                        <thead class="bg-light text-uppercase text-muted sticky-top" style="font-size: 11px;">
                            <tr>
                                <th class="py-3 px-4">Kelas</th>
                                <th class="py-3 text-center">Terlaksana</th>
                                <th class="py-3 text-center">Kosong/Izin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekap_kelas as $index => $kls)
                                <tr class="baris-rekap-kelas"
                                    data-index="{{ $index }}"
                                    data-terlaksana="{{ $kls->total_hadir }}"
                                    data-kosong="{{ $kls->total_tidak_hadir }}">
                                    <td class="px-4">
                                        <div class="fw-bold text-dark">{{ $kls->nama_kelas }}</div>
                                        <small class="text-muted">Wali: {{ $kls->waliKelas->user->nama ?? '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">{{ $kls->total_hadir }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">{{ $kls->total_tidak_hadir }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data kelas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- REKAP HARIAN BERDASARKAN TANGGAL -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="fw-bold text-dark mb-0">
            <i class="fa-solid fa-calendar-days text-primary me-2"></i> Rekap Harian Berdasarkan Tanggal
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px;">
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
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-1">{{ $rt->total_hadir }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1">{{ $rt->total_tidak_hadir }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-chart-simple fs-1 text-secondary mb-3 opacity-50"></i>
                                <p class="mb-0 fw-medium">Belum ada rekaman presensi pada rentang tanggal yang dipilih.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MONITORING & RIWAYAT PERTEMUAN PER MATA PELAJARAN (READ-ONLY) -->
<div class="card border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div>
            <h6 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Monitoring & Riwayat Pertemuan Per Mata Pelajaran
            </h6>
            <small class="text-muted">Pantau keterlaksanaan pertemuan ke-1, ke-2, dan seterusnya pada setiap jadwal pelajaran</small>
        </div>
        <div style="min-width: 250px;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="cariJadwalKepsek" class="form-control border-start-0" placeholder="Cari guru, mapel, atau kelas...">
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 430px;">
            <table class="table table-hover align-middle mb-0" id="tabelJadwalKepsek" style="font-size: 14px;">
                <thead class="bg-light text-uppercase text-muted sticky-top" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Guru Pengampu</th>
                        <th class="py-3">Mata Pelajaran</th>
                        <th class="py-3">Kelas</th>
                        <th class="py-3">Hari & Jam</th>
                        <th class="py-3 text-center">Progres Pertemuan</th>
                        <th class="py-3 text-center" width="14%">Detail</th>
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
                                <span class="badge" style="background: rgba(37, 99, 235, 0.1); color: #2563eb; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                    {{ $jadwal->mata_pelajaran }}
                                </span>
                                @if(($jadwal->status_jadwal ?? 'Aktif') !== 'Aktif')
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1" style="font-size: 10px;">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #0891b2; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                    {{ $jadwal->kelas->nama_kelas ?? 'Kelas #' . $jadwal->id_kelas }}
                                </span>
                            </td>
                            <td>
                                <div class="text-dark fw-medium">{{ $jadwal->hari }}</div>
                                <small class="text-muted">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="border-radius: 6px;">
                                    <i class="fa-solid fa-list-check me-1"></i> {{ $jumlahPertemuan }} Pertemuan
                                </span>
                            </td>
                            <td class="text-center px-4">
                                <button type="button" class="btn btn-sm btn-outline-primary fw-semibold px-3" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalRiwayatKepsek{{ $jadwal->id_jadwal }}">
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
            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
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

                <div class="modal-body p-4 text-start" style="background-color: #f8fafc; overflow-y: auto;">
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
                    <div class="card border shadow-none mb-0" style="border-radius: 12px;">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px;">
                                    <tr>
                                        <th class="py-2 px-3" width="18%">Pertemuan</th>
                                        <th class="py-2" width="22%">Tanggal</th>
                                        <th class="py-2" width="25%">Status Kehadiran</th>
                                        <th class="py-2 px-3">Keterangan & Waktu Lapor</th>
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
                                                    <span class="badge bg-info bg-opacity-10 text-info d-block mt-1" style="width: fit-content; font-size: 10px;">
                                                        {{ $pt->jenis }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="fw-medium text-dark">
                                                {{ \Carbon\Carbon::parse($pt->tanggal)->format('d M Y') }}
                                            </td>
                                            <td>
                                                @if(in_array($statusHadir, ['Mengajar', 'Hadir']))
                                                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                                                        <i class="fa-solid fa-circle-check me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif($statusHadir === 'Diganti Guru Lain')
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                                        <i class="fa-solid fa-user-group me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif($statusHadir === 'Sakit')
                                                    <span class="badge bg-info bg-opacity-10 text-info px-2 py-1">
                                                        <i class="fa-solid fa-notes-medical me-1"></i> Sakit
                                                    </span>
                                                @elseif(in_array($statusHadir, ['Izin', 'Dinas Luar', 'Memberi Tugas']))
                                                    <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">
                                                        <i class="fa-solid fa-file-lines me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif(in_array($statusHadir, ['Tanpa Keterangan', 'Meninggalkan Kelas']))
                                                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">
                                                        <i class="fa-solid fa-circle-xmark me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">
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
                                                    <small class="text-muted" style="font-size: 11px;">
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

                // Guru yang belum memiliki sesi sama sekali tetap di paling bawah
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

            rows.forEach(row => tbodyRekapGuru.appendChild(row));
        });
    }

    // 2. Pengurutan Rekap Pembelajaran Per Kelas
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

    // 3. Pencarian Cepat Monitoring Jadwal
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

@endsection