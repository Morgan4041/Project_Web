<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait CatatAktivitas
{
    protected static function bootCatatAktivitas()
    {
        static::created(function ($model) {
            self::rekamLog('Menambahkan Data Baru', $model, null, json_encode($model->getAttributes()));
        });

        static::updated(function ($model) {
            self::rekamLog('Memperbarui Data', $model, json_encode($model->getOriginal()), json_encode($model->getChanges()));
        });

        static::deleted(function ($model) {
            self::rekamLog('Menghapus Data', $model, json_encode($model->getAttributes()), null);
        });
    }

    protected static function rekamLog($aksi, $model, $nilaiLama = null, $nilaiBaru = null)
    {
        // Hindari error saat dijalankan via CLI/Seeder
        if (!Request::ip()) return;

        // Pemetaan nama tabel teknis ke Bahasa Universal yang ramah untuk pihak sekolah
        $pemetaanTabel = [
            'guru'             => 'Data Guru',
            'jadwal'           => 'Jadwal Pelajaran',
            'kalender_khusus'  => 'Kalender Akademik',
            'kelas'            => 'Data Kelas',
            'tindak_lanjut'    => 'Tindak Lanjut TU',
            'koreksi_presensi' => 'Pengajuan Koreksi Presensi',
            'kunci_presensi'   => 'Penguncian Presensi',
            'presensi_sekolah' => 'Presensi Sekolah',
            'presensi_kelas'   => 'Presensi Kelas',
            'pengumuman'       => 'Papan Pengumuman',
            'users'            => 'Akun Pengguna',
        ];

        $namaTabelMentah = $model->getTable();
        $namaTabelRamah  = $pemetaanTabel[$namaTabelMentah] ?? ucfirst($namaTabelMentah);

        AuditLog::create([
            'id_user'    => Auth::check() ? Auth::user()->id_user : (isset($model->id_user) ? $model->id_user : 12),
            'aksi'       => $aksi,
            'nama_tabel' => $namaTabelRamah,
            'id_record'  => $model->getKey(),
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => $nilaiBaru,
            'ip_address' => Request::ip(),
        ]);
    }
}