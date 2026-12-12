<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\PresensiGuru;
use App\Models\Sanggahan;
use App\Models\Pengaturan;
use App\Models\AuditLog;

class DashboardGuruController extends Controller
{
    private function getGuruLogin()
    {
        return Guru::where('id_user', Auth::id())->first();
    }

    public function jadwalSaya()
    {
        $guru = $this->getGuruLogin();
        $jadwal_saya = $guru
            ? Jadwal::with([
                'kelas',
                'pertemuan' => function ($query) {
                    $query->orderBy('tanggal', 'asc')->orderBy('id_pertemuan', 'asc');
                },
                'pertemuan.presensiGuru',
                'pertemuan.guru.user',
            ])
                ->where('id_guru', $guru->id_guru)
                ->where('status_jadwal', 'Aktif')
                ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        return view('guru.jadwal-saya', compact('jadwal_saya'));
    }

    public function kehadiranSaya(Request $request)
    {
        $guru = $this->getGuruLogin();
        $sekarang = Carbon::now('Asia/Jakarta');

        $daftar_bulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $presensiList = collect();
        $sanggahan_map = collect();

        if ($guru) {
            $presensiList = PresensiGuru::with(['pertemuan.jadwal.kelas', 'penginput'])
                ->where('id_guru', $guru->id_guru)
                ->orderBy('tanggal', 'asc')
                ->orderBy('id_presensi_guru', 'asc')
                ->get();

            // Hitung urutan "Pertemuan ke-X" dari keseluruhan riwayat jadwal agar tetap akurat saat difilter per bulan
            $counterPerJadwal = [];
            foreach ($presensiList as $item) {
                $idJadwal = $item->pertemuan->id_jadwal ?? null;
                if ($idJadwal) {
                    $counterPerJadwal[$idJadwal] = ($counterPerJadwal[$idJadwal] ?? 0) + 1;
                    $item->nomor_pertemuan = $counterPerJadwal[$idJadwal];
                } else {
                    $item->nomor_pertemuan = null;
                }
            }

            if ($presensiList->isNotEmpty()) {
                $sanggahan_map = Sanggahan::where('id_user_guru', Auth::id())
                    ->whereIn('id_presensi_guru', $presensiList->pluck('id_presensi_guru'))
                    ->orderByDesc('waktu_ajuan')
                    ->get()
                    ->keyBy('id_presensi_guru');
            }
        }

        // Daftar tahun yang tersedia dari data presensi + tahun berjalan
        $daftar_tahun = $presensiList
            ->map(fn ($item) => (int) Carbon::parse($item->tanggal)->format('Y'))
            ->push((int) $sekarang->year)
            ->unique()
            ->sortDesc()
            ->values();

        // Jika halaman dibuka pertama kali tanpa parameter filter dan bulan berjalan kosong, otomatis arahkan ke bulan terakhir yang memiliki catatan
        if (!$request->has('bulan') && !$request->has('tahun')) {
            $adaBulanIni = $presensiList->contains(function ($item) use ($sekarang) {
                $tgl = Carbon::parse($item->tanggal);
                return (int) $tgl->month === (int) $sekarang->month && (int) $tgl->year === (int) $sekarang->year;
            });

            if (!$adaBulanIni && $presensiList->isNotEmpty()) {
                $terbaru = Carbon::parse($presensiList->last()->tanggal);
                $bulan_terpilih = (string) $terbaru->month;
                $tahun_terpilih = (string) $terbaru->year;
            } else {
                $bulan_terpilih = (string) $sekarang->month;
                $tahun_terpilih = (string) $sekarang->year;
            }
        } else {
            $bulan_terpilih = (string) $request->input('bulan', $sekarang->month);
            $tahun_terpilih = (string) $request->input('tahun', $sekarang->year);
        }

        $kategori_status = (string) $request->input('kategori', 'semua');

        // Filter berdasarkan bulan dan tahun terlebih dahulu untuk statistik periode
        $presensiPeriode = $presensiList->filter(function ($item) use ($bulan_terpilih, $tahun_terpilih) {
            $tgl = Carbon::parse($item->tanggal);

            if ($tahun_terpilih !== 'semua' && (int) $tgl->year !== (int) $tahun_terpilih) {
                return false;
            }

            if ($bulan_terpilih !== 'semua' && (int) $tgl->month !== (int) $bulan_terpilih) {
                return false;
            }

            return true;
        });

        // Hitung 4 kartu ringkasan pada periode terpilih
        $statusHadirGroup = ['Mengajar', 'Hadir', 'Diganti Guru Lain'];
        $statusIzinGroup  = ['Izin', 'Sakit', 'Dinas Luar', 'Memberi Tugas'];
        $statusAlpaGroup  = ['Tanpa Keterangan', 'Meninggalkan Kelas', 'Alpa', 'Alpha'];

        $totalSesi  = $presensiPeriode->count();
        $totalHadir = $presensiPeriode->whereIn('status', $statusHadirGroup)->count();
        $totalIzin  = $presensiPeriode->whereIn('status', $statusIzinGroup)->count();
        $totalAlpa  = $presensiPeriode->whereIn('status', $statusAlpaGroup)->count();
        $persentase = $totalSesi > 0 ? round(($totalHadir / $totalSesi) * 100, 1) : 0;

        $ringkasan = [
            'total_sesi'  => $totalSesi,
            'total_hadir' => $totalHadir,
            'total_izin'  => $totalIzin,
            'total_alpa'  => $totalAlpa,
            'persentase'  => $persentase,
        ];

        // Terapkan filter kategori status untuk tampilan tabel
        $kehadiran_saya = $presensiPeriode
            ->filter(function ($item) use ($kategori_status, $statusHadirGroup, $statusIzinGroup, $statusAlpaGroup) {
                if ($kategori_status === 'hadir') {
                    return in_array($item->status, $statusHadirGroup);
                }
                if ($kategori_status === 'izin') {
                    return in_array($item->status, $statusIzinGroup);
                }
                if ($kategori_status === 'alpa') {
                    return in_array($item->status, $statusAlpaGroup);
                }
                return true;
            })
            ->sortByDesc(function ($item) {
                return [$item->tanggal, $item->id_presensi_guru];
            })
            ->values();

        $batas_hari_sanggahan = (int) Pengaturan::ambil('batas_hari_sanggahan', 7);

        return view('guru.kehadiran-saya', compact(
            'kehadiran_saya',
            'ringkasan',
            'daftar_bulan',
            'daftar_tahun',
            'bulan_terpilih',
            'tahun_terpilih',
            'kategori_status',
            'sanggahan_map',
            'batas_hari_sanggahan'
        ));
    }

    public function indexSanggahan()
    {
        $guru = $this->getGuruLogin();

        $riwayat_sanggahan = Sanggahan::with(['presensiGuru.pertemuan.jadwal.kelas', 'kepsekValidator'])
            ->where('id_user_guru', Auth::id())
            ->orderByDesc('waktu_ajuan')
            ->get();

        $daftar_presensi = collect();
        $mapPertemuan = [];

        if ($guru) {
            $presensiList = PresensiGuru::with('pertemuan.jadwal.kelas')
                ->where('id_guru', $guru->id_guru)
                ->orderBy('tanggal', 'asc')
                ->orderBy('id_presensi_guru', 'asc')
                ->get();

            $counterPerJadwal = [];
            foreach ($presensiList as $item) {
                $idJadwal = $item->pertemuan->id_jadwal ?? null;
                if ($idJadwal) {
                    $counterPerJadwal[$idJadwal] = ($counterPerJadwal[$idJadwal] ?? 0) + 1;
                    $item->nomor_pertemuan = $counterPerJadwal[$idJadwal];
                } else {
                    $item->nomor_pertemuan = null;
                }
                $mapPertemuan[$item->id_presensi_guru] = $item->nomor_pertemuan;
            }

            $daftar_presensi = $presensiList->sortByDesc(function ($item) {
                return [$item->tanggal, $item->id_presensi_guru];
            })->values();
        }

        foreach ($riwayat_sanggahan as $sanggahan) {
            if ($sanggahan->presensiGuru) {
                $sanggahan->presensiGuru->nomor_pertemuan = $mapPertemuan[$sanggahan->id_presensi_guru] ?? null;
            }
        }

        $batas_hari_sanggahan = (int) Pengaturan::ambil('batas_hari_sanggahan', 7);

        return view('guru.sanggahan', compact('riwayat_sanggahan', 'daftar_presensi', 'batas_hari_sanggahan'));
    }

