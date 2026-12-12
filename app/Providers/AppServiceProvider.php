<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Sanggahan;
use App\Models\TindakLanjut;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\PresensiGuru;
use App\Models\KalenderKhusus;
use App\Models\Guru;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $badgeSanggahanPending    = 0;
            $badgeTindakLanjutPending = 0;
            $badgeBelumAbsenSekre     = 0;
            $badgeSanggahanGuru       = 0;

            if (Auth::check()) {
                $user = Auth::user();
                $role = $user->role;

                if ($role === 'Kepala Sekolah' && Schema::hasTable('sanggahan')) {
                    $badgeSanggahanPending = Sanggahan::where('status', 'Diajukan')->count();
                } elseif ($role === 'TU' && Schema::hasTable('tindak_lanjut')) {
                    $badgeTindakLanjutPending = TindakLanjut::where('status', '!=', 'Selesai Ditangani')->count();
                } elseif ($role === 'Sekretaris' && Schema::hasTable('kelas') && Schema::hasTable('jadwal')) {
                    $sekarang = Carbon::now('Asia/Jakarta');
                    $hariIni  = $sekarang->toDateString();

                    $namaHariMap = [
                        'Monday'    => 'Senin',
                        'Tuesday'   => 'Selasa',
                        'Wednesday' => 'Rabu',
                        'Thursday'  => 'Kamis',
                        'Friday'    => 'Jumat',
                        'Saturday'  => 'Sabtu',
                    ];
                    $hariIndo = $namaHariMap[$sekarang->format('l')] ?? null;

                    // Cek apakah hari ini masuk Kalender Khusus (Libur / Agenda Non-KBM)
                    $isHariKhusus = false;
                    if (Schema::hasTable('kalender_khusus')) {
                        if (Schema::hasColumn('kalender_khusus', 'tanggal_mulai') && Schema::hasColumn('kalender_khusus', 'tanggal_selesai')) {
                            $isHariKhusus = KalenderKhusus::whereDate('tanggal_mulai', '<=', $hariIni)
                                ->whereDate('tanggal_selesai', '>=', $hariIni)
                                ->exists();
                        } elseif (Schema::hasColumn('kalender_khusus', 'tanggal')) {
                            $isHariKhusus = KalenderKhusus::whereDate('tanggal', $hariIni)->exists();
                        }
                    }

                    if ($hariIndo && !$isHariKhusus) {
                        $kelas = Kelas::where('id_sekretaris', $user->id_user)->first();
                        if ($kelas) {
                            $totalMapel = Jadwal::where('id_kelas', $kelas->id_kelas)
                                ->where('hari', $hariIndo)
                                ->where('status_jadwal', 'Aktif')
                                ->count();

                            $sudahAbsen = PresensiGuru::whereDate('tanggal', $hariIni)
                                ->whereHas('pertemuan.jadwal', function ($q) use ($kelas) {
                                    $q->where('id_kelas', $kelas->id_kelas);
                                })
                                ->count();

                            $badgeBelumAbsenSekre = max(0, $totalMapel - $sudahAbsen);
                        }
                    }
                } elseif ($role === 'Guru' && Schema::hasTable('guru') && Schema::hasTable('sanggahan')) {
                    $guru = Guru::where('id_user', $user->id_user)->first();
                    if ($guru) {
                        $badgeSanggahanGuru = Sanggahan::where('status', 'Diajukan')
                            ->whereHas('presensiGuru', function ($q) use ($guru) {
                                $q->where('id_guru', $guru->id_guru);
                            })
                            ->count();
                    }
                }
            }

            $view->with([
                'badgeSanggahanPending'    => $badgeSanggahanPending,
                'badgeTindakLanjutPending' => $badgeTindakLanjutPending,
                'badgeBelumAbsenSekre'     => $badgeBelumAbsenSekre,
                'badgeSanggahanGuru'       => $badgeSanggahanGuru,
            ]);
        });
    }
}