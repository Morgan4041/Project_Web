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

    <!-- Notifikasi Error -->
    @if(session('error'))
        <div class="alert alert-light-danger color-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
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

    @php
        $hariIniStr = \Carbon\Carbon::now('Asia/Jakarta')->toDateString();
        $kemarinStr = \Carbon\Carbon::now('Asia/Jakarta')->subDay()->toDateString();

        $jumlahHadir = $data_presensi->whereIn('status', ['Hadir', 'Mengajar'])->count();
        $jumlahIzin  = $data_presensi->whereIn('status', ['Memberi Tugas', 'Diganti Guru Lain', 'Izin', 'Sakit', 'Dinas Luar'])->count();
        $jumlahAlpa  = $data_presensi->whereIn('status', ['Tanpa Keterangan', 'Meninggalkan Kelas', 'Alpa', 'Alpha'])->count();
    @endphp

    <!-- ==================== HEADER HALAMAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Presensi &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Data Presensi Guru</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Pantau seluruh rekaman kehadiran guru dari sekretaris kelas maupun input manual Tata Usaha
                </p>
            </div>
            <button type="button" class="btn btn-primary d-inline-flex align-items-center fw-semibold px-3 py-2 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahPresensi">
                <i class="fa-solid fa-plus me-2"></i> Input Presensi Manual
            </button>
        </div>
    </div>

    <!-- ==================== INFO KALENDER KHUSUS / KUNCI PRESENSI ==================== -->
    @if($info_kalender)
        @php
            $tglKalender = $info_kalender->tanggal ?? $info_kalender->tanggal_mulai ?? now()->toDateString();
        @endphp
        <div class="alert alert-light-info color-info d-flex align-items-center mb-3" role="alert" style="font-size: 0.86rem;">
            <i class="fa-solid fa-calendar-day fs-5 me-3 flex-shrink-0"></i>
            <div>
                <strong>Agenda Kalender Khusus ({{ \Carbon\Carbon::parse($tglKalender)->format('d M Y') }}):</strong>
                {{ $info_kalender->nama_kegiatan ?? $info_kalender->keterangan ?? 'Hari Khusus / Libur' }}
                ({{ $info_kalender->jenis ?? 'Khusus' }})
            </div>
        </div>
    @endif

    @if($info_kunci && ($info_kunci->status ?? 'Terkunci') === 'Terkunci')
        <div class="alert alert-light-warning color-warning d-flex align-items-center mb-4" role="alert" style="font-size: 0.86rem;">
            <i class="fa-solid fa-lock fs-5 me-3 flex-shrink-0"></i>
            <div>
                <strong>Presensi Tanggal {{ \Carbon\Carbon::parse($info_kunci->tanggal)->format('d M Y') }} Terkunci:</strong>
                Sekretaris kelas tidak dapat mengubah input pada tanggal ini, namun TU tetap dapat melakukan penyesuaian jika diperlukan.
            </div>
        </div>
    @endif

    <!-- ==================== KARTU FILTER PENCARIAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-3">
            <form action="/tu/presensi-guru" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold small text-muted mb-0">Filter Tanggal</label>
                        <div class="d-flex gap-1">
                            <a href="/tu/presensi-guru?tanggal={{ $hariIniStr }}&id_kelas={{ $id_kelas }}&status={{ $status_filter }}"
                               class="badge {{ $tanggal === $hariIniStr ? 'bg-primary text-white' : 'bg-light text-secondary border' }} text-decoration-none"
                               style="font-size: 0.68rem;">
                                Hari Ini
                            </a>
                            <a href="/tu/presensi-guru?tanggal={{ $kemarinStr }}&id_kelas={{ $id_kelas }}&status={{ $status_filter }}"
                               class="badge {{ $tanggal === $kemarinStr ? 'bg-primary text-white' : 'bg-light text-secondary border' }} text-decoration-none"
                               style="font-size: 0.68rem;">
                                Kemarin
                            </a>
                        </div>
                    </div>
                    <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted mb-1">Filter Kelas</label>
                    <select name="id_kelas" class="form-select">
                        <option value="">-- Semua Kelas --</option>
                        @foreach($data_kelas as $kelas)
                            <option value="{{ $kelas->id_kelas }}" {{ $id_kelas == $kelas->id_kelas ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted mb-1">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Semua Status --</option>
                        @foreach(['Mengajar', 'Hadir', 'Memberi Tugas', 'Meninggalkan Kelas', 'Izin', 'Sakit', 'Dinas Luar', 'Diganti Guru Lain', 'Tanpa Keterangan'] as $st)
                            <option value="{{ $st }}" {{ $status_filter === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold flex-grow-1">
                        <i class="fa-solid fa-filter me-1"></i> Filter
                    </button>
                    <a href="/tu/presensi-guru" class="btn btn-light border" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== KARTU TABEL PRESENSI GURU ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-clipboard-user text-primary me-2"></i> Daftar Rekaman Presensi Guru
            </h5>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-light-success text-success">Hadir/Mengajar: {{ $jumlahHadir }}</span>
                <span class="badge bg-light-warning text-warning">Izin/Tugas/Dinas: {{ $jumlahIzin }}</span>
                <span class="badge bg-light-danger text-danger">Tanpa Ket: {{ $jumlahAlpa }}</span>
                <span class="badge bg-light-primary text-primary">Total: {{ $data_presensi->count() }}</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Tanggal &amp; Jam Lapor</th>
                            <th class="py-3">Guru Pengajar</th>
                            <th class="py-3">Kelas &amp; Mata Pelajaran</th>
                            <th class="py-3 text-center">Status Kehadiran</th>
                            <th class="py-3">Penginput &amp; Keterangan</th>
                            <th class="py-3 text-center px-4" width="14%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_presensi as $index => $presensi)
                            @php
                                $jadwal = $presensi->pertemuan?->jadwal;
                                $status = $presensi->status;
                                $isHadir = in_array($status, ['Hadir', 'Mengajar']);
                                $isPeringatan = in_array($status, ['Memberi Tugas', 'Diganti Guru Lain', 'Izin', 'Sakit', 'Dinas Luar']);
                            @endphp
                            <tr id="baris-presensi-{{ $presensi->id_presensi_guru }}">
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                                    </div>
                                    @if($presensi->waktu_lapor)
                                        <small class="text-muted">
                                            <i class="fa-regular fa-clock me-1"></i>{{ substr($presensi->waktu_lapor, 0, 5) }} WIB
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $presensi->guru->user->nama ?? 'Guru #' . $presensi->id_guru }}
                                    </div>
                                    @if($presensi->guru?->nip)
                                        <small class="text-muted">NIP: {{ $presensi->guru->nip }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($jadwal)
                                        <div class="fw-semibold text-dark">{{ $jadwal->mata_pelajaran }}</div>
                                        <span class="badge bg-light-info text-info" style="font-size: 0.74rem;">
                                            {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                        </span>
                                        <small class="text-muted ms-1">
                                            ({{ substr($jadwal->jam_mulai, 0, 5) }}-{{ substr($jadwal->jam_selesai, 0, 5) }})
                                        </small>
                                    @else
                                        <span class="text-muted fst-italic">Jadwal tidak tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($isHadir)
                                        <span class="badge bg-light-success text-success px-2 py-1">
                                            <i class="fa-solid fa-circle-check me-1"></i> {{ $status }}
                                        </span>
                                    @elseif($isPeringatan)
                                        <span class="badge bg-light-warning text-warning px-2 py-1">
                                            <i class="fa-solid fa-circle-info me-1"></i> {{ $status }}
                                        </span>
                                    @else
                                        <span class="badge bg-light-danger text-danger px-2 py-1">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> {{ $status }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark" style="font-size: 0.85rem;">{{ $presensi->keterangan ?: '-' }}</div>
                                    <small class="text-muted">
                                        Oleh: {{ $presensi->penginput->nama ?? 'Sistem' }}
                                        @if($presensi->penginput?->role)
                                            ({{ $presensi->penginput->role }})
                                        @endif
                                    </small>
                                </td>
                                <td class="text-center px-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Tombol Edit Presensi -->
                                        <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Status Presensi" data-bs-toggle="modal" data-bs-target="#modalEditPresensi{{ $presensi->id_presensi_guru }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <!-- Tombol Hapus Presensi -->
                                        <form action="/tu/presensi-guru/hapus/{{ $presensi->id_presensi_guru }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus rekaman presensi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Presensi">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fa-solid fa-clipboard-question fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                        <p class="mb-0 fw-medium">Belum ada data presensi guru yang sesuai dengan filter.</p>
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

<!-- ==================== MODAL INPUT PRESENSI MANUAL (TU) ==================== -->
<div class="modal fade" id="modalTambahPresensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa-solid fa-clipboard-check text-primary me-2"></i> Input Presensi Guru Manual (TU)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/tu/presensi-guru/tambah" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">1. Tanggal Pertemuan</label>
                            <input type="date" id="inputTanggalPresensi" name="tanggal" class="form-control" value="{{ old('tanggal', $tanggal ?: date('Y-m-d')) }}" required>
                            <small id="infoHariTanggal" class="text-muted d-block mt-1" style="font-size: 0.76rem;"></small>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">2. Status Kehadiran</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                @foreach(['Mengajar', 'Hadir', 'Memberi Tugas', 'Meninggalkan Kelas', 'Izin', 'Sakit', 'Dinas Luar', 'Diganti Guru Lain', 'Tanpa Keterangan'] as $stOpt)
                                    <option value="{{ $stOpt }}" {{ old('status') === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">3. Pilih Jadwal Mengajar</label>
                        <select id="selectJadwalPresensi" name="id_jadwal" class="form-select" required>
                            <option value="">-- Pilih Jadwal (Hari | Kelas | Mapel | Guru) --</option>
                            @foreach($data_jadwal as $jdw)
                                @php
                                    $labelJadwal = $jdw->hari . ' (' . substr($jdw->jam_mulai, 0, 5) . '-' . substr($jdw->jam_selesai, 0, 5) . ') — '
                                        . ($jdw->kelas->nama_kelas ?? '-') . ' — '
                                        . $jdw->mata_pelajaran . ' — '
                                        . ($jdw->guru->user->nama ?? 'Guru #' . $jdw->id_guru);
                                @endphp
                                <option value="{{ $jdw->id_jadwal }}"
                                        data-hari="{{ $jdw->hari }}"
                                        data-label="{{ $labelJadwal }}"
                                        {{ old('id_jadwal') == $jdw->id_jadwal ? 'selected' : '' }}>
                                    {{ $labelJadwal }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Sistem otomatis memprioritaskan jadwal sesuai hari pada tanggal yang dipilih dan mengecek duplikasi rekaman.</small>
                    </div>

                    <!-- Kotak Peringatan Jika Rekaman Sudah Ada (Cegah Duplikasi) -->
                    <div id="boxPeringatanDuplikat" class="alert alert-light-warning color-warning border border-warning border-opacity-25 p-3 mb-3 d-none" style="font-size: 0.85rem;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-triangle-exclamation fs-5 mt-1 flex-shrink-0"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold mb-1">Rekaman Presensi Sudah Tercatat!</div>
                                <div id="teksDetailDuplikat" class="text-dark mb-2"></div>
                                <a id="btnLihatDuplikat" href="#" class="btn btn-sm btn-warning fw-semibold">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Tampilkan &amp; Edit Rekaman Ini
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Info Jika Hari Tanggal Berbeda dengan Hari Jadwal -->
                    <div id="boxInfoBedaHari" class="alert alert-light-info color-info p-2 px-3 mb-3 d-none" style="font-size: 0.82rem;">
                        <i class="fa-solid fa-circle-info me-1"></i> <span id="teksBedaHari"></span>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">4. Keterangan (Opsional)</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Contoh: Surat izin disampaikan langsung ke ruang TU / Sekretaris kelas sedang sakit...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSimpanPresensiManual" class="btn btn-primary fw-bold px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Presensi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== MODAL EDIT PRESENSI GURU ==================== -->
@foreach($data_presensi as $presensi)
    @php
        $jdw = $presensi->pertemuan?->jadwal;
    @endphp
    <div class="modal fade" id="modalEditPresensi{{ $presensi->id_presensi_guru }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Status Presensi Guru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/presensi-guru/edit/{{ $presensi->id_presensi_guru }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="p-3 rounded-3 mb-3 bg-light border">
                            <div class="small text-muted">Guru &amp; Jadwal</div>
                            <div class="fw-bold text-dark">{{ $presensi->guru->user->nama ?? '-' }}</div>
                            <div class="small text-secondary">
                                {{ $jdw->kelas->nama_kelas ?? '-' }} &bull; {{ $jdw->mata_pelajaran ?? '-' }} &bull;
                                {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Kehadiran</label>
                            <select name="status" class="form-select" required>
                                @foreach(['Mengajar', 'Hadir', 'Memberi Tugas', 'Meninggalkan Kelas', 'Izin', 'Sakit', 'Dinas Luar', 'Diganti Guru Lain', 'Tanpa Keterangan'] as $st)
                                    <option value="{{ $st }}" {{ $presensi->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control">{{ $presensi->keterangan }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light px-4">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rekamanSudahAda = @json($rekaman_sudah_ada ?? []);
    const namaHariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    const inputTanggal = document.getElementById('inputTanggalPresensi');
    const infoHariTanggal = document.getElementById('infoHariTanggal');
    const selectJadwal = document.getElementById('selectJadwalPresensi');
    const boxDuplikat = document.getElementById('boxPeringatanDuplikat');
    const teksDuplikat = document.getElementById('teksDetailDuplikat');
    const btnLihatDuplikat = document.getElementById('btnLihatDuplikat');
    const boxBedaHari = document.getElementById('boxInfoBedaHari');
    const teksBedaHari = document.getElementById('teksBedaHari');
    const btnSimpan = document.getElementById('btnSimpanPresensiManual');

    if (!inputTanggal || !selectJadwal) return;

    // Simpan daftar opsi jadwal asli agar dapat dikelompokkan ulang saat tanggal berubah
    const opsiAsli = Array.from(selectJadwal.querySelectorAll('option[value!=""]')).map(opt => ({
        value: opt.value,
        hari: opt.dataset.hari || '',
        label: opt.dataset.label || opt.textContent.trim()
    }));

    function dapatkanNamaHari(tanggalStr) {
        if (!tanggalStr) return '';
        const parts = tanggalStr.split('-').map(Number);
        if (parts.length !== 3) return '';
        const dt = new Date(parts[0], parts[1] - 1, parts[2]);
        return namaHariList[dt.getDay()] || '';
    }

    function susunUlangOpsiJadwal() {
        const nilaiTerpilih = selectJadwal.value;
        const tgl = inputTanggal.value;
        const hariTerpilih = dapatkanNamaHari(tgl);

        infoHariTanggal.textContent = hariTerpilih ? `Hari pada tanggal terpilih: ${hariTerpilih}` : '';

        selectJadwal.innerHTML = '<option value="">-- Pilih Jadwal (Hari | Kelas | Mapel | Guru) --</option>';

        const jadwalSesuaiHari = [];
        const jadwalHariLain = [];

        opsiAsli.forEach(item => {
            const kunci = `${item.value}_${tgl}`;
            const sudahTercatat = Boolean(rekamanSudahAda[kunci]);
            const teksOpsi = sudahTercatat
                ? `${item.label} [SUDAH DIABSEN: ${rekamanSudahAda[kunci].status}]`
                : item.label;

            const opt = document.createElement('option');
            opt.value = item.value;
            opt.dataset.hari = item.hari;
            opt.textContent = teksOpsi;
            if (item.value === nilaiTerpilih) {
                opt.selected = true;
            }

            if (hariTerpilih && item.hari === hariTerpilih) {
                jadwalSesuaiHari.push(opt);
            } else {
                jadwalHariLain.push(opt);
            }
        });

        if (hariTerpilih && jadwalSesuaiHari.length > 0) {
            const grpCocok = document.createElement('optgroup');
            grpCocok.label = `Jadwal Hari ${hariTerpilih} (Sesuai Tanggal)`;
            jadwalSesuaiHari.forEach(o => grpCocok.appendChild(o));
            selectJadwal.appendChild(grpCocok);

            if (jadwalHariLain.length > 0) {
                const grpLain = document.createElement('optgroup');
                grpLain.label = 'Jadwal Hari Lainnya';
                jadwalHariLain.forEach(o => grpLain.appendChild(o));
                selectJadwal.appendChild(grpLain);
            }
        } else {
            jadwalSesuaiHari.concat(jadwalHariLain).forEach(o => selectJadwal.appendChild(o));
        }

        evaluasiStatusPilihan();
    }

    function evaluasiStatusPilihan() {
        const idJadwal = selectJadwal.value;
        const tgl = inputTanggal.value;
        const hariTanggal = dapatkanNamaHari(tgl);
        const selectedOpt = selectJadwal.options[selectJadwal.selectedIndex];
        const hariJadwal = selectedOpt ? (selectedOpt.dataset.hari || '') : '';

        // 1. Cek duplikasi pada kombinasi id_jadwal + tanggal
        const kunci = `${idJadwal}_${tgl}`;
        const dataAda = (idJadwal && tgl) ? rekamanSudahAda[kunci] : null;

        if (dataAda) {
            const roleInfo = dataAda.role_penginput ? ` (${dataAda.role_penginput})` : '';
            teksDuplikat.innerHTML = `Sesi ini sudah memiliki rekaman dengan status <strong>${dataAda.status}</strong> yang dicatat oleh <strong>${dataAda.penginput}${roleInfo}</strong> pada pukul <strong>${dataAda.waktu_lapor} WIB</strong>. Input baru dinonaktifkan untuk mencegah duplikasi.`;
            btnLihatDuplikat.href = `/tu/presensi-guru?tanggal=${encodeURIComponent(dataAda.tanggal)}&id_kelas=${encodeURIComponent(dataAda.id_kelas)}#baris-presensi-${dataAda.id_presensi_guru}`;

            boxDuplikat.classList.remove('d-none');
            btnSimpan.disabled = true;
        } else {
            boxDuplikat.classList.add('d-none');
            btnSimpan.disabled = false;
        }

        // 2. Info non-blocking apabila hari tanggal tidak sama dengan hari reguler jadwal
        if (idJadwal && hariTanggal && hariJadwal && hariTanggal !== hariJadwal) {
            teksBedaHari.innerHTML = `Tanggal yang dipilih jatuh pada hari <strong>${hariTanggal}</strong>, sedangkan jadwal reguler terdaftar pada hari <strong>${hariJadwal}</strong>. Pastikan tanggal sudah sesuai sebelum menyimpan.`;
            boxBedaHari.classList.remove('d-none');
        } else {
            boxBedaHari.classList.add('d-none');
        }
    }

    inputTanggal.addEventListener('change', susunUlangOpsiJadwal);
    selectJadwal.addEventListener('change', evaluasiStatusPilihan);

    // Jalankan inisialisasi awal
    susunUlangOpsiJadwal();

    // Buka otomatis modal tambah apabila terjadi error validasi dari server
    @if(session('open_modal_tambah'))
        const modalEl = document.getElementById('modalTambahPresensi');
        if (modalEl && typeof bootstrap !== 'undefined') {
            new bootstrap.Modal(modalEl).show();
        }
    @endif
});
</script>
@endsection