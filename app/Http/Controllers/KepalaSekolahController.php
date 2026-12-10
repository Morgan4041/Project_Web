<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\PresensiGuru;
use App\Models\Sanggahan;
use App\Models\AuditLog;

class KepalaSekolahController extends Controller
{
    public function dashboard(Request $request)
    {
        $hari_ini        = Carbon::now('Asia/Jakarta')->toDateString();
        $tanggal_mulai   = $request->input('tanggal_mulai', Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString());
        $tanggal_selesai = $request->input('tanggal_selesai', $hari_ini);

        $statusHadir = ['Hadir', 'Mengajar'];
        $statusTidakHadir = [
            'Memberi Tugas',
            'Meninggalkan Kelas',
            'Izin',
            'Sakit',
            'Dinas Luar',
            'Izin/Sakit/Dinas',
            'Tidak Masuk',
            'Tanpa Keterangan',
            'Alpa',
            'Alpha',
        ];

        // 1. Ringkasan 3 metrik utama
        $jumlah_guru = Guru::count();

        $jumlah_guru_hadir = PresensiGuru::whereBetween('tanggal', [$tanggal_mulai, $tanggal_selesai])
            ->whereIn('status', $statusHadir)
            ->count();

        $jumlah_guru_tidak_hadir = PresensiGuru::whereBetween('tanggal', [$tanggal_mulai, $tanggal_selesai])
            ->whereIn('status', $statusTidakHadir)
            ->count();

        // Hitung sanggahan menunggu persetujuan Kepsek
        $sanggahan_pending = Sanggahan::where('status', 'Diajukan')->count();

        // 2. Rekap berdasarkan tanggal
        $rekap_tanggal = PresensiGuru::select(
                'tanggal',
                DB::raw("SUM(CASE WHEN status IN ('Hadir','Mengajar') THEN 1 ELSE 0 END) as total_hadir"),
                DB::raw("SUM(CASE WHEN status NOT IN ('Hadir','Mengajar','Diganti Guru Lain') THEN 1 ELSE 0 END) as total_tidak_hadir"),
                DB::raw("COUNT(*) as total_pertemuan")
            )
            ->whereBetween('tanggal', [$tanggal_mulai, $tanggal_selesai])
            ->groupBy('tanggal')
            ->orderByDesc('tanggal')
            ->get();

        // 3. Rekap berdasarkan guru (diurutkan dari persentase kehadiran tertinggi)
        $rekap_guru = Guru::with('user')->get()->map(function ($guru) use ($tanggal_mulai, $tanggal_selesai, $statusHadir, $statusTidakHadir) {
            $guru->total_hadir = PresensiGuru::where('id_guru', $guru->id_guru)
                ->whereBetween('tanggal', [$tanggal_mulai, $tanggal_selesai])
                ->whereIn('status', $statusHadir)
                ->count();

            $guru->total_tidak_hadir = PresensiGuru::where('id_guru', $guru->id_guru)
                ->whereBetween('tanggal', [$tanggal_mulai, $tanggal_selesai])
                ->whereIn('status', $statusTidakHadir)
                ->count();

            $totalSesi = $guru->total_hadir + $guru->total_tidak_hadir;
            $guru->persentase = $totalSesi > 0 ? round(($guru->total_hadir / $totalSesi) * 100) : -1;

            return $guru;
        })->sortByDesc(function ($guru) {
            return [$guru->persentase, $guru->total_hadir];
        })->values();

        // 4. Rekap berdasarkan kelas
        $rekap_kelas = Kelas::with('waliKelas.user')->get()->map(function ($kelas) use ($tanggal_mulai, $tanggal_selesai, $statusHadir, $statusTidakHadir) {
            $base = PresensiGuru::whereBetween('tanggal', [$tanggal_mulai, $tanggal_selesai])
                ->whereHas('pertemuan.jadwal', function ($q) use ($kelas) {
                    $q->where('id_kelas', $kelas->id_kelas);
                });

            $kelas->total_hadir = (clone $base)->whereIn('status', $statusHadir)->count();
            $kelas->total_tidak_hadir = (clone $base)->whereIn('status', $statusTidakHadir)->count();
            return $kelas;
        });

        // 5. Data jadwal beserta riwayat pertemuan kronologis (Pertemuan 1, 2, dst.)
        $data_jadwal = Jadwal::with([
                'guru.user',
                'kelas',
                'pertemuan' => function ($query) {
                    $query->orderBy('tanggal', 'asc')->orderBy('id_pertemuan', 'asc');
                },
                'pertemuan.presensiGuru',
                'pertemuan.guru.user',
            ])
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('kepsek.dashboard-pemantauan', compact(
            'hari_ini',
            'tanggal_mulai',
            'tanggal_selesai',
            'jumlah_guru',
            'jumlah_guru_hadir',
            'jumlah_guru_tidak_hadir',
            'sanggahan_pending',
            'rekap_tanggal',
            'rekap_guru',
            'rekap_kelas',
            'data_jadwal'
        ));
    }

    public function indexSanggahan()
    {
        $daftar_sanggahan = Sanggahan::with([
                'guruPengaju',
                'kepsekValidator',
                'presensiGuru.pertemuan.jadwal.kelas',
            ])
            ->orderByRaw("FIELD(status, 'Diajukan', 'Disetujui', 'Ditolak')")
            ->orderByDesc('waktu_ajuan')
            ->get();

        return view('kepsek.sanggahan', compact('daftar_sanggahan'));
    }

    public function prosesSanggahan(Request $request, $id)
    {
        $request->validate([
            'status'           => 'required|in:Disetujui,Ditolak',
            'catatan_validasi' => 'nullable|string|max:500',
        ]);

        $sanggahan = Sanggahan::with('presensiGuru')->findOrFail($id);

        if ($sanggahan->status !== 'Diajukan') {
            return redirect('/kepsek/sanggahan')->with('error', 'Sanggahan ini sudah divalidasi.');
        }

        DB::transaction(function () use ($request, $sanggahan) {
            $presensi = $sanggahan->presensiGuru;
            $statusLama = $presensi->status;

            $sanggahan->update([
                'id_user_kepsek'   => Auth::id(),
                'status'           => $request->status,
                'waktu_validasi'   => now(),
                'catatan_validasi' => $request->catatan_validasi,
            ]);

            if ($request->status === 'Disetujui' && $sanggahan->status_diajukan) {
                $presensi->update([
                    'status' => $sanggahan->status_diajukan,
                ]);
            }

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Validasi Sanggahan (' . $request->status . ')',
                'nama_tabel' => 'sanggahan',
                'id_record'  => $sanggahan->id_sanggahan,
                'nilai_lama' => json_encode(['status_presensi' => $statusLama]),
                'nilai_baru' => json_encode(['status_presensi' => $presensi->status]),
                'keterangan' => $request->catatan_validasi,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

        return redirect('/kepsek/sanggahan')->with('success', 'Sanggahan guru berhasil divalidasi!');
    }
}