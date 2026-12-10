@extends('layouts.app')

@section('content')

<!-- Notifikasi Berhasil -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background: #d1fae5; color: #065f46;">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Notifikasi Error -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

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

<!-- Judul Halaman & Tombol Input Manual -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Data Presensi Guru</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Pantau seluruh rekaman kehadiran guru dari sekretaris kelas maupun input manual Tata Usaha</p>
    </div>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahPresensi">
        <i class="fa-solid fa-plus me-2"></i> Input Presensi Manual
    </button>
</div>

<!-- Info Kalender Khusus / Kunci Presensi (Jika Ada) -->
@if($info_kalender)
    @php
        $tglKalender = $info_kalender->tanggal ?? $info_kalender->tanggal_mulai ?? now()->toDateString();
    @endphp
    <div class="alert border-0 shadow-sm rounded-3 mb-3 d-flex align-items-center" style="background: rgba(6, 182, 212, 0.12); color: #0e7490;">
        <i class="fa-solid fa-calendar-day fs-5 me-3"></i>
        <div>
            <strong>Agenda Kalender Khusus ({{ \Carbon\Carbon::parse($tglKalender)->format('d M Y') }}):</strong>
            {{ $info_kalender->nama_kegiatan ?? $info_kalender->keterangan ?? 'Hari Khusus / Libur' }}
            ({{ $info_kalender->jenis ?? 'Khusus' }})
        </div>
    </div>
@endif

@if($info_kunci && ($info_kunci->status ?? 'Terkunci') === 'Terkunci')
    <div class="alert border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" style="background: rgba(245, 158, 11, 0.14); color: #b45309;">
        <i class="fa-solid fa-lock fs-5 me-3"></i>
        <div>
            <strong>Presensi Tanggal {{ \Carbon\Carbon::parse($info_kunci->tanggal)->format('d M Y') }} Terkunci:</strong>
            Sekretaris kelas tidak dapat mengubah input pada tanggal ini, namun TU tetap dapat melakukan penyesuaian jika diperlukan.
        </div>
    </div>
@endif

<!-- KARTU FILTER PENCARIAN -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="/tu/presensi-guru" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold small text-muted mb-1">Filter Tanggal</label>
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

<!-- KARTU TABEL PRESENSI GURU -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-radius: 12px 12px 0 0;">
        <h6 class="fw-bold text-dark mb-0">
            <i class="fa-solid fa-clipboard-user text-primary me-2"></i> Daftar Rekaman Presensi Guru
        </h6>
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
            Total Ditampilkan: {{ $data_presensi->count() }} Rekaman
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Tanggal & Jam Lapor</th>
                        <th class="py-3">Guru Pengajar</th>
                        <th class="py-3">Kelas & Mata Pelajaran</th>
                        <th class="py-3 text-center">Status Kehadiran</th>
                        <th class="py-3">Penginput & Keterangan</th>
                        <th class="py-3 text-center" width="14%">Aksi</th>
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
                        <tr>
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
                                    <i class="fa-solid fa-chalkboard-user text-primary me-1"></i>
                                    {{ $presensi->guru->user->nama ?? 'Guru #' . $presensi->id_guru }}
                                </div>
                                @if($presensi->guru?->nip)
                                    <small class="text-muted">NIP: {{ $presensi->guru->nip }}</small>
                                @endif
                            </td>
                            <td>
                                @if($jadwal)
                                    <div class="fw-semibold text-dark">{{ $jadwal->mata_pelajaran }}</div>
                                    <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #0891b2;">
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
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ $status }}
                                    </span>
                                @elseif($isPeringatan)
                                    <span class="badge px-3 py-2" style="background: rgba(245, 158, 11, 0.15); color: #b45309; border-radius: 6px;">
                                        <i class="fa-solid fa-circle-info me-1"></i> {{ $status }}
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-circle-xmark me-1"></i> {{ $status }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="text-dark small">{{ $presensi->keterangan ?: '-' }}</div>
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
                                    <button type="button" class="btn btn-sm btn-light text-warning border shadow-sm" title="Edit Status Presensi" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalEditPresensi{{ $presensi->id_presensi_guru }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <!-- Tombol Hapus Presensi -->
                                    <form action="/tu/presensi-guru/hapus/{{ $presensi->id_presensi_guru }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus rekaman presensi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger border shadow-sm" title="Hapus Presensi" style="border-radius: 6px;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-clipboard-question fs-1 text-secondary mb-3 opacity-50"></i>
                                <p class="mb-0 fw-medium">Belum ada data presensi guru yang sesuai dengan filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==================== MODAL INPUT PRESENSI MANUAL (TU) ==================== -->
<div class="modal fade" id="modalTambahPresensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa-solid fa-clipboard-check text-primary me-2"></i> Input Presensi Guru Manual (TU)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/tu/presensi-guru/tambah" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Jadwal Mengajar</label>
                        <select name="id_jadwal" class="form-select" required>
                            <option value="">-- Pilih Jadwal (Hari | Kelas | Mapel | Guru) --</option>
                            @foreach($data_jadwal as $jdw)
                                <option value="{{ $jdw->id_jadwal }}">
                                    {{ $jdw->hari }} ({{ substr($jdw->jam_mulai, 0, 5) }}-{{ substr($jdw->jam_selesai, 0, 5) }}) —
                                    {{ $jdw->kelas->nama_kelas ?? '-' }} —
                                    {{ $jdw->mata_pelajaran }} —
                                    {{ $jdw->guru->user->nama ?? 'Guru #' . $jdw->id_guru }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Sistem otomatis menautkan pertemuan dan nama guru sesuai jadwal yang dipilih.</small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Pertemuan</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ $tanggal ?: date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Kehadiran</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Mengajar">Mengajar</option>
                                <option value="Hadir">Hadir</option>
                                <option value="Memberi Tugas">Memberi Tugas</option>
                                <option value="Meninggalkan Kelas">Meninggalkan Kelas</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Dinas Luar">Dinas Luar</option>
                                <option value="Diganti Guru Lain">Diganti Guru Lain</option>
                                <option value="Tanpa Keterangan">Tanpa Keterangan</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Contoh: Surat izin disampaikan langsung ke ruang TU / Sekretaris kelas sedang sakit..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">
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
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Status Presensi Guru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/presensi-guru/edit/{{ $presensi->id_presensi_guru }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="small text-muted">Guru & Jadwal</div>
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
                    <div class="modal-footer border-top bg-light">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection