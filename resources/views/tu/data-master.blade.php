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
                    Data Master &bull; Tata Usaha
                </div>
                <h4 class="fw-bold text-dark mb-1">Data Master Guru</h4>
                <p class="text-muted mb-0" style="font-size: 0.88rem;">
                    Kelola profil kepegawaian guru beserta akun login dan status keaktifannya
                </p>
            </div>
            <button type="button" class="btn btn-primary d-inline-flex align-items-center fw-semibold px-3 py-2 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
                <i class="fa-solid fa-user-plus me-2"></i> Tambah Guru Baru
            </button>
        </div>
    </div>

    <!-- ==================== KARTU TABEL DATA GURU ==================== -->
    <div class="card mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 fw-bold text-dark">
                <i class="fa-solid fa-chalkboard-user text-primary me-2"></i> Daftar Guru Terdaftar
            </h5>
            <span class="badge bg-light-primary text-primary">
                {{ count($data_guru) }} Guru
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        <tr>
                            <th class="py-3 px-4" width="5%">No</th>
                            <th class="py-3">Nama Guru &amp; Email</th>
                            <th class="py-3">Username</th>
                            <th class="py-3">NIP</th>
                            <th class="py-3">No. HP</th>
                            <th class="py-3">Kepegawaian</th>
                            <th class="py-3 text-center">Status Akun</th>
                            <th class="py-3 text-center px-4" width="14%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_guru as $index => $guru)
                            <tr>
                                <td class="px-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $guru->user->nama ?? 'Akun Tidak Ditemukan' }}</div>
                                    <small class="text-muted">{{ $guru->user->email ?? '-' }}</small>
                                </td>
                                <td>
                                    <code class="text-primary fw-semibold">{{ $guru->user->username ?? '-' }}</code>
                                </td>
                                <td class="text-dark">{{ $guru->nip ?? '-' }}</td>
                                <td class="text-muted">{{ $guru->no_hp ?? '-' }}</td>
                                <td>
                                    @if($guru->status_kepegawaian)
                                        <span class="badge bg-light-info text-info px-2 py-1" style="font-size: 0.78rem;">
                                            {{ $guru->status_kepegawaian }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(($guru->user->status ?? 'Aktif') === 'Aktif')
                                        <span class="badge bg-light-success text-success px-3 py-1">Aktif</span>
                                    @else
                                        <span class="badge bg-light-secondary text-secondary px-3 py-1">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center px-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Tombol Edit -->
                                        <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Guru" data-bs-toggle="modal" data-bs-target="#modalEditGuru{{ $guru->id_guru }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="/tu/hapus-guru/{{ $guru->id_guru }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data guru {{ $guru->user->nama ?? '' }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Guru">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fa-solid fa-chalkboard-user fs-1 text-secondary mb-3 opacity-50 d-block"></i>
                                        <p class="mb-0 fw-medium">Belum ada data guru yang terdaftar.</p>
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

<!-- ==================== MODAL TAMBAH GURU (KARTU MULTI-INPUT) ==================== -->
@php
    $oldGuruRows = old('guru', [
        ['nama' => '', 'username' => '', 'email' => '', 'password' => 'guru123', 'nip' => '', 'no_hp' => '', 'status_kepegawaian' => '']
    ]);
@endphp

<div class="modal fade" id="modalTambahGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <form action="/tu/tambah-guru" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header border-bottom py-3 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-0">
                        <i class="fa-solid fa-user-plus text-primary me-2"></i> Tambah Data Guru &amp; Akun Login
                    </h5>
                    <small class="text-muted">Isi data satu guru atau klik tombol tambah di bawah untuk menginput beberapa guru sekaligus</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 text-start bg-light" style="overflow-y: auto;">
                <!-- Bar Kontrol Password Default -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 rounded-3 mb-3 bg-white border">
                    <div class="small text-muted">
                        <i class="fa-solid fa-key text-primary me-1"></i>
                        Password otomatis terisi saat menambah kartu guru baru:
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <label for="defaultPasswordInput" class="small fw-semibold text-dark mb-0 text-nowrap">Password Default:</label>
                        <input type="text" id="defaultPasswordInput" class="form-control form-control-sm fw-semibold text-primary" value="guru123" style="width: 130px;" placeholder="Min. 6 karakter">
                    </div>
                </div>

                <!-- Daftar Kartu Input Guru -->
                <div id="containerTambahGuru">
                    @foreach($oldGuruRows as $idx => $row)
                        <div class="card border shadow-none mb-3 baris-guru">
                            <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center">
                                <span class="badge bg-light-primary text-primary px-2 py-1" style="font-size: 0.76rem;">
                                    <i class="fa-solid fa-user-tie me-1"></i> Guru #<span class="nomor-baris">{{ $loop->iteration }}</span>
                                </span>
                                <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 fw-semibold btn-hapus-baris" style="font-size: 0.78rem;" {{ count($oldGuruRows) <= 1 ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-trash-can me-1"></i> Hapus Kartu
                                </button>
                            </div>
                            <div class="card-body p-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                                        <input type="text" name="guru[{{ $idx }}][nama]" class="form-control form-control-sm" value="{{ $row['nama'] ?? '' }}" placeholder="Contoh: Drs. Ahmad Fauzi, M.Pd" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Username Login <span class="text-danger">*</span></label>
                                        <input type="text" name="guru[{{ $idx }}][username]" class="form-control form-control-sm" value="{{ $row['username'] ?? '' }}" placeholder="Contoh: guru_ahmad" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="guru[{{ $idx }}][email]" class="form-control form-control-sm" value="{{ $row['email'] ?? '' }}" placeholder="ahmad@monitera.sch.id" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Password Awal <span class="text-danger">*</span></label>
                                        <input type="text" name="guru[{{ $idx }}][password]" class="form-control form-control-sm input-password-guru" value="{{ $row['password'] ?? 'guru123' }}" placeholder="Minimal 6 karakter" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold mb-1">NIP <span class="text-muted fw-normal">(Opsional)</span></label>
                                        <input type="text" name="guru[{{ $idx }}][nip]" class="form-control form-control-sm" value="{{ $row['nip'] ?? '' }}" placeholder="19850101...">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold mb-1">No. HP <span class="text-muted fw-normal">(Opsional)</span></label>
                                        <input type="text" name="guru[{{ $idx }}][no_hp]" class="form-control form-control-sm" value="{{ $row['no_hp'] ?? '' }}" placeholder="0812...">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold mb-1">Status Kepegawaian</label>
                                        <select name="guru[{{ $idx }}][status_kepegawaian]" class="form-select form-select-sm">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="PNS" {{ ($row['status_kepegawaian'] ?? '') === 'PNS' ? 'selected' : '' }}>PNS</option>
                                            <option value="PPPK" {{ ($row['status_kepegawaian'] ?? '') === 'PPPK' ? 'selected' : '' }}>PPPK</option>
                                            <option value="Honorer / GTT" {{ ($row['status_kepegawaian'] ?? '') === 'Honorer / GTT' ? 'selected' : '' }}>Honorer / GTT</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Tombol Tambah Guru Lainnya -->
                <button type="button" id="btnTambahBarisGuru" class="btn btn-outline-primary w-100 py-2 fw-semibold" style="border-style: dashed; border-width: 1.5px;">
                    <i class="fa-solid fa-plus-circle me-1"></i> Tambah Guru Lainnya
                </button>
            </div>

            <div class="modal-footer border-top bg-white d-flex justify-content-between align-items-center px-4">
                <span class="badge bg-light-secondary text-secondary px-3 py-2" id="infoJumlahGuru" style="font-size: 0.78rem;">
                    Total Input: <strong>{{ count($oldGuruRows) }}</strong> Guru
                </span>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4" id="btnSimpanSemuaGuru">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Semua Guru
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL EDIT GURU ==================== -->
@foreach($data_guru as $guru)
    <div class="modal fade" id="modalEditGuru{{ $guru->id_guru }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form action="/tu/edit-guru/{{ $guru->id_guru }}" method="POST" class="modal-content border-0 shadow">
                @csrf
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Data Guru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap &amp; Gelar</label>
                            <input type="text" name="nama" class="form-control" value="{{ $guru->user->nama ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username Login</label>
                            <input type="text" name="username" class="form-control" value="{{ $guru->user->username ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $guru->user->email ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">NIP</label>
                            <input type="text" name="nip" class="form-control" value="{{ $guru->nip }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ $guru->no_hp }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Kepegawaian</label>
                            <select name="status_kepegawaian" class="form-select">
                                <option value="">-- Pilih Status --</option>
                                <option value="PNS" {{ $guru->status_kepegawaian === 'PNS' ? 'selected' : '' }}>PNS</option>
                                <option value="PPPK" {{ $guru->status_kepegawaian === 'PPPK' ? 'selected' : '' }}>PPPK</option>
                                <option value="Honorer / GTT" {{ $guru->status_kepegawaian === 'Honorer / GTT' ? 'selected' : '' }}>Honorer / GTT</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Reset Password <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Akun Login</label>
                            <select name="status" class="form-select" required>
                                <option value="Aktif" {{ ($guru->user->status ?? 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ ($guru->user->status ?? '') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('containerTambahGuru');
    const btnTambahBaris = document.getElementById('btnTambahBarisGuru');
    const defaultPasswordInput = document.getElementById('defaultPasswordInput');
    const infoJumlahGuru = document.getElementById('infoJumlahGuru');
    let rowIndex = container.querySelectorAll('.baris-guru').length;

    function perbaruiNomorDanTombol() {
        const cards = container.querySelectorAll('.baris-guru');
        cards.forEach((card, index) => {
            const nomorSpan = card.querySelector('.nomor-baris');
            if (nomorSpan) nomorSpan.textContent = index + 1;

            const btnHapus = card.querySelector('.btn-hapus-baris');
            if (btnHapus) btnHapus.disabled = cards.length <= 1;
        });

        if (infoJumlahGuru) {
            infoJumlahGuru.innerHTML = `Total Input: <strong>${cards.length}</strong> Guru`;
        }
    }

    btnTambahBaris.addEventListener('click', function () {
        const defaultPass = defaultPasswordInput.value || 'guru123';
        const card = document.createElement('div');
        card.className = 'card border shadow-none mb-3 baris-guru';
        card.innerHTML = `
            <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="badge bg-light-primary text-primary px-2 py-1" style="font-size: 0.76rem;">
                    <i class="fa-solid fa-user-tie me-1"></i> Guru #<span class="nomor-baris"></span>
                </span>
                <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 fw-semibold btn-hapus-baris" style="font-size: 0.78rem;">
                    <i class="fa-solid fa-trash-can me-1"></i> Hapus Kartu
                </button>
            </div>
            <div class="card-body p-3">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="guru[${rowIndex}][nama]" class="form-control form-control-sm" placeholder="Contoh: Drs. Ahmad Fauzi, M.Pd" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Username Login <span class="text-danger">*</span></label>
                        <input type="text" name="guru[${rowIndex}][username]" class="form-control form-control-sm" placeholder="Contoh: guru_ahmad" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Email <span class="text-danger">*</span></label>
                        <input type="email" name="guru[${rowIndex}][email]" class="form-control form-control-sm" placeholder="ahmad@monitera.sch.id" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Password Awal <span class="text-danger">*</span></label>
                        <input type="text" name="guru[${rowIndex}][password]" class="form-control form-control-sm input-password-guru" value="${defaultPass}" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">NIP <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="guru[${rowIndex}][nip]" class="form-control form-control-sm" placeholder="19850101...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">No. HP <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="guru[${rowIndex}][no_hp]" class="form-control form-control-sm" placeholder="0812...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Status Kepegawaian</label>
                        <select name="guru[${rowIndex}][status_kepegawaian]" class="form-select form-select-sm">
                            <option value="">-- Pilih Status --</option>
                            <option value="PNS">PNS</option>
                            <option value="PPPK">PPPK</option>
                            <option value="Honorer / GTT">Honorer / GTT</option>
                        </select>
                    </div>
                </div>
            </div>
        `;

        container.appendChild(card);
        rowIndex++;
        perbaruiNomorDanTombol();

        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        const inputNamaBaru = card.querySelector('input[type="text"]');
        if (inputNamaBaru) inputNamaBaru.focus();
    });

    container.addEventListener('click', function (e) {
        const btnHapus = e.target.closest('.btn-hapus-baris');
        if (!btnHapus) return;

        const cards = container.querySelectorAll('.baris-guru');
        if (cards.length > 1) {
            btnHapus.closest('.baris-guru').remove();
            perbaruiNomorDanTombol();
        }
    });

    @if($errors->has('guru*'))
        const modalTambah = new bootstrap.Modal(document.getElementById('modalTambahGuru'));
        modalTambah.show();
    @endif
});
</script>
@endpush