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

    <!-- Notifikasi Error -->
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
                    Kontrol Akses &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Setel Kunci Presensi</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Atur rentang jam mulai hingga jam tutup akses input kehadiran oleh Sekretaris Kelas
                </p>
            </div>
            <div class="flex-shrink-0">
                <span class="badge bg-light-primary text-primary px-3 py-2" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-lock me-1"></i> Total {{ count($data_kunci) }} Aturan
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- ==================== KIRI: FORM KUNCI PRESENSI ==================== -->
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-lock text-danger me-2"></i> Form Kunci Presensi
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-light-primary color-primary py-2 px-3 mb-4" role="alert" style="font-size: 0.84rem; line-height: 1.5;">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Sekretaris hanya dapat menginput presensi di antara <strong>Jam Mulai</strong> dan <strong>Jam Tutup</strong> yang ditentukan. Di luar jam tersebut (atau tanggal yang sudah lewat), akses otomatis terkunci.
                    </div>

                    <form action="/tu/kunci-presensi" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Berlaku</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Target Kunci Presensi</label>
                            <select name="target" class="form-select" required>
                                <option value="Sekretaris" {{ old('target') == 'Sekretaris' ? 'selected' : '' }}>
                                    Presensi Kelas (Oleh Sekretaris)
                                </option>
                                <option value="Semua" {{ old('target') == 'Semua' ? 'selected' : '' }}>
                                    Semua Akses Input Harian
                                </option>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold text-success">Jam Mulai Absen</label>
                                <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', '07:00') }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold text-danger">Jam Tutup Absen</label>
                                <input type="time" name="jam_tutup" class="form-control" value="{{ old('jam_tutup', '15:00') }}" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Keterangan Tambahan</label>
                            <textarea name="keterangan" rows="3" class="form-control" placeholder="Contoh: Jadwal input presensi KBM reguler...">{{ old('keterangan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 fw-bold py-2">
                            <i class="fa-solid fa-lock me-2"></i> Simpan Aturan Kunci
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==================== KANAN: DAFTAR ATURAN KUNCI PRESENSI ==================== -->
        <div class="col-lg-8">
            <div class="card mb-0">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-list-check text-primary me-2"></i> Daftar Aturan Kunci Presensi
                    </h5>
                    <span class="badge bg-light-primary text-primary">
                        {{ count($data_kunci) }} Aturan
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="6%">No</th>
                                    <th class="py-3">Tanggal Berlaku</th>
                                    <th class="py-3">Rentang Jam Akses</th>
                                    <th class="py-3">Jenis Target</th>
                                    <th class="py-3">Keterangan</th>
                                    <th class="py-3 text-center px-4" width="12%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data_kunci as $index => $kunci)
                                    @php
                                        $idKunci = $kunci->id_kunci ?? $kunci->id_kunci_presensi ?? $kunci->id;
                                        $jamMulai = $kunci->jam_mulai ?? null;
                                        $jamBatas = $kunci->batas_waktu_input ?? $kunci->jam_tutup ?? $kunci->jam_batas ?? $kunci->batas_waktu ?? '-';
                                        $rawTarget = $kunci->jenis_pengguna ?? $kunci->target ?? 'Sekretaris';
                                        $targetLabel = $rawTarget === 'Sekretaris'
                                            ? 'Presensi Kelas (Oleh Sekretaris)'
                                            : ($rawTarget === 'Semua' ? 'Semua Akses Input Harian' : $rawTarget);

                                        $sekarang = \Carbon\Carbon::now('Asia/Jakarta');
                                        $waktuMulai = $jamMulai ? \Carbon\Carbon::parse($kunci->tanggal . ' ' . $jamMulai, 'Asia/Jakarta') : null;
                                        $batasWaktu = $jamBatas !== '-' ? \Carbon\Carbon::parse($kunci->tanggal . ' ' . $jamBatas, 'Asia/Jakarta') : null;

                                        $belumMulai = $waktuMulai && $sekarang->lessThan($waktuMulai);
                                        $sudahLewat = $batasWaktu ? $sekarang->greaterThanOrEqualTo($batasWaktu) : ($kunci->tanggal < $sekarang->toDateString());
                                    @endphp
                                    <tr>
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">
                                                {{ \Carbon\Carbon::parse($kunci->tanggal)->format('d M Y') }}
                                            </div>
                                            @if($sudahLewat)
                                                <span class="badge bg-light-danger text-danger mt-1" style="font-size: 0.72rem;">
                                                    <i class="fa-solid fa-lock me-1"></i> Sudah Terkunci
                                                </span>
                                            @elseif($belumMulai)
                                                <span class="badge bg-light-secondary text-secondary mt-1" style="font-size: 0.72rem;">
                                                    <i class="fa-regular fa-hourglass-half me-1"></i> Belum Dibuka
                                                </span>
                                            @else
                                                <span class="badge bg-light-success text-success mt-1" style="font-size: 0.72rem;">
                                                    <i class="fa-solid fa-lock-open me-1"></i> Sedang Dibuka
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($jamMulai)
                                                <span class="fw-semibold text-success">{{ substr($jamMulai, 0, 5) }}</span>
                                                <span class="text-muted mx-1">-</span>
                                            @endif
                                            <span class="fw-semibold text-danger">
                                                {{ $jamBatas !== '-' ? substr($jamBatas, 0, 5) . ' WIB' : '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light-primary text-primary px-2 py-1" style="font-size: 0.78rem;">
                                                {{ $targetLabel }}
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            {{ $kunci->keterangan ?: '-' }}
                                        </td>
                                        <td class="text-center px-4">
                                            <form action="/tu/kunci-presensi/{{ $idKunci }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus aturan jam akses presensi untuk tanggal {{ \Carbon\Carbon::parse($kunci->tanggal)->format('d/m/Y') }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus / Buka Kunci">
                                                    <i class="fa-solid fa-unlock"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="py-3">
                                                <i class="fa-solid fa-lock-open fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                                <p class="mb-0 fw-medium">Semua akses presensi saat ini sedang terbuka bebas.</p>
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
    </div>
</div>
@endsection