@extends('layouts.app')

@section('content')

<!-- Judul Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Riwayat Kehadiran Mengajar</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Pantau catatan kehadiran per sesi mata pelajaran, kelas, dan urutan pertemuan Anda</p>
    </div>
    <a href="/guru/sanggahan" class="btn btn-sm btn-outline-warning fw-semibold px-3 py-2" style="border-radius: 8px;">
        <i class="fa-solid fa-scale-balanced me-1"></i> Ajukan Sanggahan
    </a>
</div>

<!-- KARTU TABEL KEHADIRAN -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Tanggal & Jam</th>
                        <th class="py-3">Mata Pelajaran & Kelas</th>
                        <th class="py-3 text-center">Pertemuan</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kehadiran_saya as $index => $presensi)
                        @php
                            $pertemuan = $presensi->pertemuan;
                            $jadwal = $pertemuan->jadwal ?? null;
                            $status = $presensi->status ?? '-';
                            $waktuLapor = $presensi->waktu_input ?? $presensi->jam_input ?? $presensi->waktu_masuk ?? null;
                        @endphp
                        <tr>
                            <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <i class="fa-regular fa-calendar text-muted me-1"></i>
                                    {{ \Carbon\Carbon::parse($presensi->tanggal)->format('d M Y') }}
                                </div>
                                @if($jadwal)
                                    <small class="text-muted">
                                        <i class="fa-regular fa-clock me-1"></i>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                                    </small>
                                @elseif($waktuLapor)
                                    <small class="text-muted">
                                        <i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($waktuLapor)->format('H:i') }} WIB
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if($jadwal)
                                    <div class="fw-semibold text-dark">{{ $jadwal->mata_pelajaran }}</div>
                                    <span class="badge mt-1" style="background: rgba(6, 182, 212, 0.15); color: #0891b2; font-weight: 600; font-size: 11px;">
                                        {{ $jadwal->kelas->nama_kelas ?? 'Kelas #' . $jadwal->id_kelas }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if(!empty($presensi->nomor_pertemuan))
                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2" style="border-radius: 6px;">
                                        Pertemuan {{ $presensi->nomor_pertemuan }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if(in_array($status, ['Mengajar', 'Hadir']))
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-circle-check me-1"></i> {{ $status }}
                                    </span>
                                @elseif($status === 'Diganti Guru Lain')
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-user-group me-1"></i> {{ $status }}
                                    </span>
                                @elseif($status === 'Sakit')
                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-notes-medical me-1"></i> Sakit
                                    </span>
                                @elseif(in_array($status, ['Izin', 'Dinas Luar', 'Memberi Tugas']))
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-file-lines me-1"></i> {{ $status }}
                                    </span>
                                @elseif(in_array($status, ['Tanpa Keterangan', 'Meninggalkan Kelas', 'Alpa', 'Alpha']))
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2" style="border-radius: 6px;">
                                        <i class="fa-solid fa-circle-xmark me-1"></i> {{ in_array($status, ['Alpa', 'Alpha']) ? 'Tanpa Keterangan' : $status }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2" style="border-radius: 6px;">
                                        {{ $status }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted">
                                <div>{{ $presensi->keterangan ?: '-' }}</div>
                                @if($waktuLapor && $jadwal)
                                    <small class="text-muted" style="font-size: 11px;">
                                        Dicatat: {{ \Carbon\Carbon::parse($waktuLapor)->format('H:i') }} WIB
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="fa-solid fa-clipboard-user fs-1 text-secondary mb-3 opacity-50"></i>
                                    <p class="mb-0 fw-medium">Belum ada data kehadiran yang tercatat untuk Anda.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection