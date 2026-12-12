@extends('layouts.app')

@push('styles')
<style>
    @page {
        size: A4 landscape;
        margin: 10mm 12mm;
    }

    @media print {
        /* Kop surat dan judul dokumen cetak */
        .kop-surat-print {
            border-bottom: 3px double #000 !important;
            padding-bottom: 8px !important;
            margin-bottom: 10px !important;
        }
        .kop-surat-print h4 {
            font-size: 13pt !important;
            color: #000 !important;
            margin: 2px 0 !important;
        }

        /* Tabel matriks kompak agar semua kolom kelas muat penuh di kertas Landscape */
        .tabel-matriks-print {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 8pt !important;
            color: #000 !important;
            border-color: #333 !important;
        }
        .tabel-matriks-print th,
        .tabel-matriks-print td {
            border: 1px solid #444 !important;
            padding: 3px 4px !important;
            vertical-align: middle !important;
            line-height: 1.25 !important;
        }
        .tabel-matriks-print thead {
            display: table-header-group !important;
        }
        .tabel-matriks-print thead th {
            background-color: #f1f3f5 !important;
            color: #000 !important;
            font-size: 7.2pt !important;
            font-weight: 700 !important;
            min-width: auto !important;
        }

        /* Lebar kolom proporsional saat cetak */
        .tabel-matriks-print th.col-no {
            width: 26px !important;
        }
        .tabel-matriks-print th.col-guru {
            width: 165px !important;
            min-width: 150px !important;
        }
        .tabel-matriks-print th.col-ket {
            width: 82px !important;
        }
        .tabel-matriks-print th.col-jml {
            width: 108px !important;
        }
        .tabel-matriks-print th.col-persen {
            width: 56px !important;
        }

        /* Pastikan 2 baris per guru (HADIR & TIDAK HADIR) tidak terpotong antar halaman */
        .tabel-matriks-print tbody.guru-group {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        /* Rapikan badge rincian & persentase saat dicetak */
        .tabel-matriks-print .badge {
            border: none !important;
            padding: 1px 3px !important;
            font-size: 6.8pt !important;
            font-weight: 700 !important;
        }

        /* Blok tanda tangan tidak terpotong antar halaman */
        .ttd-print {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
            margin-top: 16px !important;
            font-size: 9pt !important;
            color: #000 !important;
        }
    }
</style>
@endpush

@section('content')
<div class="page-heading">
    <!-- ==================== KOP SURAT KHUSUS CETAK (PRINT) ==================== -->
    <div class="d-none d-print-block text-center kop-surat-print">
        @if(!empty($kopSurat['nama_instansi']))
            <div class="fw-bold text-uppercase" style="font-size: 9pt;">{{ $kopSurat['nama_instansi'] }}</div>
        @endif
        <h4 class="fw-bold text-uppercase" style="letter-spacing: 0.03em;">{{ $kopSurat['nama_sekolah'] ?? 'SMAN 1 RAWAMERTA' }}</h4>
        <div style="font-size: 8.5pt;">
            {{ $kopSurat['alamat'] ?? '' }}
            @if(!empty($kopSurat['kontak']))
                &bull; {{ $kopSurat['kontak'] }}
            @endif
        </div>
    </div>

    <!-- ==================== JUDUL RESMI KHUSUS CETAK (PRINT) ==================== -->
    <div class="d-none d-print-block text-center mb-3">
        <div class="fw-bold text-uppercase" style="font-size: 10.5pt; letter-spacing: 0.02em;">
            REKAPITULASI DAFTAR HADIR GURU DI KELAS
        </div>
        <div style="font-size: 9pt;">
            Periode: <strong>{{ $namaBulan }} {{ $tahun }}</strong> &bull;
            Tingkat: <strong>Kelas {{ $labelTingkat }}</strong> &bull;
            Total Hadir: <strong>{{ $grandTotalHadir }}</strong> &bull;
            Total Tidak Hadir: <strong>{{ $grandTotalTidakHadir }}</strong>
        </div>
    </div>

    <!-- ==================== HEADER HALAMAN (TAMPILAN LAYAR) ==================== -->
    <div class="card mb-4 d-print-none">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Laporan Kehadiran &bull; {{ $prefixRoute === 'kepsek' ? 'Kepala Sekolah' : 'Tata Usaha' }}
                </div>
                <h4 class="fw-bold text-dark mb-1">Rekap Daftar Hadir Guru di Kelas</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Matriks kehadiran bulanan guru per rombongan belajar &mdash; Periode <strong>{{ $namaBulan }} {{ $tahun }} (Kelas {{ $labelTingkat }})</strong>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                <button type="button" onclick="window.print()" class="btn btn-light border fw-semibold px-3 py-2">
                    <i class="fa-solid fa-print me-1"></i> Cetak
                </button>
                <a href="/{{ $prefixRoute }}/rekap-bulanan/export?bulan={{ $bulan }}&tahun={{ $tahun }}&tingkat={{ $tingkatDipilih }}" class="btn btn-success fw-semibold px-3 py-2">
                    <i class="fa-solid fa-file-excel me-1"></i> Export Excel (.xls)
                </a>
            </div>
        </div>
    </div>

    <!-- ==================== KARTU FILTER PERIODE & TINGKAT ==================== -->
    <div class="card mb-4 d-print-none">
        <div class="card-body p-3">
            <form action="/{{ $prefixRoute }}/rekap-bulanan" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted mb-1">Bulan</label>
                    <select name="bulan" class="form-select">
                        @foreach($namaBulanList as $num => $namaBln)
                            <option value="{{ $num }}" {{ $bulan === $num ? 'selected' : '' }}>{{ $namaBln }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold small text-muted mb-1">Tahun</label>
                    <select name="tahun" class="form-select">
                        @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ $tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted mb-1">Tingkat Kelas</label>
                    <select name="tingkat" class="form-select">
                        @php
                            $romawiMap = ['10' => 'Kelas X (10)', '11' => 'Kelas XI (11)', '12' => 'Kelas XII (12)'];
                        @endphp
                        @forelse($daftarTingkat as $tkt)
                            <option value="{{ $tkt }}" {{ (string) $tingkatDipilih === (string) $tkt ? 'selected' : '' }}>
                                {{ $romawiMap[(string) $tkt] ?? 'Kelas ' . $tkt }}
                            </option>
                        @empty
                            <option value="10">Kelas X (10)</option>
                            <option value="11">Kelas XI (11)</option>
                            <option value="12">Kelas XII (12)</option>
                        @endforelse
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold flex-grow-1">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Tampilkan Rekap
                    </button>
                    <a href="/{{ $prefixRoute }}/rekap-bulanan" class="btn btn-light border" title="Reset ke Bulan Ini">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== TABEL MATRIKS KEHADIRAN BULANAN ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2 d-print-none">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-table-cells text-primary me-2"></i>
                Bulan {{ $namaBulan }} {{ $tahun }} &mdash; Kelas {{ $labelTingkat }}
            </h5>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-light-success text-success px-3 py-2">
                    Total Hadir: {{ $grandTotalHadir }}
                </span>
                <span class="badge bg-light-danger text-danger px-3 py-2">
                    Total Tidak Hadir: {{ $grandTotalTidakHadir }}
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 tabel-matriks-print" style="font-size: 0.86rem;">
                    <thead class="table-light text-center text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.04em;">
                        <tr>
                            <th rowspan="2" class="py-2 px-3 align-middle col-no" style="width: 48px;">No</th>
                            <th rowspan="2" class="py-2 px-3 text-start align-middle col-guru" style="min-width: 220px;">Nama Guru</th>
                            <th rowspan="2" class="py-2 px-3 align-middle col-ket" style="width: 125px;">Keterangan</th>
                            <th colspan="{{ max(1, $daftarKelas->count()) }}" class="py-2">
                                Sebaran Pertemuan per Kelas (Tingkat {{ $labelTingkat }})
                            </th>
                            <th rowspan="2" class="py-2 px-3 align-middle bg-light-warning text-dark col-jml" style="width: 145px;">Jumlah &amp; Rincian</th>
                            <th rowspan="2" class="py-2 px-3 align-middle col-persen" style="width: 95px;">Kehadiran</th>
                        </tr>
                        <tr>
                            @forelse($daftarKelas as $kls)
                                <th class="py-2 px-2" style="min-width: 64px;">{{ $kls->nama_kelas }}</th>
                            @empty
                                <th class="py-2 px-3 text-muted fw-normal">Belum ada kelas</th>
                            @endforelse
                        </tr>
                    </thead>

                    @forelse($matriksGuru as $index => $row)
                        <tbody class="guru-group">
                            <!-- BARIS 1: HADIR -->
                            <tr>
                                <td rowspan="2" class="text-center fw-semibold text-muted bg-white">{{ $index + 1 }}</td>
                                <td rowspan="2" class="px-3 bg-white">
                                    <div class="fw-bold text-dark">{{ $row['nama'] }}</div>
                                    @if($row['nip'])
                                        <small class="text-muted" style="font-size: 0.74rem;">NIP: {{ $row['nip'] }}</small>
                                    @endif
                                </td>
                                <td class="text-center fw-bold bg-light-success text-success py-2">
                                    HADIR
                                </td>
                                @forelse($daftarKelas as $kls)
                                    @php $valHadir = $row['per_kelas'][$kls->id_kelas]['hadir'] ?? 0; @endphp
                                    <td class="text-center {{ $valHadir > 0 ? 'fw-bold text-dark' : 'text-muted' }}">
                                        {{ $valHadir }}
                                    </td>
                                @empty
                                    <td class="text-center text-muted">0</td>
                                @endforelse
                                <td class="text-center fw-bold bg-light-warning text-dark">
                                    {{ $row['total_hadir'] }}
                                </td>
                                <td rowspan="2" class="text-center bg-white">
                                    @if(!is_null($row['persentase']))
                                        <span class="badge {{ $row['persentase'] >= 80 ? 'bg-light-success text-success' : ($row['persentase'] >= 60 ? 'bg-light-warning text-warning' : 'bg-light-danger text-danger') }} px-2 py-1">
                                            {{ $row['persentase'] }}%
                                        </span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- BARIS 2: TIDAK HADIR + RINCIAN ALASAN -->
                            <tr>
                                <td class="text-center fw-bold bg-light-danger text-danger py-2">
                                    TIDAK HADIR
                                </td>
                                @forelse($daftarKelas as $kls)
                                    @php
                                        $cellKelas = $row['per_kelas'][$kls->id_kelas] ?? ['tidak_hadir' => 0, 'rincian_teks' => ''];
                                        $valTidakHadir = $cellKelas['tidak_hadir'];
                                        $tipKelas = $cellKelas['rincian_teks'];
                                    @endphp
                                    <td class="text-center {{ $valTidakHadir > 0 ? 'fw-bold text-danger' : 'text-muted' }}">
                                        @if($valTidakHadir > 0 && $tipKelas !== '')
                                            <span class="d-inline-block px-2 rounded bg-light-danger text-danger"
                                                  style="cursor: help;"
                                                  data-bs-toggle="tooltip"
                                                  data-bs-placement="top"
                                                  title="{{ $tipKelas }}">
                                                {{ $valTidakHadir }}
                                            </span>
                                        @else
                                            {{ $valTidakHadir }}
                                        @endif
                                    </td>
                                @empty
                                    <td class="text-center text-muted">0</td>
                                @endforelse
                                <td class="text-center bg-light-warning py-2 px-2">
                                    <div class="fw-bold text-danger">{{ $row['total_tidak_hadir'] }}</div>
                                    @if(!empty($row['rincian_tidak_hadir']))
                                        <div class="d-flex flex-wrap justify-content-center gap-1 mt-1">
                                            @foreach($row['rincian_tidak_hadir'] as $kategori => $jmlKategori)
                                                @php
                                                    $labelSingkat = match ($kategori) {
                                                        'Memberi Tugas'      => 'Tugas',
                                                        'Meninggalkan Kelas' => 'Tinggal Kls',
                                                        'Diganti Guru Lain'  => 'Inval',
                                                        'Tanpa Keterangan'   => 'Alpha',
                                                        default              => $kategori,
                                                    };
                                                @endphp
                                                <span class="badge bg-white text-danger border border-danger border-opacity-25 px-1 py-0"
                                                      style="font-size: 0.68rem; font-weight: 600;"
                                                      title="{{ $kategori }}: {{ $jmlKategori }}">
                                                    {{ $labelSingkat }}: {{ $jmlKategori }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tbody>
                            <tr>
                                <td colspan="{{ 5 + max(1, $daftarKelas->count()) }}" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-users-slash fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                    <p class="mb-0 fw-medium">Belum ada data guru yang terdaftar di sistem.</p>
                                </td>
                            </tr>
                        </tbody>
                    @endforelse
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== TANDA TANGAN KHUSUS CETAK (PRINT) ==================== -->
    <div class="d-none d-print-flex justify-content-between mt-4 px-4 ttd-print" style="font-size: 0.88rem;">
        <div class="text-center">
            <div>Mengetahui,</div>
            <div>Kepala {{ $kopSurat['nama_sekolah'] ?? 'Sekolah' }}</div>
            <div style="height: 60px;"></div>
            <div class="fw-bold text-decoration-underline">{{ $kopSurat['nama_kepsek'] ?? '........................................' }}</div>
            <div>NIP. {{ $kopSurat['nip_kepsek'] ?? '-' }}</div>
        </div>
        <div class="text-center">
            <div>{{ $kopSurat['kota_surat'] ?? 'Karawang' }}, {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}</div>
            <div>Petugas Tata Usaha</div>
            <div style="height: 60px;"></div>
            <div class="fw-bold text-decoration-underline">{{ Auth::user()->nama ?? 'Petugas Tata Usaha' }}</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush