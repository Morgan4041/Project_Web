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

    <!-- Notifikasi Error / Peringatan -->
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

    <!-- ==================== HEADER HALAMAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Portal Guru &bull; Klarifikasi Kehadiran
                </div>
                <h4 class="fw-bold text-dark mb-1">Pengajuan Sanggahan Kehadiran</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Ajukan koreksi status presensi disertai bukti pendukung (batas pengajuan maksimal <strong>{{ $batas_hari_sanggahan ?? 7 }} hari</strong> sejak tanggal mengajar)
                </p>
            </div>
            <div class="flex-shrink-0">
                <button type="button" class="btn btn-primary fw-semibold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalAjukanSanggahan">
                    <i class="fa-solid fa-plus me-1"></i> Ajukan Sanggahan
                </button>
            </div>
        </div>
    </div>

    <!-- ==================== TABEL RIWAYAT SANGGAHAN GURU ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Riwayat Sanggahan Saya
            </h5>
            <span class="badge bg-light-primary text-primary px-3 py-1">
                Total {{ $riwayat_sanggahan->count() }} Ajuan
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Waktu Ajuan</th>
                            <th class="py-3">Jadwal &amp; Pertemuan</th>
                            <th class="py-3">Perubahan Status</th>
                            <th class="py-3" width="24%">Alasan &amp; Bukti</th>
                            <th class="py-3 text-center">Status Validasi</th>
                            <th class="py-3 text-center px-4" width="12%">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat_sanggahan as $index => $sanggahan)
                            @php
                                $presensi = $sanggahan->presensiGuru;
                                $jadwal = $presensi?->pertemuan?->jadwal;
                                $nomorPertemuan = $presensi->nomor_pertemuan ?? null;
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
                                            <span class="badge bg-light-info text-info" style="font-size: 0.72rem;">
                                                {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                            </span>
                                            @if(!empty($nomorPertemuan))
                                                <span class="badge bg-light-primary text-primary" style="font-size: 0.72rem;">
                                                    Pertemuan {{ $nomorPertemuan }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-muted mt-1" style="font-size: 0.8rem;">
                                            <i class="fa-regular fa-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge bg-light-secondary text-secondary" style="font-size: 0.74rem;">
                                            {{ $sanggahan->status_sebelumnya ?? '-' }}
                                        </span>
                                        <i class="fa-solid fa-arrow-right text-muted" style="font-size: 0.7rem;"></i>
                                        <span class="badge bg-light-primary text-primary" style="font-size: 0.74rem;">
                                            {{ $sanggahan->status_diajukan ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="text-secondary" style="font-size: 0.85rem; line-height: 1.5;">
                                    <div class="mb-1">{{ $sanggahan->alasan }}</div>
                                    @if($fileBukti)
                                        @if($isPdf)
                                            <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.74rem;">
                                                <i class="fa-solid fa-file-pdf me-1"></i> Bukti PDF
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.74rem;" data-bs-toggle="modal" data-bs-target="#modalBuktiGuru{{ $sanggahan->id_sanggahan }}">
                                                <i class="fa-regular fa-image me-1"></i> Lihat Foto
                                            </button>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($sanggahan->status === 'Disetujui')
                                        <span class="badge bg-light-success text-success px-3 py-1">
                                            <i class="fa-solid fa-circle-check me-1"></i> Disetujui
                                        </span>
                                    @elseif($sanggahan->status === 'Ditolak')
                                        <span class="badge bg-light-danger text-danger px-3 py-1">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="badge bg-light-warning text-warning px-3 py-1">
                                            <i class="fa-regular fa-clock me-1"></i> Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    <button type="button" class="btn btn-sm btn-light border text-secondary px-3" data-bs-toggle="modal" data-bs-target="#modalDetailGuru{{ $sanggahan->id_sanggahan }}">
                                        <i class="fa-solid fa-eye me-1"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-hand-paper fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                    <p class="mb-0 fw-medium">Anda belum pernah mengajukan sanggahan kehadiran.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL FORM AJUKAN SANGGAHAN ==================== -->
<div class="modal fade" id="modalAjukanSanggahan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fa-solid fa-hand-paper text-primary me-2"></i> Form Pengajuan Sanggahan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/guru/sanggahan" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Rekaman Presensi yang Disanggah</label>
                        <select name="id_presensi_guru" class="form-select" required>
                            <option value="">-- Pilih Jadwal &amp; Tanggal Presensi --</option>
                            @foreach($daftar_presensi as $prs)
                                @php
                                    $jdw = $prs->pertemuan?->jadwal;
                                    $noPtm = $prs->nomor_pertemuan ? ' (Pertemuan ' . $prs->nomor_pertemuan . ')' : '';
                                @endphp
                                <option value="{{ $prs->id_presensi_guru }}" {{ old('id_presensi_guru') == $prs->id_presensi_guru ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::parse($prs->tanggal)->format('d M Y') }} &mdash;
                                    {{ $jdw->mata_pelajaran ?? 'Mapel' }} ({{ $jdw->kelas->nama_kelas ?? '-' }}){{ $noPtm }}
                                    [Status Saat Ini: {{ $prs->status }}]
                                </option>
                            @endforeach
                        </select>
                        @if($daftar_presensi->isEmpty())
                            <small class="text-danger">Belum ada rekaman presensi atas nama Anda yang dapat disanggah.</small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Kehadiran yang Diajukan</label>
                        <select name="status_diajukan" class="form-select" required>
                            <option value="">-- Pilih Status Seharusnya --</option>
                            @foreach(['Hadir', 'Mengajar', 'Izin', 'Sakit', 'Dinas Luar', 'Memberi Tugas', 'Diganti Guru Lain'] as $stOption)
                                <option value="{{ $stOption }}" {{ old('status_diajukan') === $stOption ? 'selected' : '' }}>{{ $stOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alasan Pengajuan Sanggahan</label>
                        <textarea name="alasan" rows="3" class="form-control" placeholder="Jelaskan kronologi atau alasan koreksi status kehadiran..." required>{{ old('alasan') }}</textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Upload Bukti Pendukung <span class="text-danger">*</span></label>
                        <input type="file" name="bukti_pendukung" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                        <small class="text-muted">Format: JPG, JPEG, PNG, atau PDF (Maksimal 5 MB). Contoh: surat tugas, surat keterangan dokter, atau foto kegiatan.</small>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4" {{ $daftar_presensi->isEmpty() ? 'disabled' : '' }}>
                        <i class="fa-solid fa-paper-plane me-1"></i> Kirim Sanggahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== MODAL DETAIL & BUKTI FOTO ==================== -->
@foreach($riwayat_sanggahan as $sanggahan)
    @php
        $presensi = $sanggahan->presensiGuru;
        $jadwal = $presensi?->pertemuan?->jadwal;
        $nomorPertemuan = $presensi->nomor_pertemuan ?? null;
        $fileBukti = $sanggahan->bukti_pendukung;
        $isPdf = $fileBukti && str_ends_with(strtolower($fileBukti), '.pdf');
    @endphp

    @if($fileBukti && !$isPdf)
        <div class="modal fade" id="modalBuktiGuru{{ $sanggahan->id_sanggahan }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom py-3 px-4">
                        <h6 class="modal-title fw-bold text-dark">
                            <i class="fa-regular fa-image text-primary me-2"></i> Lampiran Bukti Sanggahan
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center p-3 bg-light">
                        <img src="{{ asset('storage/' . $fileBukti) }}" alt="Bukti Sanggahan" class="img-fluid rounded shadow-sm" style="max-height: 70vh;">
                    </div>
                    <div class="modal-footer border-top bg-white px-4">
                        <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-up-right-from-square me-1"></i> Buka Ukuran Penuh
                        </a>
                        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="modal fade" id="modalDetailGuru{{ $sanggahan->id_sanggahan }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i> Detail Pengajuan Sanggahan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="p-3 rounded-3 mb-3 bg-light border">
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <div class="small text-muted">Jadwal Mengajar</div>
                                <div class="fw-bold text-dark">
                                    {{ $jadwal->mata_pelajaran ?? '-' }} ({{ $jadwal->kelas->nama_kelas ?? '-' }})
                                    @if(!empty($nomorPertemuan))
                                        <span class="badge bg-light-primary text-primary ms-1">Pertemuan {{ $nomorPertemuan }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="small text-muted">Tanggal Presensi</div>
                                <div class="fw-medium text-dark">
                                    {{ $presensi ? \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') : '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="small text-muted mb-1">Perubahan yang Diajukan</div>
                        <div class="mb-2">
                            <span class="badge bg-light-secondary text-secondary">{{ $sanggahan->status_sebelumnya ?? '-' }}</span>
                            <i class="fa-solid fa-arrow-right mx-1 text-muted"></i>
                            <span class="badge bg-light-primary text-primary">{{ $sanggahan->status_diajukan ?? '-' }}</span>
                        </div>

                        <div class="small text-muted mb-1">Alasan Anda</div>
                        <div class="text-dark small">{{ $sanggahan->alasan }}</div>
                    </div>

                    <div class="row g-2 small">
                        <div class="col-md-4">
                            <span class="text-muted d-block">Status Keputusan</span>
                            @if($sanggahan->status === 'Disetujui')
                                <span class="badge bg-light-success text-success mt-1">Disetujui</span>
                            @elseif($sanggahan->status === 'Ditolak')
                                <span class="badge bg-light-danger text-danger mt-1">Ditolak</span>
                            @else
                                <span class="badge bg-light-warning text-warning mt-1">Menunggu Validasi Kepsek</span>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted d-block">Divalidasi Oleh</span>
                            <strong class="text-dark">{{ $sanggahan->kepsekValidator->nama ?? '-' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted d-block">Waktu Validasi</span>
                            <strong class="text-dark">{{ $sanggahan->waktu_validasi ? \Carbon\Carbon::parse($sanggahan->waktu_validasi)->format('d M Y H:i') . ' WIB' : '-' }}</strong>
                        </div>
                        <div class="col-12 mt-3 pt-2 border-top">
                            <span class="text-muted d-block mb-1">Catatan Kepala Sekolah</span>
                            <div class="text-dark">{{ $sanggahan->catatan_validasi ?? 'Belum ada catatan keputusan.' }}</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection