@extends('layouts.app')

@section('content')

<!-- Notifikasi Berhasil -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background: #d1fae5; color: #065f46;">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Notifikasi Error Validasi -->
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Judul Halaman & Tombol Pemicu Modal Tambah -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Data Jadwal Mengajar</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Kelola jadwal guru, mata pelajaran, ruang, status keaktifan, serta riwayat pertemuan tiap minggu</p>
    </div>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
        <i class="fa-solid fa-plus me-2"></i> Tambah Jadwal
    </button>
</div>

<!-- KARTU TABEL DATA JADWAL -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Nama Guru</th>
                        <th class="py-3">Mata Pelajaran</th>
                        <th class="py-3">Kelas</th>
                        <th class="py-3">Hari & Jam</th>
                        <th class="py-3">Ruang</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center" width="18%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_jadwal as $index => $jadwal)
                        @php
                            $jumlahPertemuan = $jadwal->pertemuan->count();
                        @endphp
                        <tr>
                            <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <i class="fa-solid fa-chalkboard-user text-primary me-2"></i>
                                    {{ $jadwal->guru->user->nama ?? 'Guru Dihapus' }}
                                </div>
                                @if($jadwal->guru?->nip)
                                    <small class="text-muted">NIP: {{ $jadwal->guru->nip }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge" style="background: rgba(37, 99, 235, 0.1); color: #2563eb; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                    {{ $jadwal->mata_pelajaran }}
                                </span>
                                <div class="mt-1">
                                    <small class="text-muted" style="font-size: 11px;">
                                        <i class="fa-solid fa-list-check me-1"></i>{{ $jumlahPertemuan }} Pertemuan tercatat
                                    </small>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #0891b2; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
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
                            <td>
                                @if(($jadwal->status_jadwal ?? 'Aktif') === 'Aktif')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius: 6px;">Aktif</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2" style="border-radius: 6px;">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center px-4">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Tombol Riwayat Pertemuan -->
                                    <button type="button" class="btn btn-sm btn-light text-primary border shadow-sm" title="Riwayat Pertemuan ({{ $jumlahPertemuan }})" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalRiwayatPertemuan{{ $jadwal->id_jadwal }}">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button>

                                    <!-- Tombol Edit -->
                                    <button type="button" class="btn btn-sm btn-light text-warning border shadow-sm" title="Edit Jadwal" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalEditJadwal{{ $jadwal->id_jadwal }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    
                                    <!-- Tombol Hapus -->
                                    <form action="/tu/hapus-jadwal/{{ $jadwal->id_jadwal }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger border shadow-sm" title="Hapus Jadwal" style="border-radius: 6px;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50"></i>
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

<!-- ==================== MODAL RIWAYAT PERTEMUAN PER JADWAL ==================== -->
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
    @endphp

    <div class="modal fade" id="modalRiwayatPertemuan{{ $jadwal->id_jadwal }}" tabindex="-1" aria-hidden="true">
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

    <!-- ==================== MODAL EDIT JADWAL ==================== -->
    <div class="modal fade" id="modalEditJadwal{{ $jadwal->id_jadwal }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form action="/tu/edit-jadwal/{{ $jadwal->id_jadwal }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                @csrf
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Jadwal Mengajar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Guru</label>
                            <select name="id_guru" class="form-select" required>
                                <option value="">-- Pilih Guru Mengajar --</option>
                                @foreach($data_guru as $guru)
                                    <option value="{{ $guru->id_guru }}" {{ $jadwal->id_guru == $guru->id_guru ? 'selected' : '' }}>
                                        {{ $guru->user->nama ?? 'Akun User Belum Terhubung' }} {{ $guru->nip ? '(' . $guru->nip . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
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
                <div class="modal-footer border-top bg-light">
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
        <form action="/tu/tambah-jadwal" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            @csrf
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-calendar-plus text-primary me-2"></i> Form Tambah Jadwal Mengajar</h5>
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
                                    <option value="{{ $guru->id_guru }}">
                                        {{ $guru->user->nama ?? 'Akun User Belum Terhubung' }} {{ $guru->nip ? '(' . $guru->nip . ')' : '' }}
                                    </option>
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
                                    <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mata Pelajaran</label>
                        <input type="text" name="mata_pelajaran" class="form-control" placeholder="Contoh: Matematika" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Hari</label>
                        <select name="hari" class="form-select" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                <option value="{{ $hari }}">{{ $hari }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ruang (Opsional)</label>
                        <input type="text" name="ruang" class="form-control" placeholder="Contoh: Ruang 101">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Jadwal</label>
                        <select name="status_jadwal" class="form-select" required>
                            <option value="Aktif" selected>Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-bold px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

@endsection