    public function storeSanggahan(Request $request)
    {
        $request->validate([
            'id_presensi_guru' => 'required|exists:presensi_guru,id_presensi_guru',
            'status_diajukan'  => 'required|string|max:50',
            'alasan'           => 'required|string|max:1000',
            'bukti_pendukung'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'bukti_pendukung.required' => 'Bukti pendukung wajib dilampirkan agar sanggahan dapat diverifikasi Kepala Sekolah.',
            'bukti_pendukung.mimes'    => 'Format bukti harus berupa gambar (JPG, JPEG, PNG) atau dokumen PDF.',
            'bukti_pendukung.max'      => 'Ukuran file bukti maksimal 5 MB.',
        ]);

        $presensi = PresensiGuru::findOrFail($request->id_presensi_guru);

        // Validasi batas maksimal hari pengajuan sanggahan sesuai Konfigurasi Sistem
        $batasHari = (int) Pengaturan::ambil('batas_hari_sanggahan', 7);
        $tanggalPresensi = Carbon::parse($presensi->tanggal)->startOfDay();
        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        $selisihHari = $tanggalPresensi->diffInDays($hariIni, false);

        if ($batasHari > 0 && $selisihHari > $batasHari) {
            return back()
                ->withInput()
                ->with('error', 'Pengajuan sanggahan ditolak! Tanggal presensi (' . $tanggalPresensi->format('d M Y') . ') sudah melewati batas maksimal ' . $batasHari . ' hari.');
        }

        // Cegah pengajuan ganda jika masih ada sanggahan berstatus 'Diajukan' pada presensi yang sama
        $masihDiajukan = Sanggahan::where('id_presensi_guru', $presensi->id_presensi_guru)
            ->where('status', 'Diajukan')
            ->exists();

        if ($masihDiajukan) {
            return back()
                ->withInput()
                ->with('error', 'Presensi ini masih memiliki sanggahan yang sedang menunggu keputusan Kepala Sekolah.');
        }

        // Simpan file bukti ke storage/app/public/bukti-sanggahan
        $pathBukti = $request->file('bukti_pendukung')->store('bukti-sanggahan', 'public');

        $sanggahan = Sanggahan::create([
            'id_presensi_guru'  => $presensi->id_presensi_guru,
            'id_user_guru'      => Auth::id(),
            'status_sebelumnya' => $presensi->status,
            'status_diajukan'   => $request->status_diajukan,
            'alasan'            => $request->alasan,
            'bukti_pendukung'   => $pathBukti,
            'status'            => 'Diajukan',
            'waktu_ajuan'       => now(),
        ]);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Mengajukan Sanggahan Presensi',
            'nama_tabel' => 'sanggahan',
            'id_record'  => $sanggahan->id_sanggahan ?? $sanggahan->id ?? 0,
            'nilai_baru' => json_encode([
                'id_presensi_guru'  => $presensi->id_presensi_guru,
                'status_sebelumnya' => $presensi->status,
                'status_diajukan'   => $request->status_diajukan,
                'bukti_pendukung'   => $pathBukti,
            ]),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/guru/sanggahan')->with('success', 'Sanggahan dan bukti pendukung berhasil dikirim ke Kepala Sekolah!');
    }
}