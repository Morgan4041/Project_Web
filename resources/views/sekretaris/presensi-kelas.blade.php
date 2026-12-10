@extends('layouts.app')

@section('content')

<!-- Notifikasi Berhasil -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert" style="background: #d1fae5; color: #065f46;">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Notifikasi Error / Terkunci -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="fa-solid fa-lock me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Header Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">
            Presensi Kehadiran Guru {{ $kelas ? '— Kelas ' . $kelas->nama_kelas : '' }}
        </h4>
        <p class="text-muted mb-0" style="font-size: 14px;">
            Hari {{ $hari_indo }}, {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}
            @if($kelas?->waliKelas?->user)
                &bull; Wali Kelas: <strong>{{ $kelas->waliKelas->user->nama }}</strong>
            @endif
        </p>
    </div>

    <!-- Pemilih Tanggal (Hanya untuk melihat riwayat, input tetap dikunci jika bukan hari ini) -->
    <form action="/sekretaris/presensi-kelas" method="GET" class="d-flex align-items-center gap-2">
        <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" max="{{ date('Y-m-d') }}">
        <button type="submit" class="btn btn-primary fw-semibold">
            <i class="fa-solid fa-calendar-check me-1"></i> Lihat
        </button>
    </form>
</div>

<!-- Banner Peringatan Kunci Presensi / Batas Jam -->
@if($status_kunci['terkunci'])
    <div class="alert border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
        <i class="fa-solid fa-lock fs-4 me-3"></i>
        <div>
            <div class="fw-bold">Akses Input Presensi Terkunci</div>
            <div class="small">{{ $status_kunci['alasan'] }}</div>
        </div>
    </div>
@elseif(!empty($status_kunci['kunci']))
    @php
        $jamBatas = $status_kunci['kunci']->jam_tutup ?? $status_kunci['kunci']->jam_batas ?? $status_kunci['kunci']->batas_waktu ?? null;
    @endphp
    @if($jamBatas)
        <div class="alert border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" style="background: rgba(245, 158, 11, 0.14); color: #b45309;">
            <i class="fa-solid fa-hourglass-half fs-5 me-3"></i>
            <div class="small">
                <strong>Perhatian Batas Waktu:</strong> Input presensi hari ini akan otomatis ditutup pada pukul <strong>{{ substr($jamBatas, 0, 5) }} WIB</strong>.
            </div>
        </div>
    @endif
@endif

@if($kelas)
    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                    <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Jam Pelajaran</th>
                            <th class="py-3">Mata Pelajaran</th>
                            <th class="py-3">Guru Pengajar</th>
                            <th class="py-3" width="22%">Status Kehadiran</th>
                            <th class="py-3" width="22%">Keterangan</th>
                            <th class="py-3 text-center" width="12%">Simpan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwal_hari as $index => $jdw)
                            @php
                                $rekaman = $presensi_map->get($jdw->id_jadwal);
                            @endphp
                            <tr>
                                <form action="/sekretaris/presensi-kelas" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_jadwal" value="{{ $jdw->id_jadwal }}">
                                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                                    <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold text-dark">
                                            {{ substr($jdw->jam_mulai, 0, 5) }} - {{ substr($jdw->jam_selesai, 0, 5) }}
                                        </span>
                                        @if($jdw->ruang)
                                            <div class="small text-muted">Ruang: {{ $jdw->ruang }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge" style="background: rgba(37, 99, 235, 0.1); color: #2563eb; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                            {{ $jdw->mata_pelajaran }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $jdw->guru->user->nama ?? 'Guru #' . $jdw->id_guru }}</div>
                                        @if($rekaman)
                                            <small class="text-success">
                                                <i class="fa-solid fa-check-circle me-1"></i> Tercatat: {{ $rekaman->status }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <select name="status" class="form-select form-select-sm" {{ $status_kunci['terkunci'] ? 'disabled' : '' }} required>
                                            <option value="">-- Pilih Status --</option>
                                            @foreach(['Mengajar', 'Hadir', 'Memberi Tugas', 'Meninggalkan Kelas', 'Izin', 'Sakit', 'Dinas Luar', 'Diganti Guru Lain', 'Tanpa Keterangan'] as $st)
                                                <option value="{{ $st }}" {{ ($rekaman->status ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="keterangan" class="form-control form-control-sm" value="{{ $rekaman->keterangan ?? '' }}" placeholder="Catatan kelas (opsional)..." {{ $status_kunci['terkunci'] ? 'disabled' : '' }}>
                                    </td>
                                    <td class="text-center px-4">
                                        @if($status_kunci['terkunci'])
                                            <button type="button" class="btn btn-sm btn-secondary w-100" disabled>
                                                <i class="fa-solid fa-lock me-1"></i> Terkunci
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-primary fw-semibold w-100">
                                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                                            </button>
                                        @endif
                                    </td>
                                </form>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50"></i>
                                    <p class="mb-0 fw-medium">Tidak ada jadwal aktif untuk kelas {{ $kelas->nama_kelas }} pada hari {{ $hari_indo }}.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

@endsection