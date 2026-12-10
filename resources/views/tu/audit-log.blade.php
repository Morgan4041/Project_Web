@extends('layouts.app')

@section('content')

<!-- Judul Halaman & Form Filter Tanggal -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Riwayat Aktivitas Sistem</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Catatan otomatis (Audit Log) seluruh interaksi pengguna di dalam sistem</p>
    </div>

    <!-- Kotak Filter Tanggal -->
    <form action="{{ url('/tu/audit-log') }}" method="GET" class="d-flex align-items-center gap-2">
        <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
            <span class="input-group-text bg-white border-end-0 text-muted" style="font-size: 13px;">
                <i class="fa-regular fa-calendar-days text-primary"></i>
            </span>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control border-start-0 ps-0" style="font-size: 13.5px;">
        </div>
        <button type="submit" class="btn btn-primary px-3 shadow-sm" style="border-radius: 8px; font-size: 13.5px;">
            <i class="fa-solid fa-filter me-1"></i> Filter
        </button>
        @if(request('tanggal'))
            <a href="{{ url('/tu/audit-log') }}" class="btn btn-light border px-3 shadow-sm" style="border-radius: 8px; font-size: 13.5px;" title="Reset Filter">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        @endif
    </form>
</div>

<!-- Info Banner -->
<div class="alert alert-light border-0 shadow-sm d-flex align-items-center mb-4" style="border-radius: 12px; font-size: 13px;">
    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
        <i class="fa-solid fa-shield-halved fs-5"></i>
    </div>
    <div class="text-muted">
        Halaman ini merekam aksi penting yang dilakukan oleh pengguna untuk keperluan keamanan, pengawasan, dan pelacakan error. Data ini bersifat <strong>Read-Only</strong> (hanya baca).
    </div>
</div>

<!-- KARTU TABEL AUDIT LOG -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th class="py-3 px-4" width="5%">No</th>
                        <th class="py-3">Waktu Akses</th>
                        <th class="py-3">Pengguna</th>
                        <th class="py-3">Aksi</th>
                        <th class="py-3">Tabel Terkait</th>
                        <th class="py-3">ID Record</th>
                        <th class="py-3">IP Address</th>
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
                                <i class="fa-solid fa-user-shield text-primary me-2"></i>
                                {{ $log->user->nama ?? 'Sistem / Guest' }}
                            </div>
                            <small class="text-muted"><i class="fa-solid fa-id-badge me-1"></i> {{ $log->user->role ?? 'Sistem' }}</small>
                        </td>
                        <td>
                            @if(str_contains(strtolower($log->aksi), 'tambah') || str_contains(strtolower($log->aksi), 'create') || str_contains(strtolower($log->aksi), 'simpan'))
                                <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #059669; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                    <i class="fa-solid fa-plus me-1"></i> {{ $log->aksi }}
                                </span>
                            @elseif(str_contains(strtolower($log->aksi), 'edit') || str_contains(strtolower($log->aksi), 'update') || str_contains(strtolower($log->aksi), 'perbarui'))
                                <span class="badge" style="background: rgba(245, 158, 11, 0.15); color: #d97706; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> {{ $log->aksi }}
                                </span>
                            @elseif(str_contains(strtolower($log->aksi), 'hapus') || str_contains(strtolower($log->aksi), 'delete'))
                                <span class="badge" style="background: rgba(239, 68, 68, 0.15); color: #dc2626; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                    <i class="fa-solid fa-trash-can me-1"></i> {{ $log->aksi }}
                                </span>
                            @else
                                <span class="badge" style="background: rgba(59, 130, 246, 0.15); color: #2563eb; font-weight: 600; padding: 6px 10px; border-radius: 6px;">
                                    <i class="fa-solid fa-circle-info me-1"></i> {{ $log->aksi }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="background: rgba(15, 23, 42, 0.08); color: #334155; font-family: monospace; font-size: 12px; padding: 5px 8px; border-radius: 6px;">
                                <i class="fa-solid fa-table me-1 opacity-50"></i> {{ $log->nama_tabel }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-secondary">#{{ $log->id_record }}</div>
                        </td>
                        <td>
                            <div class="text-muted" style="font-family: monospace; font-size: 12px;">
                                <i class="fa-solid fa-network-wired me-1 opacity-50"></i> {{ $log->ip_address ?? 'Unknown IP' }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="py-4">
                                <i class="fa-solid fa-calendar-xmark fs-1 text-secondary mb-3 opacity-50"></i>
                                <p class="mb-0 fw-medium">Tidak ada catatan aktivitas pada tanggal tersebut.</p>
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

@endsection