@extends('layouts.app')

@section('content')

<div class="row justify-content-center py-2">
    <div class="col-md-7 col-lg-5">

        <!-- Header Ikon & Judul -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px; background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                <i class="fa-solid fa-user-lock fs-4"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Ubah Password Akun</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Ganti password bawaan Anda demi keamanan data akun</p>
        </div>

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
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <strong>Gagal memperbarui password:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Kartu Form Ubah Password -->
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 14px;">
            <!-- Garis Aksen Gradasi Atas -->
            <div style="height: 5px; background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);"></div>

            <div class="card-body p-4 p-md-5">
                <form action="/ubah-password" method="POST">
                    @csrf

                    <!-- Password Saat Ini -->
                    <div class="mb-4 pb-3 border-bottom">
                        <label class="form-label fw-semibold text-dark small">Password Saat Ini</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" id="current_password" name="current_password" class="form-control bg-light border-start-0 border-end-0" placeholder="Masukkan password lama" required>
                            <button type="button" class="input-group-text bg-light border-start-0 text-muted" onclick="togglePass('current_password', this)" title="Tampilkan/Sembunyikan">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Password Baru -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-primary">
                                <i class="fa-solid fa-key"></i>
                            </span>
                            <input type="password" id="password" name="password" class="form-control bg-light border-start-0 border-end-0" placeholder="Minimal 6 karakter" minlength="6" required>
                            <button type="button" class="input-group-text bg-light border-start-0 text-muted" onclick="togglePass('password', this)" title="Tampilkan/Sembunyikan">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Ulangi Password Baru -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark small">Ulangi Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-success">
                                <i class="fa-solid fa-check-double"></i>
                            </span>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control bg-light border-start-0 border-end-0" placeholder="Ketik ulang password baru" minlength="6" required>
                            <button type="button" class="input-group-text bg-light border-start-0 text-muted" onclick="togglePass('password_confirmation', this)" title="Tampilkan/Sembunyikan">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Simpan -->
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Perbarui Password
                    </button>

                    <!-- Link Batal -->
                    <div class="text-center">
                        <a href="/dashboard" class="text-decoration-none text-muted small fw-medium">
                            Batal &amp; Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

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

@endsection