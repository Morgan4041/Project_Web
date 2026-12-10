# Monitera - Sistem Monitoring Kehadiran Guru

Aplikasi berbasis web yang dibangun menggunakan framework Laravel untuk memantau kehadiran guru, pengelolaan jadwal pelajaran, pengajuan sanggahan presensi, serta pencatatan tindak lanjut kelas.

## Spesifikasi & Kebutuhan Sistem
- PHP >= 8.3 (Laravel Framework)
- Database MySQL (`db_monitornew`)
- Web Server Lokal (Laragon / XAMPP)

## Pembagian Hak Akses Pengguna (Role)
1. Admin Tata Usaha (TU): Mengelola data master (guru, kelas, jadwal, akun sekretaris), kunci presensi, tindak lanjut, pengumuman, pengaturan sistem, dan audit log.
2. Kepala Sekolah: Memantau dashboard rekap kehadiran guru dan memvalidasi pengajuan sanggahan.
3. Guru: Melihat jadwal mengajar, riwayat kehadiran pribadi, dan mengajukan sanggahan presensi.
4. Sekretaris Kelas: Menginput data kehadiran guru pada setiap jam pelajaran di kelas.

## Cara Instalasi & Menjalankan Aplikasi
1. Atur koneksi database pada file `.env` dengan `DB_DATABASE=db_monitornew`.
2. Import file `db_monitornew.sql` ke dalam phpMyAdmin.
3. Jalankan perintah `php artisan serve` pada terminal dan akses `http://localhost:8000`.