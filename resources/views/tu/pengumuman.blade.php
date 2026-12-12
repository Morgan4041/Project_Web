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
                    Pengaturan Sistem &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Manajemen Pengumuman Sekolah</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Terbitkan informasi resmi yang otomatis tampil di halaman dashboard seluruh pengguna sesuai masa tayang
                </p>
            </div>
            <span class="badge bg-light-primary text-primary px-3 py-2" style="font-size: 0.82rem;">
                <i class="fa-solid fa-bullhorn me-1"></i> Total {{ count($data_pengumuman) }} Pengumuman
            </span>
        </div>
    </div>

    <div class="row g-4">
        <!-- ==================== KIRI: FORM BUAT PENGUMUMAN BARU ==================== -->
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-bullhorn text-primary me-2"></i> Buat Pengumuman Baru
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="/tu/pengumuman" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Pengumuman</label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Contoh: Jadwal Penilaian Akhir Semester" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Mulai Tayang</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Selesai Tayang</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', date('Y-m-d', strtotime('+7 days'))) }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Isi Pengumuman</label>
                            <textarea name="isi" rows="5" class="form-control" placeholder="Tulis rincian informasi pengumuman di sini..." required>{{ old('isi') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold w-100">
                            <i class="fa-solid fa-paper-plane me-1"></i> Terbitkan Pengumuman
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==================== KANAN: DAFTAR PENGUMUMAN ==================== -->
        <div class="col-lg-8">
            <div class="card mb-0">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-list-ul text-primary me-2"></i> Daftar Pengumuman Terbit
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="5%">No</th>
                                    <th class="py-3">Judul &amp; Isi Pengumuman</th>
                                    <th class="py-3" width="23%">Masa Tayang</th>
                                    <th class="py-3 text-center" width="14%">Status</th>
                                    <th class="py-3 text-center px-4" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $hariIni = \Carbon\Carbon::now('Asia/Jakarta')->toDateString(); @endphp
                                @forelse($data_pengumuman as $index => $item)
                                    @php
                                        $mulai = $item->tanggal_mulai;
                                        $selesai = $item->tanggal_selesai;
                                        if ($mulai && $hariIni < $mulai) {
                                            $statusLabel = 'Terjadwal';
                                            $badgeClass = 'bg-light-info text-info';
                                        } elseif ($selesai && $hariIni > $selesai) {
                                            $statusLabel = 'Berakhir';
                                            $badgeClass = 'bg-light-secondary text-secondary';
                                        } else {
                                            $statusLabel = 'Aktif Tayang';
                                            $badgeClass = 'bg-light-success text-success';
                                        }
                                    @endphp
                                    <tr>
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark mb-1">{{ $item->judul }}</div>
                                            <div class="text-secondary small" style="line-height: 1.45;">
                                                {{ \Illuminate\Support\Str::limit($item->isi, 120) }}
                                            </div>
                                            <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                                                <i class="fa-regular fa-user me-1"></i> {{ $item->pembuat->nama ?? 'Tata Usaha' }}
                                            </small>
                                        </td>
                                        <td style="font-size: 0.82rem;">
                                            <div class="fw-medium text-dark">
                                                {{ $mulai ? \Carbon\Carbon::parse($mulai)->format('d M Y') : '-' }}
                                            </div>
                                            <small class="text-muted">
                                                s/d {{ $selesai ? \Carbon\Carbon::parse($selesai)->format('d M Y') : '-' }}
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $badgeClass }} px-2 py-1">{{ $statusLabel }}</span>
                                        </td>
                                        <td class="text-center px-4">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditPengumuman{{ $item->id_pengumuman }}" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form action="/tu/pengumuman/{{ $item->id_pengumuman }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-bullhorn fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                            <p class="mb-0 fw-medium">Belum ada pengumuman yang diterbitkan.</p>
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

<!-- ==================== MODAL EDIT PENGUMUMAN ==================== -->
@foreach($data_pengumuman as $item)
    <div class="modal fade" id="modalEditPengumuman{{ $item->id_pengumuman }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-primary me-2"></i> Edit Pengumuman
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/pengumuman/{{ $item->id_pengumuman }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Pengumuman</label>
                            <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Mulai Tayang</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $item->tanggal_mulai }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Selesai Tayang</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $item->tanggal_selesai }}" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Isi Pengumuman</label>
                            <textarea name="isi" rows="5" class="form-control" required>{{ $item->isi }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light px-4">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="fa-solid fa-check me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection