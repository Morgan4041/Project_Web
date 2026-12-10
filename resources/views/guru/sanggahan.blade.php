@extends('layouts.app')

@section('content')

<!-- Notifikasi Berhasil -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background: #d1fae5; color: #065f46;">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Notifikasi Error Bisnis (Batas Hari / Sanggahan Ganda) -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background: #fee2e2; color: #991b1b;">
        <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Notifikasi Error Validasi Input -->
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

<!-- Judul Halaman & Tombol Ajukan Sanggahan -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Sanggahan Kehadiran Guru</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Ajukan sanggahan disertai bukti pendukung jika terdapat ketidaksesuaian catatan presensi pertemuan mengajar Anda</p>
    </div>
    <button type="button" class="btn btn-primary d-inline-flex align-items-center fw-semibold px-3 py-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#modalTambahSanggahan">
        <i class="fa-solid fa-hand-paper me-2"></i> Ajukan Sanggahan
    </button>
</div>

<!-- KARTU TABEL RIWAYAT SANGGAHAN -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="text-uppercase text-muted" style="background: linear-gradient(90deg, #f8fafc, #f1f5f9); font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Waktu Pengajuan</th>
                        <th class="py-3">Data Presensi Terkait</th>
                        <th class="py-3">Perubahan Status</th>
                        <th class="py-3" width="24%">Alasan & Bukti</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3">Catatan Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat_sanggahan as $index => $sanggahan)
                        @php
                            $presensi = $sanggahan->presensiGuru;
                            $jadwal = $presensi?->pertemuan?->jadwal;
                            $fileBukti = $sanggahan->bukti_pendukung;
                            $isPdf = $fileBukti && str_ends_with(strtolower($fileBukti), '.pdf');
                        @endphp
                        <tr>
                            <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-medium text-dark">
                                    {{ \Carbon\Carbon::parse($sanggahan->waktu_ajuan)->format('d M Y') }}
                                </div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($sanggahan->waktu_ajuan)->format('H:i') }} WIB
                                </small>
                            </td>
                            <td>
                                @if($presensi)
                                    <div class="fw-bold text-dark d-flex flex-wrap align-items-center gap-1">
                                        <span>{{ $jadwal->mata_pelajaran ?? 'Mata Pelajaran' }}</span>
                                        <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #0891b2;">
                                            {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                        </span>
                                        @if(!empty($presensi->nomor_pertemuan))
                                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                                Pertemuan {{ $presensi->nomor_pertemuan }}
                                            </span>
                                        @endif
                                    </div>
                                    <small class="text-muted d-block mt-1">
                                        <i class="fa-regular fa-calendar me-1"></i>
                                        Tanggal Presensi: {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                                    </small>
                                @else
                                    <span class="text-muted fst-italic">Data presensi tidak ditemukan</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                        {{ $sanggahan->status_sebelumnya ?? '-' }}
                                    </span>
                                    <i class="fa-solid fa-arrow-right text-muted" style="font-size: 11px;"></i>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        {{ $sanggahan->status_diajukan ?? '-' }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-secondary" style="line-height: 1.5;">
                                <div class="mb-2">{{ $sanggahan->alasan }}</div>
                                @if($fileBukti)
                                    @if($isPdf)
                                        <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 12px; border-radius: 6px;">
                                            <i class="fa-solid fa-file-pdf me-1"></i> Lihat Bukti (PDF)
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 12px; border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalBuktiGuru{{ $sanggahan->id_sanggahan }}">
                                            <i class="fa-regular fa-image me-1"></i> Lihat Bukti Foto
                                        </button>
                                    @endif
                                @else
                                    <small class="text-muted fst-italic">Tidak ada lampiran</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($sanggahan->status === 'Disetujui')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-circle-check me-1"></i> Disetujui
                                    </span>
                                @elseif($sanggahan->status === 'Ditolak')
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-circle-xmark me-1"></i> Ditolak
                                    </span>
                                @else
                                    <span class="badge px-3 py-2" style="background: rgba(245, 158, 11, 0.15); color: #b45309; border-radius: 6px;">
                                        <i class="fa-regular fa-clock me-1"></i> Diajukan
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($sanggahan->catatan_validasi)
                                    <div class="text-dark" style="font-size: 13px;">{{ $sanggahan->catatan_validasi }}</div>
                                    @if($sanggahan->kepsekValidator)
                                        <small class="text-muted">Oleh: {{ $sanggahan->kepsekValidator->nama }}</small>
                                    @endif
                                @else
                                    <span class="text-muted fst-italic">Menunggu validasi Kepsek</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="py-3">
                                    <i class="fa-solid fa-scale-balanced fs-1 text-secondary mb-3 opacity-50"></i>
                                    <p class="mb-0 fw-medium">Belum ada riwayat pengajuan sanggahan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==================== MODAL PREVIEW BUKTI FOTO ==================== -->
@foreach($riwayat_sanggahan as $sanggahan)
    @if($sanggahan->bukti_pendukung && !str_ends_with(strtolower($sanggahan->bukti_pendukung), '.pdf'))
        <div class="modal fade" id="modalBuktiGuru{{ $sanggahan->id_sanggahan }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                    <div class="modal-header border-bottom py-3">
                        <h6 class="modal-title fw-bold text-dark">
                            <i class="fa-regular fa-image text-primary me-2"></i> Lampiran Bukti Sanggahan
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center p-3 bg-light">
                        <img src="{{ asset('storage/' . $sanggahan->bukti_pendukung) }}" alt="Bukti Sanggahan" class="img-fluid rounded shadow-sm" style="max-height: 70vh;">
                    </div>
                    <div class="modal-footer border-top bg-white">
                        <a href="{{ asset('storage/' . $sanggahan->bukti_pendukung) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-up-right-from-square me-1"></i> Buka Ukuran Penuh
                        </a>
                        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<!-- ==================== MODAL AJUKAN SANGGAHAN ==================== -->
<div class="modal fade" id="modalTambahSanggahan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa-solid fa-hand-paper text-primary me-2"></i> Form Pengajuan Sanggahan Presensi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/guru/sanggahan" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 text-start">
                    @if(($batas_hari_sanggahan ?? 0) > 0)
                        <div class="alert alert-info border-0 py-2 px-3 mb-3 small" style="background: rgba(14, 165, 233, 0.1); color: #0369a1; border-radius: 8px;">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Pengajuan sanggahan hanya berlaku maksimal <strong>{{ $batas_hari_sanggahan }} hari</strong> sejak tanggal pertemuan berlangsung.
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Catatan Presensi yang Disanggah</label>
                        <select name="id_presensi_guru" class="form-select" required>
                            <option value="">-- Pilih Riwayat Presensi --</option>
                            @foreach($daftar_presensi as $item)
                                @php
                                    $jdw = $item->pertemuan?->jadwal;
                                    $infoPertemuan = !empty($item->nomor_pertemuan) ? ' • Pertemuan ' . $item->nomor_pertemuan : '';
                                @endphp
                                <option value="{{ $item->id_presensi_guru }}" {{ old('id_presensi_guru') == $item->id_presensi_guru ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }} —
                                    {{ $jdw->mata_pelajaran ?? '-' }} ({{ $jdw->kelas->nama_kelas ?? '-' }}){{ $infoPertemuan }} —
                                    Status: {{ $item->status }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hanya catatan presensi yang sudah diinput oleh Sekretaris/TU yang muncul di daftar ini.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Kehadiran yang Seharusnya (Diajukan)</label>
                        <select name="status_diajukan" id="selectStatusDiajukan" class="form-select" required>
                            <option value="">-- Pilih Status yang Diajukan --</option>
                            @foreach(['Mengajar', 'Hadir', 'Izin', 'Sakit', 'Dinas Luar', 'Memberi Tugas', 'Diganti Guru Lain'] as $opsiStatus)
                                <option value="{{ $opsiStatus }}" {{ old('status_diajukan') === $opsiStatus ? 'selected' : '' }}>
                                    {{ $opsiStatus }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Unggah Bukti Pendukung <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="bukti_pendukung" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                        <small id="panduanBukti" class="text-primary d-block mt-1 fw-medium">
                            <i class="fa-solid fa-paperclip me-1"></i> Format: JPG, PNG, atau PDF (Maks. 5 MB).
                        </small>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Alasan Sanggahan</label>
                        <textarea name="alasan" rows="3" class="form-control" placeholder="Jelaskan kronologi atau alasan pengajuan perbaikan status kehadiran Anda..." required>{{ old('alasan') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        <i class="fa-solid fa-paper-plane me-1"></i> Kirim Sanggahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ==================== END MODAL AJUKAN SANGGAHAN ==================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectStatus = document.getElementById('selectStatusDiajukan');
    const panduanBukti = document.getElementById('panduanBukti');

    const contohBukti = {
        'Mengajar': 'Saran bukti: Foto saat mengajar di kelas, foto papan tulis/materi, atau screenshot konfirmasi ketua kelas (JPG/PNG/PDF, maks. 5 MB).',
        'Hadir': 'Saran bukti: Foto kehadiran di kelas/sekolah atau screenshot koordinasi dengan pihak kelas (JPG/PNG/PDF, maks. 5 MB).',
        'Sakit': 'Saran bukti: Foto surat keterangan sakit dari dokter/puskesmas atau resep obat (JPG/PNG/PDF, maks. 5 MB).',
        'Dinas Luar': 'Saran bukti: Foto atau dokumen PDF surat tugas resmi / undangan kegiatan dinas (JPG/PNG/PDF, maks. 5 MB).',
        'Izin': 'Saran bukti: Foto surat izin resmi atau bukti keperluan mendesak (JPG/PNG/PDF, maks. 5 MB).',
        'Memberi Tugas': 'Saran bukti: Screenshot instruksi tugas yang dikirim ke grup/perwakilan kelas (JPG/PNG/PDF, maks. 5 MB).',
        'Diganti Guru Lain': 'Saran bukti: Screenshot konfirmasi kesediaan guru pengganti atau koordinasi dengan TU/kelas (JPG/PNG/PDF, maks. 5 MB).'
    };

    if (selectStatus && panduanBukti) {
        selectStatus.addEventListener('change', function () {
            const teks = contohBukti[this.value] || 'Format: JPG, PNG, atau PDF (Maks. 5 MB).';
            panduanBukti.innerHTML = '<i class="fa-solid fa-paperclip me-1"></i> ' + teks;
        });
    }
});
</script>

@endsection