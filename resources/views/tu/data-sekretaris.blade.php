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
                <h4 class="fw-bold text-dark mb-1">Data Sekretaris Kelas</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Buat akun login sekretaris untuk setiap kelas dan atur penugasan kelasnya
                </p>
            </div>
            <div class="flex-shrink-0">
                <span class="badge bg-light-primary text-primary px-3 py-2" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-user-pen me-1"></i> Total {{ $data_sekretaris->count() }} Akun
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- ==================== KIRI: FORM TAMBAH AKUN SEKRETARIS ==================== -->
        <div class="col-lg-4">
            <div class="card mb-0">
                <div class="card-header py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-user-plus text-primary me-2"></i> Tambah Sekretaris Baru
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="/tu/tambah-sekretaris" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Rina Marlina (Sekre X IPA 1)" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username Login</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Contoh: sekre_xipa1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Kosongkan untuk generate otomatis">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Awal</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tautkan ke Kelas <span class="text-muted fw-normal">(Opsional)</span></label>
                            <select name="id_kelas" class="form-select">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($data_kelas as $kelas)
                                    <option value="{{ $kelas->id_kelas }}" {{ old('id_kelas') == $kelas->id_kelas ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})
                                        {{ $kelas->id_sekretaris ? '— Sudah terisi' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" style="font-size: 0.76rem;">Bisa langsung dipilih sekarang atau diatur nanti di menu Data Kelas.</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Akun Sekretaris
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ==================== KANAN: DAFTAR AKUN SEKRETARIS ==================== -->
        <div class="col-lg-8">
            <div class="card mb-0">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">
                        <i class="fa-solid fa-users text-primary me-2"></i> Daftar Akun Sekretaris
                    </h5>
                    <span class="badge bg-light-primary text-primary">
                        {{ $data_sekretaris->count() }} Akun
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="py-3 px-4" width="6%">No</th>
                                    <th class="py-3">Nama Sekretaris</th>
                                    <th class="py-3">Username</th>
                                    <th class="py-3">Kelas Dipegang</th>
                                    <th class="py-3 text-center">Status</th>
                                    <th class="py-3 text-center px-4" width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data_sekretaris as $index => $sekre)
                                    @php
                                        $kelasDipegang = $kelas_by_sekretaris->get($sekre->id_user);
                                    @endphp
                                    <tr>
                                        <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $sekre->nama }}</div>
                                            <small class="text-muted">{{ $sekre->email }}</small>
                                        </td>
                                        <td>
                                            <code class="text-primary fw-semibold">{{ $sekre->username }}</code>
                                        </td>
                                        <td>
                                            @if($kelasDipegang)
                                                <span class="badge bg-light-info text-info px-2 py-1" style="font-size: 0.78rem;">
                                                    <i class="fa-solid fa-chalkboard me-1"></i> {{ $kelasDipegang->nama_kelas }}
                                                </span>
                                            @else
                                                <span class="text-muted fst-italic">Belum ditautkan</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($sekre->status === 'Aktif')
                                                <span class="badge bg-light-success text-success px-3 py-1">Aktif</span>
                                            @else
                                                <span class="badge bg-light-secondary text-secondary px-3 py-1">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center px-4">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Sekretaris" data-bs-toggle="modal" data-bs-target="#modalEditSekre{{ $sekre->id_user }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>

                                                <form action="/tu/hapus-sekretaris/{{ $sekre->id_user }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun sekretaris {{ $sekre->nama }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Sekretaris">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="py-3">
                                                <i class="fa-solid fa-user-slash fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                                <p class="mb-0 fw-medium">Belum ada akun sekretaris kelas yang dibuat.</p>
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

<!-- ==================== MODAL EDIT AKUN SEKRETARIS ==================== -->
@foreach($data_sekretaris as $sekre)
    @php
        $kelasDipegang = $kelas_by_sekretaris->get($sekre->id_user);
    @endphp
    <div class="modal fade" id="modalEditSekre{{ $sekre->id_user }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Akun Sekretaris
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/tu/edit-sekretaris/{{ $sekre->id_user }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-start">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="{{ $sekre->nama }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username Login</label>
                            <input type="text" name="username" class="form-control" value="{{ $sekre->username }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $sekre->email }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Reset Password <span class="text-muted fw-normal">(Kosongkan jika tidak diubah)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Password baru...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kelas yang Dipegang</label>
                            <select name="id_kelas" class="form-select">
                                <option value="">-- Lepas / Belum Ditautkan ke Kelas --</option>
                                @foreach($data_kelas as $kelas)
                                    <option value="{{ $kelas->id_kelas }}" {{ $kelasDipegang?->id_kelas == $kelas->id_kelas ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }} (Tingkat {{ $kelas->tingkat }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-semibold">Status Akun</label>
                            <select name="status" class="form-select" required>
                                <option value="Aktif" {{ $sekre->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ $sekre->status === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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