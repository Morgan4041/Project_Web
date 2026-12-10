@extends('layouts.app')

@section('content')

<!-- Judul Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Jadwal Mengajar Saya</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Daftar jadwal kelas, mata pelajaran yang Anda ampu, serta riwayat pertemuan</p>
    </div>
</div>

<!-- KARTU TABEL JADWAL -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Hari</th>
                        <th class="py-3">Waktu</th>
                        <th class="py-3">Kelas</th>
                        <th class="py-3">Mata Pelajaran</th>
                        <th class="py-3">Ruang</th>
                        <th class="py-3 text-center" width="16%">Riwayat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal_saya as $index => $jadwal)
                        @php
                            $jumlahPertemuan = $jadwal->pertemuan->count();
                        @endphp
                        <tr>
                            <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge" style="background: rgba(14, 165, 233, 0.15); color: #0284c7; font-weight: 600; padding: 6px 12px; border-radius: 6px; font-size: 13px;">
                                    {{ $jadwal->hari }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-medium text-dark">
                                    <i class="fa-regular fa-clock text-muted me-1"></i> 
                                    {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $jadwal->kelas->nama_kelas ?? $jadwal->data_kelas->nama_kelas ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background: rgba(99, 102, 241, 0.1); color: #4f46e5;">
                                        <i class="fa-solid fa-book-open" style="font-size: 12px;"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold text-secondary d-block">{{ $jadwal->mata_pelajaran }}</span>
                                        <small class="text-muted" style="font-size: 11px;">
                                            <i class="fa-solid fa-list-check me-1"></i>{{ $jumlahPertemuan }} Pertemuan tercatat
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-muted">
                                    <i class="fa-solid fa-door-open opacity-50 me-1"></i> {{ $jadwal->ruang ?? '-' }}
                                </div>
                            </td>
                            <td class="text-center px-4">
                                <button type="button" class="btn btn-sm btn-outline-primary fw-semibold px-3" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalRiwayatGuru{{ $jadwal->id_jadwal }}">
                                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="py-4">
                                    <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50"></i>
                                    <p class="mb-0 fw-medium">Anda belum memiliki jadwal mengajar.</p>
                                    <small class="opacity-75">Silakan hubungi bagian Tata Usaha jika terdapat kekeliruan jadwal.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==================== MODAL RIWAYAT PERTEMUAN PER JADWAL (GURU) ==================== -->
@foreach($jadwal_saya as $jadwal)
    @php
        $listPertemuan = $jadwal->pertemuan;
        $totalPertemuan = $listPertemuan->count();
        $jumlahHadir = 0;
        $jumlahIzinTugas = 0;
        $jumlahTanpaKet = 0;

        foreach ($listPertemuan as $pt) {
            $st = $pt->presensiGuru->status ?? $pt->status ?? '';
            if (in_array($st, ['Mengajar', 'Hadir', 'Diganti Guru Lain'])) {
                $jumlahHadir++;
            } elseif (in_array($st, ['Izin', 'Sakit', 'Dinas Luar', 'Memberi Tugas'])) {
                $jumlahIzinTugas++;
            } elseif (in_array($st, ['Tanpa Keterangan', 'Meninggalkan Kelas'])) {
                $jumlahTanpaKet++;
            }
        }
    @endphp

    <div class="modal fade" id="modalRiwayatGuru{{ $jadwal->id_jadwal }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
                <div class="modal-header border-bottom py-3 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-1">
                            <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Riwayat Pertemuan Mata Pelajaran
                        </h5>
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                            <span class="fw-semibold text-dark">{{ $jadwal->mata_pelajaran }}</span>
                            <span>&bull;</span>
                            <span>Kelas <strong>{{ $jadwal->kelas->nama_kelas ?? $jadwal->data_kelas->nama_kelas ?? '-' }}</strong></span>
                            <span>&bull;</span>
                            <span>{{ $jadwal->hari }}, {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 text-start" style="background-color: #f8fafc; overflow-y: auto;">
                    <!-- Ringkasan Statistik Pertemuan -->
                    <div class="row g-2 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Total Pertemuan</div>
                                <div class="fs-5 fw-bold text-dark">{{ $totalPertemuan }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Hadir / Mengajar</div>
                                <div class="fs-5 fw-bold text-success">{{ $jumlahHadir }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Izin / Tugas / Dinas</div>
                                <div class="fs-5 fw-bold text-warning">{{ $jumlahIzinTugas }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-white border rounded-3 text-center">
                                <div class="text-muted small mb-1">Tanpa Keterangan</div>
                                <div class="fs-5 fw-bold text-danger">{{ $jumlahTanpaKet }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Kronologis Pertemuan ke-1, ke-2, dst. -->
                    <div class="card border shadow-none mb-0" style="border-radius: 12px;">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px;">
                                    <tr>
                                        <th class="py-2 px-3" width="18%">Pertemuan</th>
                                        <th class="py-2" width="22%">Tanggal</th>
                                        <th class="py-2" width="25%">Status Kehadiran</th>
                                        <th class="py-2 px-3">Keterangan & Waktu Lapor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($listPertemuan as $pt)
                                        @php
                                            $presensi = $pt->presensiGuru;
                                            $statusHadir = $presensi->status ?? $pt->status ?? 'Belum Diabsen';
                                            $keterangan = $presensi->keterangan ?? $presensi->catatan ?? '-';
                                            $waktuLapor = $presensi->waktu_input ?? $presensi->jam_input ?? $pt->dibuat_pada ?? null;
                                            $guruPengajar = ($pt->id_guru && $pt->id_guru != $jadwal->id_guru)
                                                ? ($pt->guru->user->nama ?? 'Guru Pengganti')
                                                : null;
                                        @endphp
                                        <tr>
                                            <td class="px-3 fw-bold text-primary">
                                                Pertemuan {{ $loop->iteration }}
                                                @if(!empty($pt->jenis) && strtolower($pt->jenis) !== 'reguler')
                                                    <span class="badge bg-info bg-opacity-10 text-info d-block mt-1" style="width: fit-content; font-size: 10px;">
                                                        {{ $pt->jenis }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="fw-medium text-dark">
                                                {{ \Carbon\Carbon::parse($pt->tanggal)->format('d M Y') }}
                                            </td>
                                            <td>
                                                @if(in_array($statusHadir, ['Mengajar', 'Hadir']))
                                                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                                                        <i class="fa-solid fa-circle-check me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif($statusHadir === 'Diganti Guru Lain')
                                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                                        <i class="fa-solid fa-user-group me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif($statusHadir === 'Sakit')
                                                    <span class="badge bg-info bg-opacity-10 text-info px-2 py-1">
                                                        <i class="fa-solid fa-notes-medical me-1"></i> Sakit
                                                    </span>
                                                @elseif(in_array($statusHadir, ['Izin', 'Dinas Luar', 'Memberi Tugas']))
                                                    <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">
                                                        <i class="fa-solid fa-file-lines me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @elseif(in_array($statusHadir, ['Tanpa Keterangan', 'Meninggalkan Kelas']))
                                                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">
                                                        <i class="fa-solid fa-circle-xmark me-1"></i> {{ $statusHadir }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">
                                                        {{ $statusHadir }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-3 text-muted">
                                                <div>{{ $keterangan ?: '-' }}</div>
                                                @if($guruPengajar)
                                                    <small class="text-primary d-block">Pengganti: {{ $guruPengajar }}</small>
                                                @endif
                                                @if($waktuLapor)
                                                    <small class="text-muted" style="font-size: 11px;">
                                                        <i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($waktuLapor)->format('H:i') }} WIB
                                                    </small>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fa-regular fa-calendar-minus fs-2 text-secondary mb-2 opacity-50 d-block"></i>
                                                <span class="fw-medium">Belum ada riwayat pertemuan yang tercatat untuk mata pelajaran ini.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top bg-white px-4 d-flex justify-content-between">
                    <a href="/guru/sanggahan" class="btn btn-sm btn-outline-warning fw-semibold">
                        <i class="fa-solid fa-scale-balanced me-1"></i> Ajukan Sanggahan Jika Ada Kekeliruan
                    </a>
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection