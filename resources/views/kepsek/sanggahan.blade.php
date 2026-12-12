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
                    Validasi Kehadiran &bull; Kepala Sekolah
                </div>
                <h4 class="fw-bold text-dark mb-1">Validasi Sanggahan Guru</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Tinjau bukti pendukung dan berikan keputusan atas pengajuan sanggahan kehadiran dari guru
                </p>
            </div>
            <div class="flex-shrink-0">
                <span class="badge bg-light-primary text-primary px-3 py-2" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-scale-balanced me-1"></i> Total {{ count($daftar_sanggahan) }} Ajuan
                </span>
            </div>
        </div>
    </div>

    <!-- ==================== KARTU TABEL DAFTAR SANGGAHAN ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-list-check text-primary me-2"></i> Daftar Pengajuan Sanggahan
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Nama Guru</th>
                            <th class="py-3">Waktu Ajuan</th>
                            <th class="py-3">Jadwal &amp; Perubahan Status</th>
                            <th class="py-3" width="24%">Alasan &amp; Bukti</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center px-4" width="14%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftar_sanggahan as $index => $sanggahan)
                            @php
                                $presensi = $sanggahan->presensiGuru;
                                $pertemuan = $presensi?->pertemuan;
                                $jadwal = $pertemuan?->jadwal;
                                $nomorPertemuan = $presensi->nomor_pertemuan ?? null;

                                if (!$nomorPertemuan && $pertemuan && $jadwal) {
                                    $nomorPertemuan = \App\Models\Pertemuan::where('id_jadwal', $jadwal->id_jadwal)
                                        ->where(function ($q) use ($pertemuan) {
                                            $q->where('tanggal', '<', $pertemuan->tanggal)
                                              ->orWhere(function ($q2) use ($pertemuan) {
                                                  $q2->where('tanggal', $pertemuan->tanggal)
                                                     ->where('id_pertemuan', '<=', $pertemuan->id_pertemuan);
                                              });
                                        })
                                        ->count();
                                }

                                $fileBukti = $sanggahan->bukti_pendukung;
                                $isPdf = $fileBukti && str_ends_with(strtolower($fileBukti), '.pdf');
                            @endphp
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $sanggahan->guruPengaju->nama ?? 'Guru Tidak Ditemukan' }}
                                    </div>
                                </td>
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
                                        <div class="text-muted my-1" style="font-size: 0.8rem;">
                                            <i class="fa-regular fa-calendar me-1"></i>
                                            Tgl Presensi: {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
                                        <span class="badge bg-light-secondary text-secondary" style="font-size: 0.72rem;">
                                            {{ $sanggahan->status_sebelumnya ?? '-' }}
                                        </span>
                                        <i class="fa-solid fa-arrow-right text-muted" style="font-size: 0.68rem;"></i>
                                        <span class="badge bg-light-primary text-primary" style="font-size: 0.72rem;">
                                            {{ $sanggahan->status_diajukan ?? '-' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="text-secondary" style="line-height: 1.5; font-size: 0.85rem;">
                                    <div class="mb-2">{{ $sanggahan->alasan }}</div>
                                    @if($fileBukti)
                                        @if($isPdf)
                                            <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-file-pdf me-1"></i> Lihat Bukti (PDF)
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#modalBuktiKepsek{{ $sanggahan->id_sanggahan }}">
                                                <i class="fa-regular fa-image me-1"></i> Lihat Bukti Foto
                                            </button>
                                        @endif
                                    @else
                                        <small class="text-muted fst-italic">Tidak ada lampiran bukti</small>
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
                                            <i class="fa-regular fa-clock me-1"></i> Diajukan
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    @if($sanggahan->status === 'Diajukan')
                                        <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalValidasi{{ $sanggahan->id_sanggahan }}">
                                            <i class="fa-solid fa-gavel me-1"></i> Validasi
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-light border text-secondary px-3" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $sanggahan->id_sanggahan }}">
                                            <i class="fa-solid fa-eye me-1"></i> Detail
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-scale-balanced fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                    <p class="mb-0 fw-medium">Belum ada pengajuan sanggahan dari guru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL PREVIEW BUKTI FOTO (DARI TABEL) ==================== -->
@foreach($daftar_sanggahan as $sanggahan)
    @if($sanggahan->bukti_pendukung && !str_ends_with(strtolower($sanggahan->bukti_pendukung), '.pdf'))
        <div class="modal fade" id="modalBuktiKepsek{{ $sanggahan->id_sanggahan }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom py-3 px-4">
                        <h6 class="modal-title fw-bold text-dark">
                            <i class="fa-regular fa-image text-primary me-2"></i> Lampiran Bukti &mdash; {{ $sanggahan->guruPengaju->nama ?? 'Guru' }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center p-3 bg-light">
                        <img src="{{ asset('storage/' . $sanggahan->bukti_pendukung) }}" alt="Bukti Sanggahan" class="img-fluid rounded shadow-sm" style="max-height: 70vh;">
                    </div>
                    <div class="modal-footer border-top bg-white px-4">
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

<!-- ==================== MODAL VALIDASI & DETAIL SANGGAHAN ==================== -->
@foreach($daftar_sanggahan as $sanggahan)
    @php
        $presensi = $sanggahan->presensiGuru;
        $pertemuan = $presensi?->pertemuan;
        $jadwal = $pertemuan?->jadwal;
        $nomorPertemuan = $presensi->nomor_pertemuan ?? null;

        if (!$nomorPertemuan && $pertemuan && $jadwal) {
            $nomorPertemuan = \App\Models\Pertemuan::where('id_jadwal', $jadwal->id_jadwal)
                ->where(function ($q) use ($pertemuan) {
                    $q->where('tanggal', '<', $pertemuan->tanggal)
                      ->orWhere(function ($q2) use ($pertemuan) {
                          $q2->where('tanggal', $pertemuan->tanggal)
                             ->where('id_pertemuan', '<=', $pertemuan->id_pertemuan);
                      });
                })
                ->count();
        }

        $fileBukti = $sanggahan->bukti_pendukung;
        $isPdf = $fileBukti && str_ends_with(strtolower($fileBukti), '.pdf');
    @endphp

    @if($sanggahan->status === 'Diajukan')
        <!-- Modal Keputusan Validasi Kepsek -->
        <div class="modal fade" id="modalValidasi{{ $sanggahan->id_sanggahan }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom py-3 px-4">
                        <h5 class="modal-title fw-bold text-dark">
                            <i class="fa-solid fa-scale-balanced text-primary me-2"></i> Validasi Sanggahan Guru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/kepsek/sanggahan/{{ $sanggahan->id_sanggahan }}" method="POST">
                        @csrf
                        <div class="modal-body p-4 text-start">
                            <div class="p-3 rounded-3 mb-3 bg-light border">
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <div class="small text-muted">Guru Pengaju</div>
                                        <div class="fw-bold text-dark">{{ $sanggahan->guruPengaju->nama ?? '-' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="small text-muted">Pertemuan Terkait</div>
                                        <div class="fw-medium text-dark">
                                            {{ $jadwal->mata_pelajaran ?? '-' }} ({{ $jadwal->kelas->nama_kelas ?? '-' }})
                                            @if(!empty($nomorPertemuan))
                                                <span class="badge bg-light-primary text-primary ms-1">Pertemuan {{ $nomorPertemuan }}</span>
                                            @endif
                                            <div class="small text-muted">
                                                Tanggal: {{ $presensi ? \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') : '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="small text-muted mb-1">Perubahan yang Diminta</div>
                                <div class="mb-3">
                                    <span class="badge bg-light-secondary text-secondary">{{ $sanggahan->status_sebelumnya ?? '-' }}</span>
                                    <i class="fa-solid fa-arrow-right mx-1 text-muted"></i>
                                    <span class="badge bg-light-primary text-primary">{{ $sanggahan->status_diajukan ?? '-' }}</span>
                                </div>

                                <div class="small text-muted mb-1">Alasan Guru</div>
                                <div class="text-dark small mb-3">{{ $sanggahan->alasan }}</div>

                                <div class="small text-muted mb-1">Bukti Pendukung dari Guru</div>
                                @if($fileBukti)
                                    @if($isPdf)
                                        <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" class="btn btn-sm btn-outline-danger fw-semibold">
                                            <i class="fa-solid fa-file-pdf me-1"></i> Buka Dokumen Bukti (PDF)
                                        </a>
                                    @else
                                        <div class="border rounded-3 p-2 bg-white text-center">
                                            <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" title="Klik untuk memperbesar">
                                                <img src="{{ asset('storage/' . $fileBukti) }}" alt="Bukti Pendukung" class="img-fluid rounded" style="max-height: 240px;">
                                            </a>
                                            <div class="mt-1">
                                                <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" class="small text-primary text-decoration-none">
                                                    <i class="fa-solid fa-up-right-from-square me-1"></i>Buka Gambar Ukuran Penuh
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted small fst-italic">Tidak ada file bukti yang dilampirkan.</span>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Keputusan Validasi</label>
                                <select name="status" class="form-select" required>
                                    <option value="">-- Pilih Keputusan --</option>
                                    <option value="Disetujui">Setujui Sanggahan (Ubah Status Presensi)</option>
                                    <option value="Ditolak">Tolak Sanggahan (Pertahankan Status Lama)</option>
                                </select>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-semibold">Catatan Validasi (Opsional)</label>
                                <textarea name="catatan_validasi" rows="3" class="form-control" placeholder="Tambahkan catatan keputusan untuk guru..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top bg-light px-4">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary fw-bold px-4">
                                <i class="fa-solid fa-check me-1"></i> Simpan Keputusan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @else
        <!-- Modal Detail Riwayat Validasi -->
        <div class="modal fade" id="modalDetail{{ $sanggahan->id_sanggahan }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom py-3 px-4">
                        <h5 class="modal-title fw-bold text-dark">
                            <i class="fa-solid fa-circle-info text-primary me-2"></i> Detail Validasi Sanggahan
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-start">
                        <div class="p-3 rounded-3 mb-3 bg-light border">
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <div class="small text-muted">Guru Pengaju</div>
                                    <div class="fw-bold text-dark">{{ $sanggahan->guruPengaju->nama ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="small text-muted">Pertemuan Terkait</div>
                                    <div class="fw-medium text-dark">
                                        {{ $jadwal->mata_pelajaran ?? '-' }} ({{ $jadwal->kelas->nama_kelas ?? '-' }})
                                        @if(!empty($nomorPertemuan))
                                            <span class="badge bg-light-primary text-primary ms-1">Pertemuan {{ $nomorPertemuan }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="small text-muted">Alasan Guru</div>
                            <div class="text-dark small mb-2">{{ $sanggahan->alasan }}</div>

                            @if($fileBukti)
                                <div class="small text-muted mb-1">Bukti Pendukung</div>
                                @if($isPdf)
                                    <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-file-pdf me-1"></i> Buka Dokumen Bukti (PDF)
                                    </a>
                                @else
                                    <div class="border rounded-3 p-2 bg-white text-center">
                                        <a href="{{ asset('storage/' . $fileBukti) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $fileBukti) }}" alt="Bukti Pendukung" class="img-fluid rounded" style="max-height: 220px;">
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="row g-2 small">
                            <div class="col-md-4">
                                <span class="text-muted d-block">Status Keputusan</span>
                                @if($sanggahan->status === 'Disetujui')
                                    <span class="badge bg-light-success text-success mt-1">Disetujui</span>
                                @else
                                    <span class="badge bg-light-danger text-danger mt-1">{{ $sanggahan->status }}</span>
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
                                <span class="text-muted d-block mb-1">Catatan Validasi</span>
                                <div class="text-dark">{{ $sanggahan->catatan_validasi ?? 'Tidak ada catatan.' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light px-4">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection