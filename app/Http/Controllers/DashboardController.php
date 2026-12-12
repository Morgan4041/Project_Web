<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\PresensiGuru;
use App\Models\Pengumuman;
use App\Models\KalenderKhusus;
use App\Models\TindakLanjut;
use App\Models\Sanggahan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $sekarang  = Carbon::now('Asia/Jakarta');
        $hari_ini  = $sekarang->toDateString();
        $awalBulan = $sekarang->copy()->startOfMonth()->toDateString();
        $role_user = Auth::user()->role;

        $namaHariMap = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        $hari_indo = $namaHariMap[$sekarang->format('l')] ?? 'Senin';

        // 1. Ringkasan kehadiran guru hari ini (untuk TU & Kepala Sekolah)
        $total_guru = Guru::count();

        $guru_hadir = PresensiGuru::whereDate('tanggal', $hari_ini)
            ->whereIn('status', ['Hadir', 'Mengajar'])
            ->count();

        $guru_izin_sakit = PresensiGuru::whereDate('tanggal', $hari_ini)
            ->whereIn('status', ['Izin', 'Sakit', 'Dinas Luar', 'Izin/Sakit/Dinas'])
            ->count();

        $guru_tidak_hadir = PresensiGuru::whereDate('tanggal', $hari_ini)
            ->whereIn('status', [
                'Tidak Masuk',
                'Tanpa Keterangan',
                'Alpa',
                'Alpha',
                'Memberi Tugas',
                'Meninggalkan Kelas',
            ])
            ->count();

        $tindak_lanjut_pending = TindakLanjut::where('status', '!=', 'Selesai Ditangani')->count();
        $sanggahan_pending     = Sanggahan::where('status', 'Diajukan')->count();

        // 2. Ringkasan khusus peran Guru & Sekretaris
        $info_peran = [];

        if ($role_user === 'Guru') {
            $profilGuru = Guru::where('id_user', Auth::id())->first();
            if ($profilGuru) {
                $info_peran['jadwal_hari_ini'] = Jadwal::where('id_guru', $profilGuru->id_guru)
                    ->where('hari', $hari_indo)
                    ->where('status_jadwal', 'Aktif')
                    ->count();

                $info_peran['hadir_bulan_ini'] = PresensiGuru::where('id_guru', $profilGuru->id_guru)
                    ->whereBetween('tanggal', [$awalBulan, $hari_ini])
                    ->whereIn('status', ['Hadir', 'Mengajar'])
                    ->count();

                $info_peran['sanggahan_aktif'] = Sanggahan::where('status', 'Diajukan')
                    ->whereHas('presensiGuru', function ($q) use ($profilGuru) {
                        $q->where('id_guru', $profilGuru->id_guru);
                    })
                    ->count();
            }
        } elseif ($role_user === 'Sekretaris') {
            $kelasSekre = Kelas::where('id_sekretaris', Auth::id())->first();
            if ($kelasSekre) {
                $info_peran['nama_kelas'] = $kelasSekre->nama_kelas;

                $info_peran['total_mapel_hari_ini'] = Jadwal::where('id_kelas', $kelasSekre->id_kelas)
                    ->where('hari', $hari_indo)
                    ->where('status_jadwal', 'Aktif')
                    ->count();

                $info_peran['sudah_diabsen'] = PresensiGuru::whereDate('tanggal', $hari_ini)
                    ->whereHas('pertemuan.jadwal', function ($q) use ($kelasSekre) {
                        $q->where('id_kelas', $kelasSekre->id_kelas);
                    })
                    ->count();
            }
        }

        // 3. Pengumuman aktif sesuai rentang tanggal_mulai - tanggal_selesai
        $pengumuman = Pengumuman::with('pembuat')
            ->aktif()
            ->orderByDesc('tanggal_dibuat')
            ->orderByDesc('id_pengumuman')
            ->take(5)
            ->get();

        // 4. Agenda sekolah terdekat dari kalender_khusus
        $agenda_terdekat = KalenderKhusus::whereDate('tanggal_selesai', '>=', $hari_ini)
            ->orderBy('tanggal_mulai', 'asc')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'hari_ini',
            'hari_indo',
            'total_guru',
            'guru_hadir',
            'guru_izin_sakit',
            'guru_tidak_hadir',
            'tindak_lanjut_pending',
            'sanggahan_pending',
            'info_peran',
            'pengumuman',
            'agenda_terdekat'
        ));
    }
}