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

<!-- Judul Halaman -->
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Tindak Lanjut Ketidakhadiran Guru</h4>
    <p class="text-muted mb-0" style="font-size: 14px;">Tangani laporan guru yang tidak hadir atau meninggalkan kelas serta catat guru pengganti (inval)</p>
</div>

<!-- ==================== TABEL 1: PRESENSI GURU YANG PERLU TINDAK LANJUT ==================== -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
        <h6 class="fw-bold text-dark mb-0">
            <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i> Daftar Presensi Perlu Penanganan TU
        </h6>
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
            Total: {{ $presensi_perlu_tindakan->count() }} Laporan
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="text-uppercase text-muted" style="background: linear-gradient(90deg, #f8fafc, #f1f5f9); font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Kelas / Mapel</th>
                        <th class="py-3">Guru Jadwal</th>
                        <th class="py-3">Status Kehadiran</th>
                        <th class="py-3">Keterangan Laporan</th>
                        <th class="py-3 text-center" width="16%">Aksi TU</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($presensi_perlu_tindakan as $index => $presensi)
                        @php
                            $jadwal = $presensi->pertemuan?->jadwal;
                            $sudahDitangani = $daftar_tindak_lanjut->firstWhere('id_presensi_guru', $presensi->id_presensi_guru);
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
                                <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #0891b2;">
                                    {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="fw-semibold text-dark">
                                <i class="fa-solid fa-chalkboard-user text-primary me-1"></i>
                                {{ $presensi->guru->user->nama ?? '-' }}
                            </td>
                            <td>
                                <span class="badge px-3 py-2" style="background: rgba(239, 68, 68, 0.12); color: #dc2626; border-radius: 6px;">
                                    {{ $presensi->status }}
                                </span>
                            </td>
                            <td class="text-secondary">
                                {{ $presensi->keterangan ?? '-' }}
                            </td>
                            <td class="text-center px-4">
                                @if($sudahDitangani)
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-check-double me-1"></i> Sudah Dicatat
                                    </span>
                                @else
                                    <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalTindakLanjut{{ $presensi->id_presensi_guru }}">
                                        <i class="fa-solid fa-file-signature me-1"></i> Tangani
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-circle-check fs-1 text-success mb-3 opacity-50"></i>
                                <p class="mb-0 fw-medium">Tidak ada laporan ketidakhadiran guru yang perlu ditindaklanjuti.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==================== TABEL 2: RIWAYAT TINDAK LANJUT TU ==================== -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-bottom py-3" style="border-radius: 12px 12px 0 0;">
        <h6 class="fw-bold text-dark mb-0">
            <i class="fa-solid fa-clipboard-check text-success me-2"></i> Riwayat Tindak Lanjut Tata Usaha
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="text-uppercase text-muted" style="background: linear-gradient(90deg, #f8fafc, #f1f5f9); font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Tanggal Tindakan</th>
                        <th class="py-3">Guru & Kelas Terkait</th>
                        <th class="py-3">Jenis Tindak Lanjut</th>
                        <th class="py-3">Guru Pengganti (Inval)</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3">Catatan & Petugas</th>
                        <th class="py-3 text-center" width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftar_tindak_lanjut as $index => $tl)
                        @php
                            $pres = $tl->presensiGuru;
                            $jdw = $pres?->pertemuan?->jadwal;
                        @endphp
                        <tr>
                            <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td class="fw-medium text-dark">
                                {{ \Carbon\Carbon::parse($tl->tanggal)->format('d M Y') }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $pres->guru->user->nama ?? '-' }}</div>
                                <small class="text-muted">
                                    {{ $jdw->kelas->nama_kelas ?? '-' }} &bull; {{ $jdw->mata_pelajaran ?? '-' }}
                                </small>
                            </td>
                            <td>
                                <span class="fw-semibold text-primary">{{ $tl->jenis_tindak_lanjut }}</span>
                            </td>
                            <td>
                                @if($tl->guruPengganti?->user)
                                    <span class="badge bg-info bg-opacity-10 text-info px-2 py-1">
                                        <i class="fa-solid fa-user-plus me-1"></i> {{ $tl->guruPengganti->user->nama }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($tl->status === 'Selesai Ditangani')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius: 6px;">
                                        Selesai Ditangani
                                    </span>
                                @elseif($tl->status === 'Dalam Proses')
                                    <span class="badge px-3 py-2" style="background: rgba(245, 158, 11, 0.15); color: #b45309; border-radius: 6px;">
                                        Dalam Proses
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2" style="border-radius: 6px;">
                                        {{ $tl->status }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="text-dark small">{{ $tl->catatan ?? '-' }}</div>
                                <small class="text-muted">TU: {{ $tl->petugasTu->nama ?? '-' }}</small>
                            </td>
                            <td class="text-center px-4">
                                <button type="button" class="btn btn-sm btn-light text-warning border shadow-sm" title="Update Status" data-bs-toggle="modal" data-bs-target="#modalUpdateTL{{ $tl->id_tindak_lanjut }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fs-1 text-secondary mb-3 opacity-50"></i>
                                <p class="mb-0 fw-medium">Belum ada riwayat tindak lanjut yang dicatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==================== MODAL CATAT TINDAK LANJUT BARU ==================== -->
@foreach($presensi_perlu_tindakan as $presensi)
    @php
        $jadwal = $presensi->pertemuan?->jadwal;
    @endphp
    <div class="modal fade" id="modalTindakLanjut{{ $presensi->id_presensi_guru }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-file-signature text-primary me-2"></i> Catat Tindak Lanjut TU
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/tindak-lanjut" method="POST">
                    @csrf
                    <input type="hidden" name="id_presensi_guru" value="{{ $presensi->id_presensi_guru }}">
                    <div class="modal-body p-4 text-start">
                        <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="small text-muted">Guru & Jadwal</div>
                            <div class="fw-bold text-dark">
                                {{ $presensi->guru->user->nama ?? '-' }} — {{ $jadwal->kelas->nama_kelas ?? '-' }} ({{ $jadwal->mata_pelajaran ?? '-' }})
                            </div>
                            <div class="small text-danger mt-1">
                                Status Laporan: <strong>{{ $presensi->status }}</strong> ({{ \Carbon\Carbon::parse($presensi->tanggal)->format('d/m/Y') }})
                            </div>
                        </div>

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
                                    @if($g->id_guru !== $presensi->id_guru)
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
                                <option value="Dalam Proses">Dalam Proses</option>
                                <option value="Belum Ditangani">Belum Ditangani</option>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Catatan Tindak Lanjut</label>
                            <textarea name="catatan" rows="3" class="form-control" placeholder="Tuliskan detail penanganan kelas atau keterangan guru pengganti..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light">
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
    <div class="modal fade" id="modalUpdateTL{{ $tl->id_tindak_lanjut }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Update Status Tindak Lanjut
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/tindak-lanjut/{{ $tl->id_tindak_lanjut }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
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
                                    <option value="{{ $g->id_guru }}" {{ $tl->id_guru == $g->id_guru ? 'selected' : '' }}>
                                        {{ $g->user->nama ?? 'Guru #' . $g->id_guru }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="catatan" rows="3" class="form-control">{{ $tl->catatan }}</textarea>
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