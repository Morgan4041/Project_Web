<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PresensiSekolahController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\KalenderKhususController;
use App\Http\Controllers\KunciPresensiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\TindakLanjutController;
use App\Http\Controllers\KepalaSekolahController;
use App\Http\Controllers\SekretarisController;
use App\Http\Controllers\DashboardGuruController;
use App\Http\Controllers\RekapBulananController;

// =====================================================
// AUTHENTICATION ROUTES (GUEST)
// =====================================================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================================================
// PROTECTED ROUTES (HARUS LOGIN)
// =====================================================
Route::middleware('auth')->group(function () {

    // Dashboard & Akun Umum
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ubah-password', [AuthController::class, 'editPassword']);
    Route::post('/ubah-password', [AuthController::class, 'updatePassword']);

    // -------------------------------------------------
    // GRUP RUTE TATA USAHA (ROLE: TU)
    // -------------------------------------------------
    Route::middleware('role:TU')->prefix('tu')->group(function () {

        // 1. Data Master (tabel: guru & users, kelas)
        Route::get('/data-master', [GuruController::class, 'index']);
        Route::get('/tambah-guru', [GuruController::class, 'create']);
        Route::post('/tambah-guru', [GuruController::class, 'store']);
        Route::get('/edit-guru/{id}', [GuruController::class, 'edit']);
        Route::post('/edit-guru/{id}', [GuruController::class, 'update']);
        Route::delete('/hapus-guru/{id}', [GuruController::class, 'destroy']);

        // Data Master Sekretaris (tabel: users & kelas)
        Route::get('/data-sekretaris', [GuruController::class, 'indexSekretaris']);
        Route::post('/tambah-sekretaris', [GuruController::class, 'storeSekretaris']);
        Route::post('/edit-sekretaris/{id}', [GuruController::class, 'updateSekretaris']);
        Route::delete('/hapus-sekretaris/{id}', [GuruController::class, 'destroySekretaris']);

        Route::get('/data-kelas', [KelasController::class, 'index']);
        Route::post('/data-kelas', [KelasController::class, 'store']);
        Route::post('/data-kelas/{id}', [KelasController::class, 'update']);
        Route::delete('/data-kelas/hapus/{id}', [KelasController::class, 'destroy']);

        // 2. Jadwal (tabel: jadwal, kalender_khusus)
        Route::get('/data-jadwal', [JadwalController::class, 'index']);
        Route::get('/tambah-jadwal', [JadwalController::class, 'create']);
        Route::post('/tambah-jadwal', [JadwalController::class, 'store']);
        Route::get('/edit-jadwal/{id}', [JadwalController::class, 'edit']);
        Route::post('/edit-jadwal/{id}', [JadwalController::class, 'update']);
        Route::delete('/hapus-jadwal/{id}', [JadwalController::class, 'destroy']);

        Route::get('/kalender-khusus', [KalenderKhususController::class, 'index']);
        Route::post('/kalender-khusus', [KalenderKhususController::class, 'store']);
        Route::post('/kalender-khusus/{id}', [KalenderKhususController::class, 'update']);
        Route::delete('/kalender-khusus/{id}', [KalenderKhususController::class, 'destroy']);

        // 3. Presensi & Rekap Bulanan (tabel: presensi_guru, tindak_lanjut, kunci_presensi)
        Route::get('/presensi-guru', [PresensiSekolahController::class, 'index']);
        Route::get('/presensi-guru/tambah', [PresensiSekolahController::class, 'create']);
        Route::post('/presensi-guru/tambah', [PresensiSekolahController::class, 'store']);
        Route::get('/presensi-guru/edit/{id}', [PresensiSekolahController::class, 'edit']);
        Route::post('/presensi-guru/edit/{id}', [PresensiSekolahController::class, 'update']);
        Route::delete('/presensi-guru/hapus/{id}', [PresensiSekolahController::class, 'destroy']);

        Route::get('/rekap-bulanan', [RekapBulananController::class, 'index'])->name('tu.rekap-bulanan');
        Route::get('/rekap-bulanan/export', [RekapBulananController::class, 'exportExcel'])->name('tu.rekap-bulanan.export');

        Route::get('/tindak-lanjut', [TindakLanjutController::class, 'index']);
        Route::post('/tindak-lanjut', [TindakLanjutController::class, 'store']);
        Route::post('/tindak-lanjut/{id}', [TindakLanjutController::class, 'update']);

        Route::get('/kunci-presensi', [KunciPresensiController::class, 'index']);
        Route::post('/kunci-presensi', [KunciPresensiController::class, 'store']);
        Route::post('/kunci-presensi/{id}', [KunciPresensiController::class, 'update']);
        Route::delete('/kunci-presensi/{id}', [KunciPresensiController::class, 'destroy']);

        // 4. Pengaturan Sistem (tabel: pengaturan, audit_log, pengumuman)
        Route::get('/pengaturan', [PengaturanController::class, 'index']);
        Route::post('/pengaturan', [PengaturanController::class, 'store']);
        Route::post('/pengaturan/{id}', [PengaturanController::class, 'update']);
        Route::delete('/pengaturan/{id}', [PengaturanController::class, 'destroy']);

        Route::get('/audit-log', [AuditLogController::class, 'index']);

        Route::get('/pengumuman', [PengumumanController::class, 'index']);
        Route::post('/pengumuman', [PengumumanController::class, 'store']);
        Route::post('/pengumuman/{id}', [PengumumanController::class, 'update']);
        Route::delete('/pengumuman/{id}', [PengumumanController::class, 'destroy']);
    });

    // -------------------------------------------------
    // GRUP RUTE KEPALA SEKOLAH (ROLE: Kepala Sekolah)
    // -------------------------------------------------
    Route::middleware('role:Kepala Sekolah')->prefix('kepsek')->group(function () {
        Route::get('/dashboard', [KepalaSekolahController::class, 'dashboard']);
        Route::get('/rekap-bulanan', [RekapBulananController::class, 'index'])->name('kepsek.rekap-bulanan');
        Route::get('/rekap-bulanan/export', [RekapBulananController::class, 'exportExcel'])->name('kepsek.rekap-bulanan.export');
        Route::get('/sanggahan', [KepalaSekolahController::class, 'indexSanggahan']);
        Route::post('/sanggahan/{id}', [KepalaSekolahController::class, 'prosesSanggahan']);
    });

    // -------------------------------------------------
    // GRUP RUTE SEKRETARIS (ROLE: Sekretaris)
    // -------------------------------------------------
    Route::middleware('role:Sekretaris')->prefix('sekretaris')->group(function () {
        Route::get('/presensi-kelas', [SekretarisController::class, 'index']);
        Route::post('/presensi-kelas', [SekretarisController::class, 'store']);
    });

    // -------------------------------------------------
    // GRUP RUTE GURU (ROLE: Guru)
    // -------------------------------------------------
    Route::middleware('role:Guru')->prefix('guru')->group(function () {
        Route::get('/jadwal-saya', [DashboardGuruController::class, 'jadwalSaya']);
        Route::get('/kehadiran-saya', [DashboardGuruController::class, 'kehadiranSaya']);

        // Sanggahan Presensi Guru (tabel: sanggahan -> presensi_guru)
        Route::get('/sanggahan', [DashboardGuruController::class, 'indexSanggahan']);
        Route::get('/sanggahan/tambah', [DashboardGuruController::class, 'createSanggahan']);
        Route::post('/sanggahan', [DashboardGuruController::class, 'storeSanggahan']);
    });
});

// =====================================================
// ROUTE CADANGAN AKSES FILE STORAGE (BUKTI SANGGAHAN)
// =====================================================
Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {
    $path = storage_path('app/public/' . $folder . '/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
});