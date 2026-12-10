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
    <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Data Kelas</h4>
    <p class="text-muted mb-0" style="font-size: 14px;">Kelola tingkat, nama kelas, tahun ajaran, wali kelas, dan sekretaris kelas</p>
</div>

<div class="row g-4">
    <!-- ==================== KIRI: FORM TAMBAH KELAS BARU ==================== -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-circle-plus text-primary me-2"></i> Tambah Kelas Baru
                </h6>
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
                                <option value="{{ $guru->id_guru }}" {{ old('id_wali_kelas') == $guru->id_guru ? 'selected' : '' }}>
                                    {{ $guru->user->nama ?? 'Guru #' . $guru->id_guru }} {{ $guru->nip ? '(' . $guru->nip . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Sekretaris Kelas (Opsional)</label>
                        <select name="id_sekretaris" class="form-select">
                            <option value="">-- Pilih Akun Sekretaris --</option>
                            @foreach($data_sekretaris as $sekre)
                                @php
                                    $kelasTerpakai = $data_kelas->firstWhere('id_sekretaris', $sekre->id_user);
                                @endphp
                                <option value="{{ $sekre->id_user }}" {{ old('id_sekretaris') == $sekre->id_user ? 'selected' : '' }} {{ $kelasTerpakai ? 'disabled' : '' }}>
                                    {{ $sekre->nama }} ({{ $sekre->username }}) {{ $kelasTerpakai ? '- Sudah di ' . $kelasTerpakai->nama_kelas : '' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted" style="font-size: 12px;">1 akun sekretaris hanya dapat ditautkan ke 1 kelas.</small>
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
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-header bg-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-list-ul text-primary me-2"></i> Daftar Kelas Tersedia
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 14px;">
                        <thead class="bg-light text-uppercase text-muted" style="font-size: 11px; letter-spacing: 0.5px;">
                            <tr>
                                <th class="py-3 px-4" width="6%">No</th>
                                <th class="py-3">Nama Kelas</th>
                                <th class="py-3">Tingkat</th>
                                <th class="py-3">Tahun Ajaran</th>
                                <th class="py-3">Wali Kelas</th>
                                <th class="py-3">Sekretaris</th>
                                <th class="py-3 text-center" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data_kelas as $index => $kelas)
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $kelas->nama_kelas }}</td>
                                <td>
                                    <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #0891b2; font-weight: 600; padding: 5px 10px; border-radius: 6px;">
                                        Kelas {{ $kelas->tingkat }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $kelas->tahun_ajaran }}</td>
                                <td>
                                    @if($kelas->waliKelas?->user)
                                        <span class="text-dark fw-medium">
                                            <i class="fa-solid fa-user-tie text-primary me-1"></i> {{ $kelas->waliKelas->user->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted fst-italic">Belum diatur</span>
                                    @endif
                                </td>
                                <td>
                                    @if($kelas->sekretaris)
                                        <span class="badge bg-success bg-opacity-10 text-success px-2 py-1" style="border-radius: 6px;">
                                            <i class="fa-solid fa-user-check me-1"></i> {{ $kelas->sekretaris->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted fst-italic">Belum diatur</span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Tombol Edit Kelas -->
                                        <button type="button" class="btn btn-sm btn-light text-warning border shadow-sm" title="Edit & Tautkan Wali/Sekretaris" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalEditKelas{{ $kelas->id_kelas }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <!-- Tombol Hapus Kelas -->
                                        <form action="/tu/data-kelas/hapus/{{ $kelas->id_kelas }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kelas {{ $kelas->nama_kelas }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger border shadow-sm" title="Hapus Kelas" style="border-radius: 6px;">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- ==================== MODAL EDIT KELAS ==================== -->
                            <div class="modal fade" id="modalEditKelas{{ $kelas->id_kelas }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                                        <div class="modal-header border-bottom py-3">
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
                                                            <option value="{{ $guru->id_guru }}" {{ $kelas->id_wali_kelas == $guru->id_guru ? 'selected' : '' }}>
                                                                {{ $guru->user->nama ?? 'Guru #' . $guru->id_guru }} {{ $guru->nip ? '(' . $guru->nip . ')' : '' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-0">
                                                    <label class="form-label fw-semibold">Sekretaris Kelas</label>
                                                    <select name="id_sekretaris" class="form-select">
                                                        <option value="">-- Tidak Ada / Lepas Sekretaris --</option>
                                                        @foreach($data_sekretaris as $sekre)
                                                            @php
                                                                $kelasLain = $data_kelas->where('id_kelas', '!=', $kelas->id_kelas)->firstWhere('id_sekretaris', $sekre->id_user);
                                                            @endphp
                                                            <option value="{{ $sekre->id_user }}" {{ $kelas->id_sekretaris == $sekre->id_user ? 'selected' : '' }} {{ $kelasLain ? 'disabled' : '' }}>
                                                                {{ $sekre->nama }} ({{ $sekre->username }}) {{ $kelasLain ? '- Sudah di ' . $kelasLain->nama_kelas : '' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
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
                            <!-- ==================== END MODAL EDIT ==================== -->

                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-chalkboard fs-1 text-secondary mb-3 opacity-50"></i>
                                    <p class="mb-0 fw-medium">Belum ada data kelas yang terdaftar.</p>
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

@endsection