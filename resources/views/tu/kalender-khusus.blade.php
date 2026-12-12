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

    <!-- Notifikasi Error Validasi -->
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
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Kalender Akademik &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Kalender Khusus &amp; Hari Libur</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Atur hari libur nasional, ujian, rapat guru, atau kegiatan khusus yang menonaktifkan KBM reguler
                </p>
            </div>
            <div class="flex-shrink-0">
                <span class="badge bg-light-primary text-primary px-3 py-2" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-calendar-days me-1"></i> Total {{ $data_kalender->count() }} Agenda
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- ==================== KIRI: FORM TAMBAH AGENDA ==================== -->
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-calendar-plus text-primary me-2"></i> Tambah Agenda Khusus
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-light-info color-info py-2 px-3 mb-4" role="alert" style="font-size: 0.84rem; line-height: 1.5;">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Pada rentang tanggal yang terdaftar di sini, akses input presensi kelas oleh Sekretaris akan otomatis ditutup.
                    </div>

                    <form action="/tu/kalender-khusus" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kegiatan / Agenda</label>
                            <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan') }}" placeholder="Contoh: Libur Semester Ganjil / PAS" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Agenda</label>
                            <select name="jenis" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Libur Nasional" {{ old('jenis') == 'Libur Nasional' ? 'selected' : '' }}>Libur Nasional</option>
                                <option value="Libur Semester" {{ old('jenis') == 'Libur Semester' ? 'selected' : '' }}>Libur Semester</option>
                                <option value="Ujian Sekolah / PAS / PAT" {{ old('jenis') == 'Ujian Sekolah / PAS / PAT' ? 'selected' : '' }}>Ujian Sekolah / PAS / PAT</option>
                                <option value="Rapat Dewan Guru" {{ old('jenis') == 'Rapat Dewan Guru' ? 'selected' : '' }}>Rapat Dewan Guru</option>
                                <option value="Kegiatan Sekolah" {{ old('jenis') == 'Kegiatan Sekolah' ? 'selected' : '' }}>Kegiatan Sekolah</option>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                            <textarea name="keterangan" rows="3" class="form-control" placeholder="Catatan tambahan mengenai agenda ini...">{{ old('keterangan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Agenda
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==================== KANAN: DAFTAR KALENDER KHUSUS ==================== -->
        <div class="col-lg-8">
            <div class="card mb-0">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-calendar-days text-primary me-2"></i> Daftar Agenda Kalender Khusus
                    </h5>
                    <span class="badge bg-light-primary text-primary">
                        {{ $data_kalender->count() }} Agenda
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="6%">No</th>
                                    <th class="py-3">Rentang Tanggal</th>
                                    <th class="py-3">Nama Kegiatan</th>
                                    <th class="py-3">Jenis</th>
                                    <th class="py-3">Keterangan</th>
                                    <th class="py-3 text-center px-4" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data_kalender as $index => $item)
                                    @php
                                        $idKalender = $item->id_kalender ?? $item->id;
                                        $tglMulai = $item->tanggal_mulai ?? $item->tanggal;
                                        $tglSelesai = $item->tanggal_selesai ?? $tglMulai;
                                        $judul = $item->nama_kegiatan ?? $item->keterangan ?? 'Agenda Khusus';
                                        $hariIni = date('Y-m-d');
                                        $sedangBerlangsung = ($tglMulai <= $hariIni && $tglSelesai >= $hariIni);
                                    @endphp
                                    <tr>
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">
                                                {{ \Carbon\Carbon::parse($tglMulai)->format('d M Y') }}
                                                @if($tglSelesai !== $tglMulai)
                                                    <span class="text-muted fw-normal">s/d</span>
                                                    {{ \Carbon\Carbon::parse($tglSelesai)->format('d M Y') }}
                                                @endif
                                            </div>
                                            @if($sedangBerlangsung)
                                                <span class="badge bg-light-danger text-danger mt-1" style="font-size: 0.72rem;">
                                                    Sedang Berlangsung
                                                </span>
                                            @endif
                                        </td>
                                        <td class="fw-semibold text-dark">{{ $judul }}</td>
                                        <td>
                                            <span class="badge bg-light-info text-info px-2 py-1" style="font-size: 0.78rem;">
                                                {{ $item->jenis ?? 'Khusus' }}
                                            </span>
                                        </td>
                                        <td class="text-muted">{{ $item->keterangan ?: '-' }}</td>
                                        <td class="text-center px-4">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Agenda" data-bs-toggle="modal" data-bs-target="#modalEditKalender{{ $idKalender }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>

                                                <form action="/tu/kalender-khusus/{{ $idKalender }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus agenda {{ $judul }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Agenda">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="py-3">
                                                <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                                <p class="mb-0 fw-medium">Belum ada agenda kalender khusus yang terdaftar.</p>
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
    </div>
</div>

<!-- ==================== MODAL EDIT KALENDER KHUSUS ==================== -->
@foreach($data_kalender as $item)
    @php
        $idKalender = $item->id_kalender ?? $item->id;
        $tglMulai = $item->tanggal_mulai ?? $item->tanggal;
        $tglSelesai = $item->tanggal_selesai ?? $tglMulai;
    @endphp
    <div class="modal fade" id="modalEditKalender{{ $idKalender }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Agenda Kalender Khusus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/kalender-khusus/{{ $idKalender }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kegiatan / Agenda</label>
                            <input type="text" name="nama_kegiatan" class="form-control" value="{{ $item->nama_kegiatan ?? $item->keterangan }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Agenda</label>
                            <select name="jenis" class="form-select" required>
                                @foreach(['Libur Nasional', 'Libur Semester', 'Ujian Sekolah / PAS / PAT', 'Rapat Dewan Guru', 'Kegiatan Sekolah'] as $jns)
                                    <option value="{{ $jns }}" {{ ($item->jenis ?? '') === $jns ? 'selected' : '' }}>{{ $jns }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tglMulai }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tglSelesai }}" required>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control">{{ $item->keterangan }}</textarea>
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
@endsection