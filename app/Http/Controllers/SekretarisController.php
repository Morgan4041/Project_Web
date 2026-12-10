<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Pertemuan;
use App\Models\PresensiGuru;
use App\Models\KalenderKhusus;
use App\Models\KunciPresensi;
use App\Models\Pengaturan;
use App\Models\AuditLog;

class SekretarisController extends Controller
{
    /**
     * Mengecek apakah akses input presensi untuk tanggal tertentu sedang terkunci
     */
    private function cekStatusKunci(string $tanggalPilihan): array
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $hariIni = $sekarang->toDateString();

        // 1. Tolak jika tanggal bukan hari ini (sudah lewat jauh atau masa depan)
        if ($tanggalPilihan < $hariIni) {
            return [
                'terkunci' => true,
                'alasan'   => 'Akses ditutup! Anda tidak dapat menginput atau mengubah presensi untuk tanggal yang sudah lewat (' . Carbon::parse($tanggalPilihan)->format('d M Y') . '). Hubungi Tata Usaha (TU) jika ada koreksi susulan.',
            ];
        }

        if ($tanggalPilihan > $hariIni) {
            return [
                'terkunci' => true,
                'alasan'   => 'Akses ditutup! Anda belum dapat mengisi presensi untuk tanggal yang akan datang (' . Carbon::parse($tanggalPilihan)->format('d M Y') . ').',
            ];
        }

        // 2. Cek Kalender Khusus (Hari Libur / Kegiatan Sekolah)
        $kalender = null;
        if (Schema::hasColumn('kalender_khusus', 'tanggal_mulai') && Schema::hasColumn('kalender_khusus', 'tanggal_selesai')) {
            $kalender = KalenderKhusus::whereDate('tanggal_mulai', '<=', $tanggalPilihan)
                ->whereDate('tanggal_selesai', '>=', $tanggalPilihan)
                ->first();
        } elseif (Schema::hasColumn('kalender_khusus', 'tanggal')) {
            $kalender = KalenderKhusus::whereDate('tanggal', $tanggalPilihan)->first();
        }

        if ($kalender) {
            $namaAgenda = $kalender->nama_kegiatan ?? $kalender->keterangan ?? 'Hari Khusus / Libur';
            return [
                'terkunci' => true,
                'alasan'   => 'Input presensi ditutup karena hari ini bertepatan dengan agenda Kalender Khusus: ' . $namaAgenda . '.',
            ];
        }

        // 3. Cek Kunci Presensi yang disetel manual oleh TU untuk tanggal hari ini
        $kunci = KunciPresensi::whereDate('tanggal', $tanggalPilihan)->first();

        if ($kunci) {
            $target = $kunci->jenis_pengguna ?? $kunci->target ?? 'Semua';
            $berlakuUntukSekre = str_contains($target, 'Sekretaris') || str_contains($target, 'Semua');

            if ($berlakuUntukSekre) {
                $jamMulai = $kunci->jam_mulai ?? null;
                $jamTutup = $kunci->batas_waktu_input ?? $kunci->jam_tutup ?? $kunci->jam_batas ?? $kunci->batas_waktu ?? null;
                $statusKunci = $kunci->status_kunci ?? $kunci->status ?? 'Terkunci';
                $ket = $kunci->keterangan ? ' (' . $kunci->keterangan . ')' : '';

                // Cek apakah belum memasuki jam mulai absen
                if ($jamMulai) {
                    $waktuMulai = Carbon::parse($tanggalPilihan . ' ' . $jamMulai, 'Asia/Jakarta');
                    if ($sekarang->lessThan($waktuMulai)) {
                        return [
                            'terkunci' => true,
                            'alasan'   => 'Akses input presensi hari ini belum dibuka. Input baru dapat dilakukan mulai pukul ' . substr($jamMulai, 0, 5) . ' WIB' . $ket . '.',
                        ];
                    }
                }

                // Cek apakah sudah melewati jam tutup absen
                if ($jamTutup) {
                    $batasWaktu = Carbon::parse($tanggalPilihan . ' ' . $jamTutup, 'Asia/Jakarta');
                    if ($sekarang->greaterThanOrEqualTo($batasWaktu)) {
                        return [
                            'terkunci' => true,
                            'alasan'   => 'Batas waktu input presensi hari ini telah berakhir pada pukul ' . substr($jamTutup, 0, 5) . ' WIB' . $ket . '. Silakan hubungi TU.',
                        ];
                    }
                } elseif ($statusKunci === 'Terkunci') {
                    return [
                        'terkunci' => true,
                        'alasan'   => 'Akses input presensi hari ini telah dikunci oleh Tata Usaha (TU).',
                    ];
                }
            }
        } else {
            // 4. Fallback ke jam_tutup_otomatis dari Konfigurasi Sistem jika tidak ada kunci manual
            $jamDefault = Pengaturan::ambil('jam_tutup_otomatis');
            if ($jamDefault) {
                $batasDefault = Carbon::parse($tanggalPilihan . ' ' . $jamDefault, 'Asia/Jakarta');
                if ($sekarang->greaterThanOrEqualTo($batasDefault)) {
                    return [
                        'terkunci' => true,
                        'alasan'   => 'Batas waktu input presensi harian (' . substr($jamDefault, 0, 5) . ' WIB) sesuai konfigurasi sistem telah berakhir. Silakan hubungi TU jika ada input susulan.',
                    ];
                }

                // Kirim objek virtual agar banner peringatan batas jam tetap tampil di halaman Sekretaris
                $kunci = (object) ['jam_tutup' => $jamDefault];
            }
        }

