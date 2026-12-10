<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Guru;
use App\Models\PresensiGuru;
use App\Models\Pengumuman;
use App\Models\KalenderKhusus;
use App\Models\TindakLanjut;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hari_ini = Carbon::now('Asia/Jakarta')->toDateString();
        $role_user = Auth::user()->role;

        // 1. Ringkasan kehadiran guru hari ini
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
                'Memberi Tugas',
                'Meninggalkan Kelas',
            ])
            ->count();

        $tindak_lanjut_pending = TindakLanjut::where('status', '!=', 'Selesai Ditangani')
            ->count();

        // 2. Pengumuman aktif sesuai target peran & rentang tanggal (jika ada)
        $colsPengumuman = Schema::hasTable('pengumuman') ? Schema::getColumnListing('pengumuman') : [];
        $tglUrut = in_array('tanggal_dibuat', $colsPengumuman) ? 'tanggal_dibuat' : 'id_pengumuman';

        $queryPengumuman = Pengumuman::with('pembuat');

        if (in_array('status', $colsPengumuman)) {
            $queryPengumuman->where('status', 'Aktif');
        }

        if (in_array('target_role', $colsPengumuman)) {
            $queryPengumuman->where(function ($q) use ($role_user) {
                $q->whereIn('target_role', ['Semua', $role_user])
                  ->orWhereNull('target_role');
            });
        }

        if (in_array('tanggal_mulai', $colsPengumuman)) {
            $queryPengumuman->where(function ($q) use ($hari_ini) {
                $q->whereDate('tanggal_mulai', '<=', $hari_ini)
                  ->orWhereNull('tanggal_mulai');
            });
        }

        if (in_array('tanggal_selesai', $colsPengumuman)) {
            $queryPengumuman->where(function ($q) use ($hari_ini) {
                $q->whereDate('tanggal_selesai', '>=', $hari_ini)
                  ->orWhereNull('tanggal_selesai');
            });
        }

        $pengumuman = $queryPengumuman->orderByDesc($tglUrut)
            ->take(5)
            ->get();

        // 3. Agenda sekolah terdekat dari kalender_khusus
        $agenda_terdekat = KalenderKhusus::whereDate('tanggal_selesai', '>=', $hari_ini)
            ->orderBy('tanggal_mulai', 'asc')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'hari_ini',
            'total_guru',
            'guru_hadir',
            'guru_izin_sakit',
            'guru_tidak_hadir',
            'tindak_lanjut_pending',
            'pengumuman',
            'agenda_terdekat'
        ));
    }
}