@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="row justify-content-center py-2">
        <div class="col-12 col-md-8 col-lg-5">

            <!-- Header Judul -->
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light-primary text-primary mb-3" style="width: 56px; height: 56px;">
                    <i class="fa-solid fa-user-lock fs-4"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">Ubah Password Akun</h4>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.</p>
            </div>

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
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Gagal memperbarui password:
                    </div>
                    <ul class="mb-0 ps-3" style="font-size: 0.88rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Kartu Form Ubah Password -->
            <div class="card" style="border-top: 3px solid #162447;">
                <div class="card-body p-4">
                    <form action="/ubah-password" method="POST">
                        @csrf

                        <!-- Password Saat Ini -->
                        <div class="mb-3 pb-3 border-bottom">
                            <label for="current_password" class="form-label fw-semibold text-dark" style="font-size: 0.85rem;">Password Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <input type="password" id="current_password" name="current_password" class="form-control border-start-0 border-end-0" placeholder="Masukkan password lama" required>
                                <button type="button" class="btn btn-outline-secondary border-start-0" style="border-color: #dce7f1;" onclick="togglePass('current_password', this)" title="Tampilkan/Sembunyikan">
                                    <i class="fa-regular fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Password Baru -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold text-dark" style="font-size: 0.85rem;">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-primary">
                                    <i class="fa-solid fa-key"></i>
                                </span>
                                <input type="password" id="password" name="password" class="form-control border-start-0 border-end-0" placeholder="Minimal 6 karakter" minlength="6" required>
                                <button type="button" class="btn btn-outline-secondary border-start-0" style="border-color: #dce7f1;" onclick="togglePass('password', this)" title="Tampilkan/Sembunyikan">
                                    <i class="fa-regular fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Ulangi Password Baru -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold text-dark" style="font-size: 0.85rem;">Ulangi Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-success">
                                    <i class="fa-solid fa-check-double"></i>
                                </span>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control border-start-0 border-end-0" placeholder="Ketik ulang password baru" minlength="6" required>
                                <button type="button" class="btn btn-outline-secondary border-start-0" style="border-color: #dce7f1;" onclick="togglePass('password_confirmation', this)" title="Tampilkan/Sembunyikan">
                                    <i class="fa-regular fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Tombol Simpan & Batal -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold py-2">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Perbarui Password
                            </button>
                            <a href="/dashboard" class="btn btn-light text-muted fw-semibold py-2">
                                Batal &amp; Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePass(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush