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

    <!-- Notifikasi Error / Peringatan Bisnis -->
    @if(session('error'))
        <div class="alert alert-light-danger color-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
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

    @php
        $jumlahSedangDisanggah = isset($sanggahan_diajukan_map) ? $sanggahan_diajukan_map->count() : 0;
    @endphp

    <!-- ==================== HEADER HALAMAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Penanganan Harian &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Tindak Lanjut Ketidakhadiran Guru</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Tangani laporan guru yang tidak hadir atau meninggalkan kelas serta catat guru pengganti (inval)
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                @if($jumlahSedangDisanggah > 0)
                    <span class="badge bg-light-info text-info px-3 py-2" style="font-size: 0.82rem;">
                        <i class="fa-solid fa-scale-balanced me-1"></i> {{ $jumlahSedangDisanggah }} Sedang Disanggah
                    </span>
                @endif
                <span class="badge bg-light-warning text-warning px-3 py-2" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $presensi_perlu_tindakan->count() }} Laporan Perlu Tindakan
                </span>
            </div>
        </div>
    </div>

    <!-- ==================== TABEL 1: PRESENSI GURU YANG PERLU TINDAK LANJUT ==================== -->
    <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i> Daftar Presensi Perlu Penanganan TU
            </h5>
            <span class="badge bg-light-primary text-primary">
                {{ $presensi_perlu_tindakan->count() }} Laporan
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Kelas / Mapel</th>
                            <th class="py-3">Guru Jadwal</th>
                            <th class="py-3">Status Kehadiran</th>
                            <th class="py-3">Keterangan Laporan</th>
                            <th class="py-3 text-center px-4" width="16%">Aksi TU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($presensi_perlu_tindakan as $index => $presensi)
                            @php
                                $jadwal = $presensi->pertemuan?->jadwal;
                                $sudahDitangani = $daftar_tindak_lanjut->firstWhere('id_presensi_guru', $presensi->id_presensi_guru);
                                $sanggahanAktif = isset($sanggahan_diajukan_map) ? $sanggahan_diajukan_map->get($presensi->id_presensi_guru) : null;
                            @endphp
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-medium text-dark">
                                        {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                                    </div>
                                    <small class="text-muted">{{ $presensi->waktu_lapor }} WIB</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $jadwal->mata_pelajaran ?? '-' }}</div>
                                    <span class="badge bg-light-info text-info" style="font-size: 0.74rem;">
                                        {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-dark">
                                    {{ $presensi->guru->user->nama ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge bg-light-danger text-danger px-2 py-1">
                                        {{ $presensi->status }}
                                    </span>
                                    @if($sanggahanAktif)
                                        <div class="mt-1">
                                            <span class="badge bg-light-warning text-warning border border-warning border-opacity-25 px-2 py-1" style="font-size: 0.72rem;" title="Guru mengajukan koreksi status menjadi {{ $sanggahanAktif->status_diajukan }}">
                                                <i class="fa-solid fa-scale-balanced me-1"></i> Sedang Disanggah (&rarr; {{ $sanggahanAktif->status_diajukan }})
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-muted" style="font-size: 0.85rem;">
                                    {{ $presensi->keterangan ?? '-' }}
                                </td>
                                <td class="text-center px-4">
                                    @if($sudahDitangani)
                                        <span class="badge bg-light-success text-success px-2 py-1">
                                            <i class="fa-solid fa-check-double me-1"></i> Sudah Dicatat
                                        </span>
                                    @else
                                        <button type="button"
                                            class="btn btn-sm {{ $sanggahanAktif ? 'btn-outline-warning text-dark' : 'btn-primary' }} fw-semibold px-3"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalTindakLanjut{{ $presensi->id_presensi_guru }}">
                                            <i class="fa-solid fa-file-signature me-1"></i> Tangani
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fa-solid fa-circle-check fs-1 text-success mb-3 opacity-50 d-block"></i>
                                        <p class="mb-0 fw-medium">Tidak ada laporan ketidakhadiran guru yang perlu ditindaklanjuti.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== TABEL 2: RIWAYAT TINDAK LANJUT TU ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-clipboard-check text-success me-2"></i> Riwayat Tindak Lanjut Tata Usaha
            </h5>
            <span class="badge bg-light-secondary text-secondary">
                {{ $daftar_tindak_lanjut->count() }} Riwayat
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Tanggal Tindakan</th>
                            <th class="py-3">Guru &amp; Kelas Terkait</th>
                            <th class="py-3">Jenis Tindak Lanjut</th>
                            <th class="py-3">Guru Pengganti (Inval)</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3">Catatan &amp; Petugas</th>
                            <th class="py-3 text-center px-4" width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftar_tindak_lanjut as $index => $tl)
                            @php
                                $pres = $tl->presensiGuru;
                                $jdw = $pres?->pertemuan?->jadwal;
                                $sanggahanTL = isset($sanggahan_diajukan_map) ? $sanggahan_diajukan_map->get($tl->id_presensi_guru) : null;
                            @endphp
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-medium text-dark">
                                    {{ \Carbon\Carbon::parse($tl->tanggal)->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $pres->guru->user->nama ?? '-' }}</div>
                                    <small class="text-muted d-block">
                                        {{ $jdw->kelas->nama_kelas ?? '-' }} &bull; {{ $jdw->mata_pelajaran ?? '-' }}
                                    </small>
                                    @if($sanggahanTL)
                                        <span class="badge bg-light-warning text-warning mt-1" style="font-size: 0.7rem;">
                                            <i class="fa-solid fa-scale-balanced me-1"></i> Sanggahan Diajukan (&rarr; {{ $sanggahanTL->status_diajukan }})
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold text-primary">{{ $tl->jenis_tindak_lanjut }}</span>
                                </td>
                                <td>
                                    @if($tl->guruPengganti?->user)
                                        <span class="badge bg-light-info text-info px-2 py-1">
                                            <i class="fa-solid fa-user-plus me-1"></i> {{ $tl->guruPengganti->user->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($tl->status === 'Selesai Ditangani')
                                        <span class="badge bg-light-success text-success px-2 py-1">
                                            Selesai Ditangani
                                        </span>
                                    @elseif($tl->status === 'Dalam Proses')
                                        <span class="badge bg-light-warning text-warning px-2 py-1">
                                            Dalam Proses
                                        </span>
                                    @else
                                        <span class="badge bg-light-secondary text-secondary px-2 py-1">
                                            {{ $tl->status }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark" style="font-size: 0.85rem;">{{ $tl->catatan ?? '-' }}</div>
                                    <small class="text-muted">TU: {{ $tl->petugasTu->nama ?? '-' }}</small>
                                </td>
                                <td class="text-center px-4">
                                    <button type="button" class="btn btn-sm btn-outline-warning" title="Update Status" data-bs-toggle="modal" data-bs-target="#modalUpdateTL{{ $tl->id_tindak_lanjut }}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fa-solid fa-folder-open fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                        <p class="mb-0 fw-medium">Belum ada riwayat tindak lanjut yang dicatat.</p>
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

<!-- ==================== MODAL CATAT TINDAK LANJUT BARU ==================== -->
@foreach($presensi_perlu_tindakan as $presensi)
    @php
        $jadwal = $presensi->pertemuan?->jadwal;
        $sanggahanModal = isset($sanggahan_diajukan_map) ? $sanggahan_diajukan_map->get($presensi->id_presensi_guru) : null;
    @endphp
    <div class="modal fade" id="modalTindakLanjut{{ $presensi->id_presensi_guru }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-file-signature text-primary me-2"></i> Catat Tindak Lanjut TU
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/tindak-lanjut" method="POST">
                    @csrf
                    <input type="hidden" name="id_presensi_guru" value="{{ $presensi->id_presensi_guru }}">
                    <div class="modal-body p-4 text-start">
                        <div class="p-3 rounded-3 mb-3 bg-light border">
                            <div class="small text-muted">Guru &amp; Jadwal</div>
                            <div class="fw-bold text-dark">
                                {{ $presensi->guru->user->nama ?? '-' }} — {{ $jadwal->kelas->nama_kelas ?? '-' }} ({{ $jadwal->mata_pelajaran ?? '-' }})
                            </div>
                            <div class="small text-danger mt-1">
                                Status Laporan: <strong>{{ $presensi->status }}</strong> ({{ \Carbon\Carbon::parse($presensi->tanggal)->format('d/m/Y') }})
                            </div>
                        </div>

                        @if($sanggahanModal)
                            <div class="alert alert-light-warning color-warning border border-warning border-opacity-25 p-3 mb-3" style="font-size: 0.83rem;">
                                <div class="fw-bold mb-1">
                                    <i class="fa-solid fa-scale-balanced me-1"></i> Perhatian: Presensi Ini Sedang Disanggah Guru
                                </div>
                                <div>
                                    Guru mengajukan koreksi status dari <strong>{{ $sanggahanModal->status_sebelumnya }}</strong> menjadi <strong>{{ $sanggahanModal->status_diajukan }}</strong> (menunggu validasi Kepala Sekolah).
                                </div>
                                @if(!empty($sanggahanModal->alasan))
                                    <div class="mt-1 fst-italic text-dark">Alasan guru: "{{ $sanggahanModal->alasan }}"</div>
                                @endif
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Tindak Lanjut</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Tindak Lanjut</label>
                            <select name="jenis_tindak_lanjut" class="form-select" required>
                                <option value="">-- Pilih Jenis Tindakan --</option>
                                <option value="Penugasan Guru Pengganti (Inval)">Penugasan Guru Pengganti (Inval)</option>
                                <option value="Pemberian Tugas Mandiri di Kelas">Pemberian Tugas Mandiri di Kelas</option>
                                <option value="Konfirmasi ke Guru Bersangkutan">Konfirmasi ke Guru Bersangkutan</option>
                                <option value="Laporan ke Kepala Sekolah">Laporan ke Kepala Sekolah</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Guru Pengganti / Inval (Opsional)</label>
                            <select name="id_guru" class="form-select">
                                <option value="">-- Tanpa Guru Pengganti --</option>
                                @foreach($daftar_guru as $g)
                                    @if($g->id_guru !== $presensi->id_guru && ($g->user->status ?? 'Aktif') === 'Aktif')
                                        <option value="{{ $g->id_guru }}">
                                            {{ $g->user->nama ?? 'Guru #' . $g->id_guru }} {{ $g->nip ? '(' . $g->nip . ')' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Penanganan</label>
                            <select name="status" class="form-select" required>
                                <option value="Selesai Ditangani">Selesai Ditangani</option>
                                <option value="Dalam Proses" {{ $sanggahanModal ? 'selected' : '' }}>Dalam Proses</option>
                                <option value="Belum Ditangani">Belum Ditangani</option>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Catatan Tindak Lanjut</label>
                            <textarea name="catatan" rows="3" class="form-control" placeholder="Tuliskan detail penanganan kelas atau keterangan guru pengganti..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light px-4">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Tindak Lanjut
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- ==================== MODAL UPDATE STATUS TINDAK LANJUT ==================== -->
@foreach($daftar_tindak_lanjut as $tl)
    @php
        $sanggahanModalTL = isset($sanggahan_diajukan_map) ? $sanggahan_diajukan_map->get($tl->id_presensi_guru) : null;
    @endphp
    <div class="modal fade" id="modalUpdateTL{{ $tl->id_tindak_lanjut }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Update Status Tindak Lanjut
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/tindak-lanjut/{{ $tl->id_tindak_lanjut }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        @if($sanggahanModalTL)
                            <div class="alert alert-light-warning color-warning border border-warning border-opacity-25 p-3 mb-3" style="font-size: 0.83rem;">
                                <div class="fw-bold mb-1">
                                    <i class="fa-solid fa-scale-balanced me-1"></i> Sanggahan Guru Masih Diproses Kepsek
                                </div>
                                <div>
                                    Guru mengajukan koreksi status menjadi <strong>{{ $sanggahanModalTL->status_diajukan }}</strong>. Pantau hasil keputusan Kepala Sekolah sebelum menutup tindak lanjut.
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Penanganan</label>
                            <select name="status" class="form-select" required>
                                <option value="Belum Ditangani" {{ $tl->status === 'Belum Ditangani' ? 'selected' : '' }}>Belum Ditangani</option>
                                <option value="Dalam Proses" {{ $tl->status === 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses</option>
                                <option value="Selesai Ditangani" {{ $tl->status === 'Selesai Ditangani' ? 'selected' : '' }}>Selesai Ditangani</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Guru Pengganti / Inval (Opsional)</label>
                            <select name="id_guru" class="form-select">
                                <option value="">-- Tanpa Guru Pengganti --</option>
                                @foreach($daftar_guru as $g)
                                    @php
                                        $isGuruAktif = ($g->user->status ?? 'Aktif') === 'Aktif';
                                        $isSelected = $tl->id_guru == $g->id_guru;
                                    @endphp
                                    @if(($g->id_guru !== $tl->presensiGuru?->id_guru) && ($isGuruAktif || $isSelected))
                                        <option value="{{ $g->id_guru }}" {{ $isSelected ? 'selected' : '' }}>
                                            {{ $g->user->nama ?? 'Guru #' . $g->id_guru }}{{ !$isGuruAktif ? ' — [Akun Nonaktif]' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="catatan" rows="3" class="form-control">{{ $tl->catatan }}</textarea>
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