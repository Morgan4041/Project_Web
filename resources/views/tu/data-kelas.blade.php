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

    <!-- ==================== HEADER HALAMAN ==================== -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.06em;">
                    Data Master &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Data Kelas</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Kelola tingkat, nama kelas, tahun ajaran, wali kelas, dan sekretaris kelas
                </p>
            </div>
            <div class="flex-shrink-0">
                <span class="badge bg-light-primary text-primary px-3 py-2" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-chalkboard me-1"></i> Total {{ count($data_kelas) }} Kelas
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- ==================== KIRI: FORM TAMBAH KELAS BARU ==================== -->
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-circle-plus text-primary me-2"></i> Tambah Kelas Baru
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="/tu/data-kelas" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas') }}" placeholder="Contoh: XII IPA 1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tingkat</label>
                            <select name="tingkat" class="form-select" required>
                                <option value="">-- Pilih Tingkat --</option>
                                <option value="10" {{ old('tingkat') == '10' ? 'selected' : '' }}>Kelas 10 (X)</option>
                                <option value="11" {{ old('tingkat') == '11' ? 'selected' : '' }}>Kelas 11 (XI)</option>
                                <option value="12" {{ old('tingkat') == '12' ? 'selected' : '' }}>Kelas 12 (XII)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', '2026/2027') }}" placeholder="Contoh: 2026/2027" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Wali Kelas (Opsional)</label>
                            <select name="id_wali_kelas" class="form-select">
                                <option value="">-- Pilih Wali Kelas --</option>
                                @foreach($data_guru as $guru)
                                    @if(($guru->user->status ?? 'Aktif') === 'Aktif')
                                        <option value="{{ $guru->id_guru }}" {{ old('id_wali_kelas') == $guru->id_guru ? 'selected' : '' }}>
                                            {{ $guru->user->nama ?? 'Guru #' . $guru->id_guru }} {{ $guru->nip ? '(' . $guru->nip . ')' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Sekretaris Kelas (Opsional)</label>
                            <select name="id_sekretaris" class="form-select">
                                <option value="">-- Pilih Akun Sekretaris --</option>
                                @foreach($data_sekretaris as $sekre)
                                    @if(($sekre->status ?? 'Aktif') === 'Aktif')
                                        @php
                                            $kelasTerpakai = $data_kelas->firstWhere('id_sekretaris', $sekre->id_user);
                                        @endphp
                                        <option value="{{ $sekre->id_user }}" {{ old('id_sekretaris') == $sekre->id_user ? 'selected' : '' }} {{ $kelasTerpakai ? 'disabled' : '' }}>
                                            {{ $sekre->nama }} ({{ $sekre->username }}) {{ $kelasTerpakai ? '- Sudah di ' . $kelasTerpakai->nama_kelas : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size: 0.76rem;">1 akun sekretaris aktif hanya dapat ditautkan ke 1 kelas.</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Kelas
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==================== KANAN: DAFTAR KELAS TERSEDIA ==================== -->
        <div class="col-lg-8">
            <div class="card mb-0">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-list-ul text-primary me-2"></i> Daftar Kelas Tersedia
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="6%">No</th>
                                    <th class="py-3">Nama Kelas</th>
                                    <th class="py-3">Tingkat</th>
                                    <th class="py-3">Tahun Ajaran</th>
                                    <th class="py-3">Wali Kelas</th>
                                    <th class="py-3">Sekretaris</th>
                                    <th class="py-3 text-center px-4" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data_kelas as $index => $kelas)
                                    <tr>
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td class="fw-bold text-dark">{{ $kelas->nama_kelas }}</td>
                                        <td>
                                            <span class="badge bg-light-info text-info px-2 py-1" style="font-size: 0.78rem;">
                                                Kelas {{ $kelas->tingkat }}
                                            </span>
                                        </td>
                                        <td class="text-muted">{{ $kelas->tahun_ajaran }}</td>
                                        <td>
                                            @if($kelas->waliKelas?->user)
                                                @php $waliNonaktif = ($kelas->waliKelas->user->status ?? 'Aktif') !== 'Aktif'; @endphp
                                                <span class="text-dark fw-medium">
                                                    <i class="fa-solid fa-user-tie text-primary me-1"></i> {{ $kelas->waliKelas->user->nama }}
                                                </span>
                                                @if($waliNonaktif)
                                                    <span class="badge bg-light-danger text-danger ms-1" style="font-size: 0.68rem;">Nonaktif</span>
                                                @endif
                                            @else
                                                <span class="text-muted fst-italic">Belum diatur</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($kelas->sekretaris)
                                                @php $sekreNonaktif = ($kelas->sekretaris->status ?? 'Aktif') !== 'Aktif'; @endphp
                                                @if($sekreNonaktif)
                                                    <span class="badge bg-light-danger text-danger px-2 py-1" title="Akun sekretaris ini berstatus Nonaktif">
                                                        <i class="fa-solid fa-user-slash me-1"></i> {{ $kelas->sekretaris->nama }} (Nonaktif)
                                                    </span>
                                                @else
                                                    <span class="badge bg-light-success text-success px-2 py-1">
                                                        <i class="fa-solid fa-user-check me-1"></i> {{ $kelas->sekretaris->nama }}
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-muted fst-italic">Belum diatur</span>
                                            @endif
                                        </td>
                                        <td class="text-center px-4">
                                            <div class="d-flex justify-content-center gap-1">
                                                <!-- Tombol Edit Kelas -->
                                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit & Tautkan Wali/Sekretaris" data-bs-toggle="modal" data-bs-target="#modalEditKelas{{ $kelas->id_kelas }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>

                                                <!-- Tombol Hapus Kelas -->
                                                <form action="/tu/data-kelas/hapus/{{ $kelas->id_kelas }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kelas {{ $kelas->nama_kelas }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Kelas">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <div class="py-3">
                                                <i class="fa-solid fa-chalkboard fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                                <p class="mb-0 fw-medium">Belum ada data kelas yang terdaftar.</p>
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

<!-- ==================== MODAL EDIT KELAS ==================== -->
@foreach($data_kelas as $kelas)
    <div class="modal fade" id="modalEditKelas{{ $kelas->id_kelas }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Kelas {{ $kelas->nama_kelas }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/data-kelas/{{ $kelas->id_kelas }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" value="{{ $kelas->nama_kelas }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tingkat</label>
                            <select name="tingkat" class="form-select" required>
                                <option value="10" {{ $kelas->tingkat == 10 ? 'selected' : '' }}>Kelas 10 (X)</option>
                                <option value="11" {{ $kelas->tingkat == 11 ? 'selected' : '' }}>Kelas 11 (XI)</option>
                                <option value="12" {{ $kelas->tingkat == 12 ? 'selected' : '' }}>Kelas 12 (XII)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control" value="{{ $kelas->tahun_ajaran }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Wali Kelas</label>
                            <select name="id_wali_kelas" class="form-select">
                                <option value="">-- Tidak Ada / Lepas Wali Kelas --</option>
                                @foreach($data_guru as $guru)
                                    @php
                                        $isWaliAktif = ($guru->user->status ?? 'Aktif') === 'Aktif';
                                        $isWaliSelected = $kelas->id_wali_kelas == $guru->id_guru;
                                    @endphp
                                    @if($isWaliAktif || $isWaliSelected)
                                        <option value="{{ $guru->id_guru }}" {{ $isWaliSelected ? 'selected' : '' }}>
                                            {{ $guru->user->nama ?? 'Guru #' . $guru->id_guru }}{{ $guru->nip ? ' (' . $guru->nip . ')' : '' }}{{ !$isWaliAktif ? ' — [Akun Nonaktif]' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Sekretaris Kelas</label>
                            <select name="id_sekretaris" class="form-select">
                                <option value="">-- Tidak Ada / Lepas Sekretaris --</option>
                                @foreach($data_sekretaris as $sekre)
                                    @php
                                        $isSekreAktif = ($sekre->status ?? 'Aktif') === 'Aktif';
                                        $isSekreSelected = $kelas->id_sekretaris == $sekre->id_user;
                                        $kelasLain = $data_kelas->where('id_kelas', '!=', $kelas->id_kelas)->firstWhere('id_sekretaris', $sekre->id_user);
                                    @endphp
                                    @if($isSekreAktif || $isSekreSelected)
                                        <option value="{{ $sekre->id_user }}" {{ $isSekreSelected ? 'selected' : '' }} {{ $kelasLain ? 'disabled' : '' }}>
                                            {{ $sekre->nama }} ({{ $sekre->username }}){{ !$isSekreAktif ? ' — [Akun Nonaktif]' : '' }}{{ $kelasLain ? ' - Sudah di ' . $kelasLain->nama_kelas : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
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