        return [
            'terkunci' => false,
            'alasan'   => null,
            'kunci'    => $kunci,
        ];
    }

    public function index(Request $request)
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggal = $request->input('tanggal', $sekarang->toDateString());

        // Cari kelas yang dipegang oleh Sekretaris yang sedang login
        $kelas = Kelas::with('waliKelas.user')
            ->where('id_sekretaris', Auth::id())
            ->first();

        if (!$kelas) {
            return view('sekretaris.presensi-kelas', [
                'kelas'         => null,
                'jadwal_hari'   => collect(),
                'presensi_map'  => collect(),
                'tanggal'       => $tanggal,
                'hari_indo'     => '-',
                'status_kunci'  => ['terkunci' => true, 'alasan' => 'Akun Anda belum ditautkan ke kelas manapun. Hubungi TU.'],
            ]);
        }

        $namaHariMap = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        $hari_indo = $namaHariMap[Carbon::parse($tanggal)->format('l')] ?? 'Senin';

        $jadwal_hari = Jadwal::with('guru.user')
            ->where('id_kelas', $kelas->id_kelas)
            ->where('hari', $hari_indo)
            ->where('status_jadwal', 'Aktif')
            ->orderBy('jam_mulai')
            ->get();

        // Ambil data presensi yang sudah diinput pada tanggal tersebut
        $presensi_existing = PresensiGuru::with('pertemuan')
            ->whereDate('tanggal', $tanggal)
            ->whereHas('pertemuan', function ($q) use ($jadwal_hari) {
                $q->whereIn('id_jadwal', $jadwal_hari->pluck('id_jadwal'));
            })
            ->get();

        // Petakan berdasarkan id_jadwal agar mudah dibaca di Blade
        $presensi_map = $presensi_existing->keyBy(function ($item) {
            return $item->pertemuan->id_jadwal;
        });

        $status_kunci = $this->cekStatusKunci($tanggal);

        return view('sekretaris.presensi-kelas', compact(
            'kelas',
            'jadwal_hari',
            'presensi_map',
            'tanggal',
            'hari_indo',
            'status_kunci'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal'  => 'required|exists:jadwal,id_jadwal',
            'tanggal'    => 'required|date',
            'status'     => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // Validasi ulang aturan kunci di sisi server sebelum menyimpan
        $cekKunci = $this->cekStatusKunci($request->tanggal);
        if ($cekKunci['terkunci']) {
            return redirect('/sekretaris/presensi-kelas?tanggal=' . $request->tanggal)
                ->with('error', $cekKunci['alasan']);
        }

        // Pastikan jadwal benar-benar milik kelas sekretaris yang login
        $kelas = Kelas::where('id_sekretaris', Auth::id())->firstOrFail();
        $jadwal = Jadwal::with('guru.user')
            ->where('id_jadwal', $request->id_jadwal)
            ->where('id_kelas', $kelas->id_kelas)
            ->firstOrFail();

        DB::transaction(function () use ($request, $jadwal, $kelas) {
            $pertemuanDefaults = [];
            if (Schema::hasColumn('pertemuan', 'id_guru')) {
                $pertemuanDefaults['id_guru'] = $jadwal->id_guru;
            }
            if (Schema::hasColumn('pertemuan', 'id_kelas')) {
                $pertemuanDefaults['id_kelas'] = $kelas->id_kelas;
            }
            if (Schema::hasColumn('pertemuan', 'hari')) {
                $pertemuanDefaults['hari'] = $jadwal->hari;
            }
            if (Schema::hasColumn('pertemuan', 'status_pertemuan')) {
                $pertemuanDefaults['status_pertemuan'] = 'Terlaksana';
            } elseif (Schema::hasColumn('pertemuan', 'status')) {
                $pertemuanDefaults['status'] = 'Terlaksana';
            }

            $pertemuan = Pertemuan::firstOrCreate(
                [
                    'id_jadwal' => $jadwal->id_jadwal,
                    'tanggal'   => $request->tanggal,
                ],
                $pertemuanDefaults
            );

            $dataSimpan = [
                'status'     => $request->status,
                'keterangan' => $request->keterangan,
            ];

            if (Schema::hasColumn('presensi_guru', 'id_user_penginput')) {
                $dataSimpan['id_user_penginput'] = Auth::id();
            } elseif (Schema::hasColumn('presensi_guru', 'id_user')) {
                $dataSimpan['id_user'] = Auth::id();
            }

            if (Schema::hasColumn('presensi_guru', 'waktu_lapor')) {
                $dataSimpan['waktu_lapor'] = Carbon::now('Asia/Jakarta')->format('H:i:s');
            }

            $presensi = PresensiGuru::updateOrCreate(
                [
                    'id_pertemuan' => $pertemuan->id_pertemuan,
                    'id_guru'      => $jadwal->id_guru,
                    'tanggal'      => $request->tanggal,
                ],
                $dataSimpan
            );

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Input Presensi Kelas (Sekretaris)',
                'nama_tabel' => 'presensi_guru',
                'id_record'  => $presensi->id_presensi_guru,
                'nilai_baru' => json_encode([
                    'kelas'   => $kelas->nama_kelas,
                    'guru'    => $jadwal->guru->user->nama ?? '-',
                    'tanggal' => $request->tanggal,
                    'status'  => $request->status,
                ]),
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

        return redirect('/sekretaris/presensi-kelas?tanggal=' . $request->tanggal)
            ->with('success', 'Presensi guru ' . ($jadwal->guru->user->nama ?? '') . ' berhasil disimpan!');
    }
}