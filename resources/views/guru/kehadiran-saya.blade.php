@extends('layouts.app')

@section('content')
<div class="page-heading">
    @php
        $labelBulan = $bulan_terpilih === 'semua'
            ? 'Semua Bulan'
            : ($daftar_bulan[(int) $bulan_terpilih] ?? 'Bulan Ini');
        $labelTahun = $tahun_terpilih === 'semua'
            ? 'Semua Tahun'
            : $tahun_terpilih;
        $labelPeriode = ($bulan_terpilih === 'semua' && $tahun_terpilih === 'semua')
            ? 'Semua Periode'
            : $labelBulan . ' ' . $labelTahun;

        $warnaPersen = $ringkasan['persentase'] >= 85
            ? 'success'
            : ($ringkasan['persentase'] >= 70 ? 'warning' : 'danger');
    @endphp

    <!-- ==================== HEADER HALAMAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Kehadiran Mengajar &bull; Guru
                </div>
                <h4 class="fw-bold text-dark mb-1">Riwayat Kehadiran Mengajar</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Pantau rekap persentase dan catatan kehadiran per sesi mata pelajaran &mdash; Periode: <strong>{{ $labelPeriode }}</strong>
                </p>
            </div>
            <div class="flex-shrink-0">
                <a href="/guru/sanggahan" class="btn btn-outline-warning fw-semibold px-3 py-2">
                    <i class="fa-solid fa-scale-balanced me-1"></i> Ajukan Sanggahan
                </a>
            </div>
        </div>
    </div>

    <!-- ==================== FILTER PERIODE & STATUS ==================== -->
    <div class="card mb-4">
        <div class="card-body p-3 px-4">
            <form action="/guru/kehadiran-saya" method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-sm-4 col-lg-3">
                    <label class="form-label fw-semibold small text-muted mb-1">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="semua" {{ $bulan_terpilih === 'semua' ? 'selected' : '' }}>Semua Bulan</option>
                        @foreach($daftar_bulan as $num => $namaBulan)
                            <option value="{{ $num }}" {{ (string) $bulan_terpilih === (string) $num ? 'selected' : '' }}>
                                {{ $namaBulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-sm-4 col-lg-2">
                    <label class="form-label fw-semibold small text-muted mb-1">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="semua" {{ $tahun_terpilih === 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                        @foreach($daftar_tahun as $thn)
                            <option value="{{ $thn }}" {{ (string) $tahun_terpilih === (string) $thn ? 'selected' : '' }}>
                                {{ $thn }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-sm-4 col-lg-3">
                    <label class="form-label fw-semibold small text-muted mb-1">Kategori Status</label>
                    <select name="kategori" class="form-select">
                        <option value="semua" {{ $kategori_status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                        <option value="hadir" {{ $kategori_status === 'hadir' ? 'selected' : '' }}>Hadir / Mengajar</option>
                        <option value="izin" {{ $kategori_status === 'izin' ? 'selected' : '' }}>Izin / Sakit / Dinas / Tugas</option>
                        <option value="alpa" {{ $kategori_status === 'alpa' ? 'selected' : '' }}>Tanpa Keterangan</option>
                    </select>
                </div>

                <div class="col-12 col-lg-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold px-3 flex-grow-1 flex-lg-grow-0">
                        <i class="fa-solid fa-filter me-1"></i> Terapkan
                    </button>
                    <a href="/guru/kehadiran-saya?bulan={{ date('n') }}&tahun={{ date('Y') }}" class="btn btn-light border fw-semibold px-3">
                        Bulan Ini
                    </a>
                    @if($bulan_terpilih !== 'semua' || $tahun_terpilih !== 'semua' || $kategori_status !== 'semua')
                        <a href="/guru/kehadiran-saya?bulan=semua&tahun=semua" class="btn btn-light border text-muted fw-semibold px-3" title="Tampilkan seluruh riwayat">
                            Semua
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== 4 KARTU RINGKASAN KEHADIRAN ==================== -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card mb-0 h-100">
                <div class="card-body p-3 p-md-4 d-flex align-items-center gap-3">
                    <div class="bg-light-success text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-circle-check fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Hadir / Mengajar</div>
                        <div class="fs-4 fw-bold text-dark lh-1 mb-1">{{ $ringkasan['total_hadir'] }}</div>
                        <small class="text-muted" style="font-size: 0.74rem;">dari {{ $ringkasan['total_sesi'] }} sesi tercatat</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card mb-0 h-100">
                <div class="card-body p-3 p-md-4 d-flex align-items-center gap-3">
                    <div class="bg-light-warning text-warning rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-file-medical fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Izin / Sakit / Dinas</div>
                        <div class="fs-4 fw-bold text-dark lh-1 mb-1">{{ $ringkasan['total_izin'] }}</div>
                        <small class="text-muted" style="font-size: 0.74rem;">termasuk memberi tugas</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card mb-0 h-100">
                <div class="card-body p-3 p-md-4 d-flex align-items-center gap-3">
                    <div class="bg-light-danger text-danger rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-circle-xmark fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold mb-1">Tanpa Keterangan</div>
                        <div class="fs-4 fw-bold text-dark lh-1 mb-1">{{ $ringkasan['total_alpa'] }}</div>
                        <small class="text-muted" style="font-size: 0.74rem;">perlu klarifikasi jika keliru</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card mb-0 h-100">
                <div class="card-body p-3 p-md-4 d-flex align-items-center gap-3">
                    <div class="bg-light-{{ $warnaPersen }} text-{{ $warnaPersen }} rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-chart-pie fs-4"></i>
                    </div>
                    <div class="w-100">
                        <div class="text-muted small fw-semibold mb-1">Persentase Hadir</div>
                        <div class="fs-4 fw-bold text-{{ $warnaPersen }} lh-1 mb-1">{{ $ringkasan['persentase'] }}%</div>
                        <div class="progress mt-1" style="height: 5px;">
                            <div class="progress-bar bg-{{ $warnaPersen }}" role="progressbar" style="width: {{ min(100, $ringkasan['persentase']) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== KARTU TABEL KEHADIRAN ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-user-check text-primary me-2"></i> Catatan Kehadiran Saya ({{ $labelPeriode }})
            </h5>
            <span class="badge bg-light-primary text-primary">
                {{ count($kehadiran_saya) }} Catatan
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Tanggal &amp; Jam</th>
                            <th class="py-3">Mata Pelajaran &amp; Kelas</th>
                            <th class="py-3 text-center">Pertemuan</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 px-4">Keterangan &amp; Klarifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kehadiran_saya as $index => $presensi)
                            @php
                                $pertemuan = $presensi->pertemuan;
                                $jadwal = $pertemuan->jadwal ?? null;
                                $status = $presensi->status ?? '-';
                                $waktuLapor = $presensi->waktu_lapor ?? $presensi->waktu_input ?? $presensi->jam_input ?? $presensi->waktu_masuk ?? null;
                                $sanggahan = isset($sanggahan_map) ? $sanggahan_map->get($presensi->id_presensi_guru) : null;

                                $tglPresensi = \Carbon\Carbon::parse($presensi->tanggal)->startOfDay();
                                $selisihHari = $tglPresensi->diffInDays(\Carbon\Carbon::now('Asia/Jakarta')->startOfDay(), false);
                                $masihBisaSanggah = !in_array($status, ['Mengajar', 'Hadir'])
                                    && (!$sanggahan || $sanggahan->status !== 'Diajukan')
                                    && ($batas_hari_sanggahan <= 0 || $selisihHari <= $batas_hari_sanggahan);
                            @endphp
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        <i class="fa-regular fa-calendar text-muted me-1"></i>
                                        {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                                    </div>
                                    @if($jadwal)
                                        <small class="text-muted">
                                            <i class="fa-regular fa-clock me-1"></i>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                                        </small>
                                    @elseif($waktuLapor)
                                        <small class="text-muted">
                                            <i class="fa-regular fa-clock me-1"></i>{{ substr((string) $waktuLapor, 0, 5) }} WIB
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($jadwal)
                                        <div class="fw-semibold text-dark">{{ $jadwal->mata_pelajaran }}</div>
                                        <span class="badge bg-light-info text-info mt-1" style="font-size: 0.72rem;">
                                            {{ $jadwal->kelas->nama_kelas ?? 'Kelas #' . $jadwal->id_kelas }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(!empty($presensi->nomor_pertemuan))
                                        <span class="badge bg-light-primary text-primary px-3 py-1">
                                            Pertemuan {{ $presensi->nomor_pertemuan }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if(in_array($status, ['Mengajar', 'Hadir']))
                                        <span class="badge bg-light-success text-success px-3 py-1">
                                            <i class="fa-solid fa-circle-check me-1"></i> {{ $status }}
                                        </span>
                                    @elseif($status === 'Diganti Guru Lain')
                                        <span class="badge bg-light-primary text-primary px-3 py-1">
                                            <i class="fa-solid fa-user-group me-1"></i> {{ $status }}
                                        </span>
                                    @elseif($status === 'Sakit')
                                        <span class="badge bg-light-info text-info px-3 py-1">
                                            <i class="fa-solid fa-notes-medical me-1"></i> Sakit
                                        </span>
                                    @elseif(in_array($status, ['Izin', 'Dinas Luar', 'Memberi Tugas']))
                                        <span class="badge bg-light-warning text-warning px-3 py-1">
                                            <i class="fa-solid fa-file-lines me-1"></i> {{ $status }}
                                        </span>
                                    @elseif(in_array($status, ['Tanpa Keterangan', 'Meninggalkan Kelas', 'Alpa', 'Alpha']))
                                        <span class="badge bg-light-danger text-danger px-3 py-1">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> {{ in_array($status, ['Alpa', 'Alpha']) ? 'Tanpa Keterangan' : $status }}
                                        </span>
                                    @else
                                        <span class="badge bg-light-secondary text-secondary px-3 py-1">
                                            {{ $status }}
                                        </span>
                                    @endif

                                    @if($sanggahan)
                                        <div class="mt-1">
                                            @if($sanggahan->status === 'Diajukan')
                                                <span class="badge bg-light-warning text-warning border border-warning border-opacity-25" style="font-size: 0.7rem;">
                                                    <i class="fa-solid fa-hourglass-half me-1"></i> Sanggahan Diproses
                                                </span>
                                            @elseif($sanggahan->status === 'Disetujui')
                                                <span class="badge bg-light-success text-success" style="font-size: 0.7rem;">
                                                    <i class="fa-solid fa-check-double me-1"></i> Sanggahan Disetujui
                                                </span>
                                            @elseif($sanggahan->status === 'Ditolak')
                                                <span class="badge bg-light-danger text-danger" style="font-size: 0.7rem;">
                                                    <i class="fa-solid fa-xmark me-1"></i> Sanggahan Ditolak
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 text-muted">
                                    <div class="text-dark" style="font-size: 0.86rem;">{{ $presensi->keterangan ?: '-' }}</div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                        @if($waktuLapor && $jadwal)
                                            <small class="text-muted" style="font-size: 0.74rem;">
                                                <i class="fa-regular fa-clock me-1"></i>Dicatat {{ substr((string) $waktuLapor, 0, 5) }} WIB
                                            </small>
                                        @endif
                                        @if($masihBisaSanggah)
                                            <a href="/guru/sanggahan" class="badge bg-light-warning text-warning text-decoration-none border border-warning border-opacity-25" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-scale-balanced me-1"></i> Sanggah
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fa-solid fa-clipboard-user fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                        <p class="mb-2 fw-medium">Tidak ada catatan kehadiran pada filter periode yang dipilih.</p>
                                        <a href="/guru/kehadiran-saya?bulan=semua&tahun=semua" class="btn btn-sm btn-outline-primary">
                                            Tampilkan Semua Riwayat
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection