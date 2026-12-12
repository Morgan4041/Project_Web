@extends('layouts.app')

@section('content')
<div class="page-heading">
    <!-- ==================== HEADER HALAMAN & FILTER TANGGAL ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Pengaturan Sistem &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Riwayat Aktivitas Sistem</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Catatan otomatis (Audit Log) seluruh interaksi pengguna di dalam sistem
                </p>
            </div>

            <!-- Kotak Filter Tanggal -->
            <form action="{{ url('/tu/audit-log') }}" method="GET" class="d-flex align-items-center gap-2 flex-shrink-0">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="fa-regular fa-calendar-days text-primary"></i>
                    </span>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control border-start-0 ps-0">
                </div>
                <button type="submit" class="btn btn-primary fw-semibold px-3 flex-shrink-0">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
                @if(request('tanggal'))
                    <a href="{{ url('/tu/audit-log') }}" class="btn btn-light border px-3 flex-shrink-0" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- ==================== INFO BANNER ==================== -->
    <div class="alert alert-light-primary color-primary d-flex align-items-center mb-4" role="alert" style="font-size: 0.86rem;">
        <i class="fa-solid fa-shield-halved fs-4 me-3 flex-shrink-0"></i>
        <div>
            Halaman ini merekam aksi penting yang dilakukan oleh pengguna untuk keperluan keamanan, pengawasan, dan pelacakan error. Data ini bersifat <strong>Read-Only</strong> (hanya baca).
        </div>
    </div>

    <!-- ==================== KARTU TABEL AUDIT LOG ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-list-check text-primary me-2"></i> Log Aktivitas Pengguna
            </h5>
            <span class="badge bg-light-primary text-primary">
                {{ count($audit_logs) }} Aktivitas
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Waktu Akses</th>
                            <th class="py-3">Pengguna</th>
                            <th class="py-3">Aksi</th>
                            <th class="py-3">Tabel Terkait</th>
                            <th class="py-3">ID Record</th>
                            <th class="py-3 px-4">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($audit_logs as $index => $log)
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        <i class="fa-regular fa-clock text-muted me-1"></i>
                                        {{ \Carbon\Carbon::parse($log->waktu)->format('H:i:s') }}
                                    </div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($log->waktu)->format('d M Y') }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        {{ $log->user->nama ?? 'Sistem / Guest' }}
                                    </div>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-id-badge me-1"></i> {{ $log->user->role ?? 'Sistem' }}
                                    </small>
                                </td>
                                <td>
                                    @if(str_contains(strtolower($log->aksi), 'tambah') || str_contains(strtolower($log->aksi), 'create') || str_contains(strtolower($log->aksi), 'simpan'))
                                        <span class="badge bg-light-success text-success px-2 py-1">
                                            <i class="fa-solid fa-plus me-1"></i> {{ $log->aksi }}
                                        </span>
                                    @elseif(str_contains(strtolower($log->aksi), 'edit') || str_contains(strtolower($log->aksi), 'update') || str_contains(strtolower($log->aksi), 'perbarui'))
                                        <span class="badge bg-light-warning text-warning px-2 py-1">
                                            <i class="fa-solid fa-pen-to-square me-1"></i> {{ $log->aksi }}
                                        </span>
                                    @elseif(str_contains(strtolower($log->aksi), 'hapus') || str_contains(strtolower($log->aksi), 'delete'))
                                        <span class="badge bg-light-danger text-danger px-2 py-1">
                                            <i class="fa-solid fa-trash-can me-1"></i> {{ $log->aksi }}
                                        </span>
                                    @else
                                        <span class="badge bg-light-primary text-primary px-2 py-1">
                                            <i class="fa-solid fa-circle-info me-1"></i> {{ $log->aksi }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light-secondary text-secondary font-monospace px-2 py-1" style="font-size: 0.76rem;">
                                        <i class="fa-solid fa-table me-1 opacity-75"></i> {{ $log->nama_tabel }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-secondary">#{{ $log->id_record }}</span>
                                </td>
                                <td class="px-4">
                                    <span class="text-muted font-monospace" style="font-size: 0.8rem;">
                                        <i class="fa-solid fa-network-wired me-1 opacity-50"></i> {{ $log->ip_address ?? 'Unknown IP' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                        <p class="mb-1 fw-medium">Tidak ada catatan aktivitas pada tanggal tersebut.</p>
                                        <small class="opacity-75">Silakan pilih tanggal lain atau reset filter.</small>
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
@endsection