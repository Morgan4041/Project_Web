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

    <!-- Notifikasi Error / Bentrok Jadwal / Proteksi Hapus -->
    @if(session('error'))
        <div class="alert alert-light-danger color-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Notifikasi Error Validasi Form -->
    @if ($errors->any())
        <div class="alert alert-light-danger color-danger alert-dismissible fade show mb-4" role="alert">
            <div class="fw-bold mb-1">
                <i class="fa-solid fa-circle-exclamation me-2"></i> Terjadi kesalahan input:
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
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Jadwal &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Data Jadwal Mengajar</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Kelola jadwal guru, mata pelajaran, ruang, status keaktifan, serta riwayat pertemuan tiap minggu
                </p>
            </div>
            <button type="button" class="btn btn-primary d-inline-flex align-items-center fw-semibold px-3 py-2 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                <i class="fa-solid fa-plus me-2"></i> Tambah Jadwal
            </button>
        </div>
    </div>

    <!-- ==================== KARTU TABEL DATA JADWAL ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-calendar-alt text-primary me-2"></i> Daftar Jadwal Mengajar
            </h5>
            <span class="badge bg-light-primary text-primary">
                {{ count($data_jadwal) }} Jadwal
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Nama Guru</th>
                            <th class="py-3">Mata Pelajaran</th>
                            <th class="py-3">Kelas</th>
                            <th class="py-3">Hari &amp; Jam</th>
                            <th class="py-3">Ruang</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center px-4" width="16%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_jadwal as $index => $jadwal)
                            @php
                                $jumlahPertemuan = $jadwal->pertemuan->count();
                                $guruNonaktif = ($jadwal->guru?->user?->status ?? 'Aktif') !== 'Aktif';
                            @endphp
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $jadwal->guru->user->nama ?? 'Guru Dihapus' }}
                                    </div>
                                    @if($jadwal->guru?->nip)
                                        <small class="text-muted d-block">NIP: {{ $jadwal->guru->nip }}</small>
                                    @endif
                                    @if($guruNonaktif)
                                        <span class="badge bg-light-danger text-danger mt-1" style="font-size: 0.7rem;">
                                            <i class="fa-solid fa-user-slash me-1"></i> Akun Guru Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light-primary text-primary px-2 py-1" style="font-size: 0.78rem;">
                                        {{ $jadwal->mata_pelajaran }}
                                    </span>
                                    <div class="mt-1">
                                        <small class="text-muted" style="font-size: 0.74rem;">
                                            <i class="fa-solid fa-list-check me-1"></i>{{ $jumlahPertemuan }} Pertemuan tercatat
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light-info text-info px-2 py-1" style="font-size: 0.78rem;">
                                        {{ $jadwal->kelas->nama_kelas ?? 'Kelas #' . $jadwal->id_kelas }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-dark fw-medium">
                                        <i class="fa-regular fa-clock text-muted me-1"></i> {{ $jadwal->hari }}
                                    </div>
                                    <small class="text-muted">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</small>
                                </td>
                                <td class="text-muted">
                                    {{ $jadwal->ruang ?? '-' }}
                                </td>
                                <td class="text-center">
                                    @if(($jadwal->status_jadwal ?? 'Aktif') === 'Aktif')
                                        <span class="badge bg-light-success text-success px-3 py-1">Aktif</span>
                                    @else
                                        <span class="badge bg-light-secondary text-secondary px-3 py-1">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Tombol Riwayat Pertemuan -->
                                        <button type="button" class="btn btn-sm btn-outline-primary" title="Riwayat Pertemuan ({{ $jumlahPertemuan }})" data-bs-toggle="modal" data-bs-target="#modalRiwayatPertemuan{{ $jadwal->id_jadwal }}">
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                        </button>

                                        <!-- Tombol Edit -->
                                        <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Jadwal" data-bs-toggle="modal" data-bs-target="#modalEditJadwal{{ $jadwal->id_jadwal }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="/tu/hapus-jadwal/{{ $jadwal->id_jadwal }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Jadwal">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                        <p class="mb-0 fw-medium">Belum ada data jadwal mengajar yang tersedia.</p>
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

<!-- ==================== MODAL RIWAYAT PERTEMUAN & EDIT JADWAL ==================== -->
@foreach($data_jadwal as $jadwal)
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

        $guruSaatIniNonaktif = ($jadwal->guru?->user?->status ?? 'Aktif') !== 'Aktif';
    @endphp

    <!-- Modal Riwayat Pertemuan -->
    <div class="modal fade" id="modalRiwayatPertemuan{{ $jadwal->id_jadwal }}" tabindex="-1" aria-hidden="true">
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

    <!-- Modal Edit Jadwal -->
    <div class="modal fade" id="modalEditJadwal{{ $jadwal->id_jadwal }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form action="/tu/edit-jadwal/{{ $jadwal->id_jadwal }}" method="POST" class="modal-content border-0 shadow">
                @csrf
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Jadwal Mengajar
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Guru</label>
                            <select name="id_guru" class="form-select" required>
                                <option value="">-- Pilih Guru Mengajar --</option>
                                @foreach($data_guru as $guru)
                                    @php
                                        $isGuruAktif = ($guru->user->status ?? 'Aktif') === 'Aktif';
                                        $isSelected = $jadwal->id_guru == $guru->id_guru;
                                    @endphp
                                    @if($isGuruAktif || $isSelected)
                                        <option value="{{ $guru->id_guru }}" {{ $isSelected ? 'selected' : '' }}>
                                            {{ $guru->user->nama ?? 'Akun User Belum Terhubung' }}{{ $guru->nip ? ' (' . $guru->nip . ')' : '' }}{{ !$isGuruAktif ? ' — [Akun Nonaktif]' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            @if($guruSaatIniNonaktif)
                                <small class="text-danger d-block mt-1" style="font-size: 0.76rem;">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Guru pengampu saat ini berstatus Nonaktif. Ganti dengan guru aktif atau ubah status jadwal ke Nonaktif.
                                </small>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Kelas</label>
                            <select name="id_kelas" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                @if(isset($data_kelas))
                                    @foreach($data_kelas as $kelas)
                                        <option value="{{ $kelas->id_kelas }}" {{ ($jadwal->id_kelas == $kelas->id_kelas) ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})
                                        </option>
                                    @endforeach
                                @else
                                    <option value="{{ $jadwal->id_kelas }}" selected>{{ $jadwal->kelas->nama_kelas ?? 'Kelas Sekarang' }}</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mata Pelajaran</label>
                            <input type="text" name="mata_pelajaran" class="form-control" value="{{ old('mata_pelajaran', $jadwal->mata_pelajaran) }}" placeholder="Contoh: Matematika" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Hari</label>
                            <select name="hari" class="form-select" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                    <option value="{{ $hari }}" {{ $jadwal->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Ruang (Opsional)</label>
                            <input type="text" name="ruang" class="form-control" value="{{ old('ruang', $jadwal->ruang) }}" placeholder="Contoh: Ruang 101">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Jadwal</label>
                            <select name="status_jadwal" class="form-select" required>
                                <option value="Aktif" {{ ($jadwal->status_jadwal ?? 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ ($jadwal->status_jadwal ?? '') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<!-- ==================== MODAL TAMBAH JADWAL BARU ==================== -->
<div class="modal fade" id="modalTambahJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="/tu/tambah-jadwal" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa-solid fa-calendar-plus text-primary me-2"></i> Form Tambah Jadwal Mengajar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-start">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilih Guru</label>
                        <select name="id_guru" class="form-select" required>
                            <option value="">-- Pilih Guru Mengajar --</option>
                            @if(isset($data_guru))
                                @foreach($data_guru as $guru)
                                    @if(($guru->user->status ?? 'Aktif') === 'Aktif')
                                        <option value="{{ $guru->id_guru }}" {{ old('id_guru') == $guru->id_guru ? 'selected' : '' }}>
                                            {{ $guru->user->nama ?? 'Akun User Belum Terhubung' }} {{ $guru->nip ? '(' . $guru->nip . ')' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilih Kelas</label>
                        <select name="id_kelas" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            @if(isset($data_kelas))
                                @foreach($data_kelas as $kelas)
                                    <option value="{{ $kelas->id_kelas }}" {{ old('id_kelas') == $kelas->id_kelas ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mata Pelajaran</label>
                        <input type="text" name="mata_pelajaran" class="form-control" value="{{ old('mata_pelajaran') }}" placeholder="Contoh: Matematika" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hari</label>
                        <select name="hari" class="form-select" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                <option value="{{ $hari }}" {{ old('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ruang (Opsional)</label>
                        <input type="text" name="ruang" class="form-control" value="{{ old('ruang') }}" placeholder="Contoh: Ruang 101">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Jadwal</label>
                        <select name="status_jadwal" class="form-select" required>
                            <option value="Aktif" {{ old('status_jadwal', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status_jadwal') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light px-4">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-bold px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection