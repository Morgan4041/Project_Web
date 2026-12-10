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

<!-- Judul Halaman & Tombol Inisialisasi Variabel Inti -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Konfigurasi Sistem</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Kelola variabel pengaturan inti yang langsung memengaruhi aturan operasional aplikasi</p>
    </div>
    <form action="/tu/pengaturan" method="POST">
        @csrf
        <input type="hidden" name="aksi_cepat" value="seed_default">
        <button type="submit" class="btn btn-outline-primary fw-semibold">
            <i class="fa-solid fa-wand-magic-sparkles me-2"></i> Isi 5 Variabel Inti Otomatis
        </button>
    </form>
</div>

<div class="row g-4">
    <!-- ==================== KIRI: FORM TAMBAH / UPDATE KONFIGURASI ==================== -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-gear text-dark me-2"></i> Tambah Konfigurasi Baru
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="/tu/pengaturan" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kunci (Key)</label>
                        <input type="text" name="nama_key" class="form-control font-monospace" value="{{ old('nama_key') }}" placeholder="contoh: tahun_ajaran_aktif" required>
                        <small class="text-muted" style="font-size: 12px;">
                            <i class="fa-solid fa-circle-info me-1"></i> Gunakan huruf kecil & tanpa spasi (pakai <code>_</code>).
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nilai (Value)</label>
                        <input type="text" name="nilai" class="form-control" value="{{ old('nilai') }}" placeholder="Contoh: 2026/2027" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan Tambahan</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Penjelasan fungsi key ini...">{{ old('keterangan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 fw-bold py-2">
                        <i class="fa-solid fa-plus me-2"></i> Simpan Konfigurasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== KANAN: DAFTAR KONFIGURASI AKTIF ==================== -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                            <tr>
                                <th class="py-3 px-4" width="26%">Nama Key</th>
                                <th class="py-3" width="24%">Nilai (Value)</th>
                                <th class="py-3">Keterangan</th>
                                <th class="py-3 text-center" width="16%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data_pengaturan as $item)
                                @php
                                    $idItem  = $item->{$kolom['pk']};
                                    $keyName = $item->{$kolom['key']};
                                    $valName = $item->{$kolom['val']};
                                    $ketText = $kolom['ket'] ? ($item->{$kolom['ket']} ?? '-') : '-';
                                @endphp
                                <tr>
                                    <td class="px-4">
                                        <code class="fw-bold text-primary" style="font-size: 13px;">{{ $keyName }}</code>
                                    </td>
                                    <td>
                                        @if($keyName === 'mode_maintenance')
                                            @if(strtolower($valName) === 'aktif')
                                                <span class="badge bg-danger px-3 py-2">AKTIF (Terkunci)</span>
                                            @else
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">Nonaktif (Normal)</span>
                                            @endif
                                        @else
                                            <span class="fw-semibold text-dark">{{ $valName }}</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $ketText }}</td>
                                    <td class="text-center px-4">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-sm btn-light text-warning border shadow-sm" title="Edit Nilai" data-bs-toggle="modal" data-bs-target="#modalEditConfig{{ $idItem }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form action="/tu/pengaturan/{{ $idItem }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus variabel {{ $keyName }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger border shadow-sm" title="Hapus Variabel">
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
                                            <i class="fa-solid fa-gears fs-1 text-secondary mb-3 opacity-50"></i>
                                            <p class="mb-2 fw-medium">Belum ada variabel pengaturan sistem yang aktif.</p>
                                            <small>Klik tombol <strong>"Isi 5 Variabel Inti Otomatis"</strong> di pojok kanan atas untuk langsung mengaktifkan variabel bawaan.</small>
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

<!-- ==================== MODAL EDIT NILAI KONFIGURASI ==================== -->
@foreach($data_pengaturan as $item)
    @php
        $idItem  = $item->{$kolom['pk']};
        $keyName = $item->{$kolom['key']};
        $valName = $item->{$kolom['val']};
        $ketText = $kolom['ket'] ? ($item->{$kolom['ket']} ?? '') : '';
    @endphp
    <div class="modal fade" id="modalEditConfig{{ $idItem }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-sliders text-warning me-2"></i> Ubah Nilai: <code>{{ $keyName }}</code>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/pengaturan/{{ $idItem }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nilai (Value)</label>
                            @if($keyName === 'mode_maintenance')
                                <select name="nilai" class="form-select" required>
                                    <option value="nonaktif" {{ strtolower($valName) === 'nonaktif' ? 'selected' : '' }}>nonaktif (Sistem Berjalan Normal)</option>
                                    <option value="aktif" {{ strtolower($valName) === 'aktif' ? 'selected' : '' }}>aktif (Kunci Akses Non-TU)</option>
                                </select>
                            @elseif($keyName === 'jam_tutup_otomatis')
                                <input type="time" name="nilai" class="form-control" value="{{ $valName }}" required>
                            @else
                                <input type="text" name="nilai" class="form-control" value="{{ $valName }}" required>
                            @endif
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control">{{ $ketText }}</textarea>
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