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
                <h4 class="fw-bold text-dark mb-1">Konfigurasi Sistem</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Kelola variabel pengaturan inti yang langsung memengaruhi aturan operasional aplikasi
                </p>
            </div>
            <form action="/tu/pengaturan" method="POST" class="flex-shrink-0">
                @csrf
                <input type="hidden" name="aksi_cepat" value="seed_default">
                <button type="submit" class="btn btn-outline-primary fw-semibold px-3 py-2">
                    <i class="fa-solid fa-wand-magic-sparkles me-2"></i> Isi 5 Variabel Inti Otomatis
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <!-- ==================== KIRI: FORM TAMBAH / UPDATE KONFIGURASI ==================== -->
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-gear text-primary me-2"></i> Tambah Konfigurasi Baru
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="/tu/pengaturan" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kunci (Key)</label>
                            <input type="text" id="inputNamaKey" name="nama_key" class="form-control font-monospace" value="{{ old('nama_key') }}" placeholder="contoh: tahun_ajaran_aktif" required>
                            <small class="text-muted" style="font-size: 0.76rem;">
                                <i class="fa-solid fa-circle-info me-1"></i> Gunakan huruf kecil &amp; tanpa spasi (pakai <code>_</code>).
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nilai (Value)</label>
                            <input type="text" id="inputNilaiConfig" name="nilai" class="form-control" value="{{ old('nilai') }}" placeholder="Contoh: 2026/2027" required>
                            <small id="hintNilaiConfig" class="text-muted d-none mt-1" style="font-size: 0.76rem;"></small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Keterangan Tambahan</label>
                            <textarea name="keterangan" rows="3" class="form-control" placeholder="Penjelasan fungsi key ini...">{{ old('keterangan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="fa-solid fa-plus me-2"></i> Simpan Konfigurasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==================== KANAN: DAFTAR KONFIGURASI AKTIF ==================== -->
        <div class="col-lg-8">
            <div class="card mb-0">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-sliders text-primary me-2"></i> Daftar Variabel Aktif
                    </h5>
                    <span class="badge bg-light-primary text-primary">
                        {{ count($data_pengaturan) }} Variabel
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="26%">Nama Key</th>
                                    <th class="py-3" width="24%">Nilai (Value)</th>
                                    <th class="py-3">Keterangan</th>
                                    <th class="py-3 text-center px-4" width="16%">Aksi</th>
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
                                            <code class="fw-bold text-primary" style="font-size: 0.84rem;">{{ $keyName }}</code>
                                        </td>
                                        <td>
                                            @if($keyName === 'mode_maintenance')
                                                @if(strtolower($valName) === 'aktif')
                                                    <span class="badge bg-light-danger text-danger px-3 py-1">AKTIF (Terkunci)</span>
                                                @else
                                                    <span class="badge bg-light-success text-success px-3 py-1">Nonaktif (Normal)</span>
                                                @endif
                                            @elseif($keyName === 'batas_hari_sanggahan')
                                                @php $hariSanggahan = max(0, (int) $valName); @endphp
                                                @if($hariSanggahan === 0)
                                                    <span class="badge bg-light-info text-info px-3 py-1">0 Hari (Tanpa Batas)</span>
                                                @else
                                                    <span class="fw-semibold text-dark">{{ $hariSanggahan }} Hari</span>
                                                @endif
                                            @else
                                                <span class="fw-semibold text-dark">{{ $valName }}</span>
                                            @endif
                                        </td>
                                        <td class="text-muted" style="font-size: 0.85rem;">{{ $ketText }}</td>
                                        <td class="text-center px-4">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Nilai" data-bs-toggle="modal" data-bs-target="#modalEditConfig{{ $idItem }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form action="/tu/pengaturan/{{ $idItem }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus variabel {{ $keyName }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Variabel">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <div class="py-3">
                                                <i class="fa-solid fa-gears fs-1 text-secondary mb-3 opacity-50 d-block"></i>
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
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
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
                            @elseif($keyName === 'batas_hari_sanggahan')
                                <input type="number" name="nilai" class="form-control" min="0" max="365" step="1" value="{{ max(0, (int) $valName) }}" required>
                                <small class="text-muted d-block mt-1" style="font-size: 0.76rem;">
                                    <i class="fa-solid fa-circle-info me-1"></i> Masukkan angka <strong>0</strong> jika pengajuan sanggahan tidak dibatasi hari, atau <strong>1–365</strong> hari dari tanggal presensi.
                                </small>
                            @else
                                <input type="text" name="nilai" class="form-control" value="{{ $valName }}" required>
                            @endif
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control">{{ $ketText }}</textarea>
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
    const inputKey = document.getElementById('inputNamaKey');
    const inputNilai = document.getElementById('inputNilaiConfig');
    const hintNilai = document.getElementById('hintNilaiConfig');

    if (!inputKey || !inputNilai || !hintNilai) return;

    function sesuaikanTipeInput() {
        const key = inputKey.value.trim().toLowerCase();

        inputNilai.removeAttribute('min');
        inputNilai.removeAttribute('max');
        inputNilai.removeAttribute('step');
        hintNilai.classList.add('d-none');
        hintNilai.textContent = '';

        if (key === 'batas_hari_sanggahan') {
            inputNilai.type = 'number';
            inputNilai.min = '0';
            inputNilai.max = '365';
            inputNilai.step = '1';
            inputNilai.placeholder = 'Contoh: 7 (minimal 0)';
            hintNilai.textContent = 'Isi 0 untuk tanpa batas hari, atau 1–365 hari dari tanggal presensi.';
            hintNilai.classList.remove('d-none');
        } else if (key === 'jam_tutup_otomatis') {
            inputNilai.type = 'time';
            hintNilai.textContent = 'Pilih jam tutup absen harian otomatis untuk Sekretaris.';
            hintNilai.classList.remove('d-none');
        } else if (key === 'mode_maintenance') {
            inputNilai.type = 'text';
            inputNilai.placeholder = 'aktif atau nonaktif';
            hintNilai.textContent = 'Hanya menerima nilai "aktif" atau "nonaktif".';
            hintNilai.classList.remove('d-none');
        } else {
            inputNilai.type = 'text';
            inputNilai.placeholder = 'Contoh: 2026/2027';
        }
    }

    inputKey.addEventListener('input', sesuaikanTipeInput);
    sesuaikanTipeInput();
});
</script>
@endsection