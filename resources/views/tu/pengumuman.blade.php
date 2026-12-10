@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background: #d1fae5; color: #065f46;">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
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

<!-- Judul Halaman -->
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Kelola Pengumuman</h4>
    <p class="text-muted mb-0" style="font-size: 14px;">Terbitkan informasi dan pemberitahuan terbaru yang langsung muncul di Dashboard pengguna</p>
</div>

<div class="row g-4">
    <!-- ==================== KIRI: FORM BUAT PENGUMUMAN BARU ==================== -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-bullhorn text-primary me-2"></i> Buat Pengumuman Baru
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="/tu/pengumuman" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Pengumuman</label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Contoh: Jadwal Input Nilai / Rapat Guru" required>
                    </div>

                    @if($kolom['target'])
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Target Penerima</label>
                            <select name="target_role" class="form-select">
                                <option value="Semua" {{ old('target_role') == 'Semua' ? 'selected' : '' }}>Semua Pengguna (Guru, Sekretaris, Kepsek)</option>
                                <option value="Guru" {{ old('target_role') == 'Guru' ? 'selected' : '' }}>Khusus Guru</option>
                                <option value="Sekretaris" {{ old('target_role') == 'Sekretaris' ? 'selected' : '' }}>Khusus Sekretaris Kelas</option>
                                <option value="Kepala Sekolah" {{ old('target_role') == 'Kepala Sekolah' ? 'selected' : '' }}>Khusus Kepala Sekolah</option>
                            </select>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Isi Pengumuman</label>
                        <textarea name="isi" rows="5" class="form-control" placeholder="Tulis rincian pengumuman yang akan ditampilkan di dashboard..." required>{{ old('isi') }}</textarea>
                    </div>

                    <input type="hidden" name="status" value="Aktif">

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                        <i class="fa-solid fa-paper-plane me-2"></i> Terbitkan Pengumuman
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== KANAN: DAFTAR PENGUMUMAN ==================== -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                            <tr>
                                <th class="py-3 px-4" width="6%">No</th>
                                <th class="py-3" width="22%">Tanggal Dibuat</th>
                                <th class="py-3">Judul & Isi Pengumuman</th>
                                <th class="py-3 text-center" width="14%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data_pengumuman as $index => $item)
                                @php
                                    $idItem   = $item->{$kolom['pk']};
                                    $judulVal = $item->{$kolom['judul']};
                                    $isiVal   = $item->{$kolom['isi']};
                                    $tglVal   = $kolom['tanggal'] ? $item->{$kolom['tanggal']} : null;
                                    $targetVal = $kolom['target'] ? ($item->{$kolom['target']} ?? 'Semua') : 'Semua';
                                    $statusVal = $kolom['status'] ? ($item->{$kolom['status']} ?? 'Aktif') : 'Aktif';
                                @endphp
                                <tr>
                                    <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">
                                            {{ $tglVal ? \Carbon\Carbon::parse($tglVal)->format('d M Y') : '-' }}
                                        </div>
                                        @if($tglVal)
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($tglVal)->format('H:i') }} WIB</small>
                                        @endif
                                        <div class="mt-1">
                                            @if($statusVal === 'Aktif')
                                                <span class="badge bg-success bg-opacity-10 text-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Nonaktif</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <span class="fw-bold text-dark">{{ $judulVal }}</span>
                                            <span class="badge" style="background: rgba(6, 182, 212, 0.14); color: #0891b2; font-size: 11px;">
                                                Target: {{ $targetVal }}
                                            </span>
                                        </div>
                                        <p class="text-muted mb-0 small" style="white-space: pre-line;">{{ $isiVal }}</p>
                                    </td>
                                    <td class="text-center px-4">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-sm btn-light text-warning border shadow-sm" title="Edit Pengumuman" data-bs-toggle="modal" data-bs-target="#modalEditPengumuman{{ $idItem }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>

                                            <form action="/tu/pengumuman/{{ $idItem }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pengumuman {{ $judulVal }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger border shadow-sm" title="Hapus Pengumuman">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <div class="py-4">
                                            <i class="fa-solid fa-bullhorn fs-1 text-secondary mb-3 opacity-50"></i>
                                            <p class="mb-0 fw-medium">Belum ada pengumuman yang diterbitkan.</p>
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

<!-- ==================== MODAL EDIT PENGUMUMAN ==================== -->
@foreach($data_pengumuman as $item)
    @php
        $idItem    = $item->{$kolom['pk']};
        $judulVal  = $item->{$kolom['judul']};
        $isiVal    = $item->{$kolom['isi']};
        $targetVal = $kolom['target'] ? ($item->{$kolom['target']} ?? 'Semua') : 'Semua';
        $statusVal = $kolom['status'] ? ($item->{$kolom['status']} ?? 'Aktif') : 'Aktif';
    @endphp
    <div class="modal fade" id="modalEditPengumuman{{ $idItem }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Pengumuman
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/pengumuman/{{ $idItem }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Pengumuman</label>
                            <input type="text" name="judul" class="form-control" value="{{ $judulVal }}" required>
                        </div>

                        @if($kolom['target'])
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Target Penerima</label>
                                <select name="target_role" class="form-select">
                                    @foreach(['Semua' => 'Semua Pengguna', 'Guru' => 'Khusus Guru', 'Sekretaris' => 'Khusus Sekretaris Kelas', 'Kepala Sekolah' => 'Khusus Kepala Sekolah'] as $val => $label)
                                        <option value="{{ $val }}" {{ $targetVal === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if($kolom['status'])
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Tampil</label>
                                <select name="status" class="form-select">
                                    <option value="Aktif" {{ $statusVal === 'Aktif' ? 'selected' : '' }}>Aktif (Tampil di Dashboard)</option>
                                    <option value="Nonaktif" {{ $statusVal === 'Nonaktif' ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                                </select>
                            </div>
                        @endif

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Isi Pengumuman</label>
                            <textarea name="isi" rows="5" class="form-control" required>{{ $isiVal }}</textarea>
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