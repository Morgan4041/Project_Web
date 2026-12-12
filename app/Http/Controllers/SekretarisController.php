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
use App\Models\TindakLanjut;
use App\Models\Pengaturan;
use App\Models\AuditLog;

class SekretarisController extends Controller
{
    private function cekStatusKunci(string $tanggalPilihan): array
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $hariIni =$sekarang->toDateString();

        if ($tanggalPilihan <$hariIni) {
            return [
                'terkunci' => true,
                'alasan'   => 'Akses ditutup! Anda tidak dapat menginput atau mengubah presensi untuk tanggal yang sudah lewat (' . Carbon::parse($tanggalPilihan)->format('d M Y') . '). Hubungi Tata Usaha (TU) jika ada koreksi susulan.',
                'kunci'    => null,
                'kalender' => null,
            ];
        }

        if ($tanggalPilihan >$hariIni) {
            return [
                'terkunci' => true,
                'alasan'   => 'Akses ditutup! Anda belum dapat mengisi presensi untuk tanggal yang akan datang (' . Carbon::parse($tanggalPilihan)->format('d M Y') . ').',
                'kunci'    => null,
                'kalender' => null,
            ];
        }

        $kalender = null;
        if (Schema::hasColumn('kalender_khusus', 'tanggal_mulai') && Schema::hasColumn('kalender_khusus', 'tanggal_selesai')) {
            $kalender = KalenderKhusus::whereDate('tanggal_mulai', '<=',$tanggalPilihan)
                ->whereDate('tanggal_selesai', '>=', $tanggalPilihan)
                ->first();
        } elseif (Schema::hasColumn('kalender_khusus', 'tanggal')) {
            $kalender = KalenderKhusus::whereDate('tanggal',$tanggalPilihan)->first();
        }

        if ($kalender) {$namaAgenda = $kalender->nama_kegiatan ?? $kalender->keterangan ?? 'Hari Khusus / Libur';
            $jenisAgenda = !empty($kalender->jenis) ? ' (' .$kalender->jenis . ')' : '';
            return [
                'terkunci' => true,
                'alasan'   => 'Input presensi ditutup karena hari ini bertepatan dengan agenda Kalender Khusus: ' . $namaAgenda .$jenisAgenda . '.',
                'kunci'    => null,
                'kalender' => $kalender,
            ];
        }

        $kunci = null;
        if (Schema::hasColumn('kunci_presensi', 'tanggal_mulai') && Schema::hasColumn('kunci_presensi', 'tanggal_selesai')) {
            $kunci = KunciPresensi::whereDate('tanggal_mulai', '<=',$tanggalPilihan)
                ->whereDate('tanggal_selesai', '>=', $tanggalPilihan)
                ->first();
        } elseif (Schema::hasColumn('kunci_presensi', 'tanggal')) {
            $kunci = KunciPresensi::whereDate('tanggal',$tanggalPilihan)->first();
        }

        if ($kunci) {
                    $target = $kunci->jenis_pengguna ?? $kunci->target ?? 'Semua';
                    $berlakuUntukSekre = str_contains($target, 'Sekretaris') || str_contains($target, 'Semua');

            if ($berlakuUntukSekre) {
                $jamMulai =$kunci->jam_mulai ?? null;
                $jamTutup = $kunci->batas_waktu_input ?? $kunci->jam_tutup ?? $kunci->jam_batas ?? $kunci->batas_waktu ?? null;
                $statusKunci = $kunci->status_kunci ?? $kunci->status ?? 'Terkunci';
                $ket = !empty($kunci->keterangan) ? ' (' .$kunci->keterangan . ')' : '';

                if ($statusKunci === 'Terkunci' && !$jamMulai && !$jamTutup) {
                    return [
                        'terkunci' => true,
                        'alasan'   => 'Akses input presensi hari ini telah dikunci oleh Tata Usaha (TU)' . $ket . '.',
                        'kunci'    => $kunci,
                        'kalender' => null,
                    ];
                }

                if ($jamMulai) {$waktuMulai = Carbon::parse($tanggalPilihan . ' ' .$jamMulai, 'Asia/Jakarta');
                    if ($sekarang->lessThan($waktuMulai)) {
                        return [
                            'terkunci' => true,
                            'alasan'   => 'Akses input presensi hari ini belum dibuka. Input baru dapat dilakukan mulai pukul ' . substr($jamMulai, 0, 5) . ' WIB' .$ket . '.',
                            'kunci'    => $kunci,
                            'kalender' => null,
                        ];
                    }
                }

                if ($jamTutup) {$batasWaktu = Carbon::parse($tanggalPilihan . ' ' .$jamTutup, 'Asia/Jakarta');
                    if ($sekarang->greaterThanOrEqualTo($batasWaktu)) {
                        return [
                            'terkunci' => true,
                            'alasan'   => 'Batas waktu input presensi hari ini telah berakhir pada pukul ' . substr($jamTutup, 0, 5) . ' WIB' .$ket . '. Silakan hubungi TU.',
                            'kunci'    => $kunci,
                            'kalender' => null,
                        ];
                    }
                } elseif ($statusKunci === 'Terkunci') {
                    return [
                        'terkunci' => true,
                        'alasan'   => 'Akses input presensi hari ini telah dikunci oleh Tata Usaha (TU)' . $ket . '.',
                        'kunci'    => $kunci,
                        'kalender' => null,
                    ];
                }
            }
        } else {
            $jamDefault = Pengaturan::ambil('jam_tutup_otomatis');
            if ($jamDefault) {$batasDefault = Carbon::parse($tanggalPilihan . ' ' .$jamDefault, 'Asia/Jakarta');
                if ($sekarang->greaterThanOrEqualTo($batasDefault)) {
                    return [
                        'terkunci' => true,
                        'alasan'   => 'Batas waktu input presensi harian (' . substr($jamDefault, 0, 5) . ' WIB) sesuai konfigurasi sistem telah berakhir. Silakan hubungi TU jika ada input susulan.',
                        'kunci'    => null,
                        'kalender' => null,
                    ];
                }

                $kunci = (object) ['jam_tutup' =>$jamDefault];
            }
        }

        return [
            'terkunci' => false,
            'alasan'   => null,
            'kunci'    => $kunci,
            'kalender' => null,
        ];
    }

    public function index(Request $request)
    {
        $sekarang = Carbon::now('Asia/Jakarta');$tanggal = $request->input('tanggal',$sekarang->toDateString());

        $kelas = Kelas::with('waliKelas.user')
            ->where('id_sekretaris', Auth::id())
            ->first();

        if (!$kelas) {
            return view('sekretaris.presensi-kelas', [
                'kelas'            => null,
                'jadwal_hari'      => collect(),
                'presensi_map'     => collect(),
                'inval_map'        => collect(),
                'pertemuan_ke_map' => [],
                'tanggal'          => $tanggal,
                'hari_indo'        => '-',
                'status_kunci'     => [
                    'terkunci' => true,
                    'alasan'   => 'Akun Anda belum ditautkan ke kelas manapun. Hubungi Tata Usaha (TU).',
                    'kunci'    => null,
                    'kalender' => null,
                ],
            ]);
        }

        $namaHariMap = [ 'Sunday'    => 'Minggu', 'Monday'    => 'Senin', 'Tuesday'   => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday'  => 'Kamis', 'Friday'    => 'Jumat', 'Saturday'  => 'Sabtu', ];$hari_indo = $namaHariMap[Carbon::parse($tanggal)->format('l')] ?? 'Senin';

        $jadwal_hari = Jadwal::with([
                'guru.user',
                'pertemuan' => function ($q) {$q->orderBy('tanggal', 'asc')->orderBy('id_pertemuan', 'asc');
                },
                'pertemuan.presensiGuru',
            ])
            ->where('id_kelas', $kelas->id_kelas)
            ->where('hari', $hari_indo)
            ->where('status_jadwal', 'Aktif')
            ->orderBy('jam_mulai')
            ->get();

        // Hitung "Pertemuan ke-X" untuk masing-masing jadwal pada tanggal terpilih
        $pertemuan_ke_map = [];
        foreach ($jadwal_hari as$jdw) {
            $jumlahSebelum =$jdw->pertemuan
                ->filter(fn ($p) => $p->tanggal <$tanggal)
                ->count();

            $pertemuan_ke_map[$jdw->id_jadwal] =$jumlahSebelum + 1;
        }

        $presensi_existing = PresensiGuru::with('pertemuan')
            ->whereDate('tanggal', $tanggal)
            ->whereHas('pertemuan', function ($q) use ($jadwal_hari) {
                $q->whereIn('id_jadwal',$jadwal_hari->pluck('id_jadwal'));
            })
            ->get();

        $presensi_map = $presensi_existing->keyBy(function ($item) {
            return $item->pertemuan->id_jadwal;
        });

        $inval_map = collect();
        if ($presensi_existing->isNotEmpty()) {$tindakLanjutList = TindakLanjut::with(['guruPengganti.user', 'presensiGuru.pertemuan.jadwal'])
                ->whereIn('id_presensi_guru', $presensi_existing->pluck('id_presensi_guru'))
                ->whereNotNull('id_guru')
                ->orderBy('id_tindak_lanjut', 'asc')
                ->get();

            $inval_map = $tindakLanjutList->keyBy(function ($tl) {
                return $tl->presensiGuru?->pertemuan?->id_jadwal;
            });
        }

        $status_kunci = $this->cekStatusKunci($tanggal);

        return view('sekretaris.presensi-kelas', compact(
            'kelas',
            'jadwal_hari',
            'presensi_map',
            'inval_map',
            'pertemuan_ke_map',
            'tanggal',
            'hari_indo',
            'status_kunci'
        ));
    }

    /**
     * Helper internal untuk menyimpan satu rekaman pertemuan + presensi guru + audit log
     */
    private function simpanSatuPresensi(Jadwal $jadwal, Kelas$kelas, string $tanggal, string$status, ?string $keterangan, string$ipAddress): void
    {
        $pertemuanDefaults = [];
        if (Schema::hasColumn('pertemuan', 'id_guru')) {
            $pertemuanDefaults['id_guru'] =$jadwal->id_guru;
        }
        if (Schema::hasColumn('pertemuan', 'id_kelas')) {
            $pertemuanDefaults['id_kelas'] =$kelas->id_kelas;
        }
        if (Schema::hasColumn('pertemuan', 'hari')) {
            $pertemuanDefaults['hari'] =$jadwal->hari;
        }
        if (Schema::hasColumn('pertemuan', 'status_pertemuan')) {
            $pertemuanDefaults['status_pertemuan'] = 'Terlaksana';
        } elseif (Schema::hasColumn('pertemuan', 'status')) {
            $pertemuanDefaults['status'] = 'Terlaksana';
        }

        $pertemuan = Pertemuan::firstOrCreate(
            [
                'id_jadwal' => $jadwal->id_jadwal,
                'tanggal'   => $tanggal,
            ],
            $pertemuanDefaults
        );

        $dataSimpan = [
            'status'     => $status,
            'keterangan' => $keterangan,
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
                'tanggal'      => $tanggal,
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
                'tanggal' => $tanggal,
                'status'  => $status,
            ]),
            'ip_address' => $ipAddress,
            'waktu'      => now(),
        ]);
    }

    public function store(Request $request)
    {
        // MODE 1: SIMPAN MASSAL (TOMBOL "SIMPAN SEMUA PRESENSI")
        if ($request->has('presensi')) {$request->validate([
                'tanggal'               => 'required|date',
                'presensi'              => 'required|array|min:1',
                'presensi.*.status'     => 'nullable|string|max:50',
                'presensi.*.keterangan' => 'nullable|string|max:500',
            ]);

            $cekKunci = $this->cekStatusKunci($request->tanggal);
            if ($cekKunci['terkunci']) {
                return redirect('/sekretaris/presensi-kelas?tanggal=' . $request->tanggal)
                    ->with('error', $cekKunci['alasan']);
            }

            $itemsValid = collect($request->presensi)->filter(function ($item) {
                return is_array($item) && trim((string) ($item['status'] ?? '')) !== '';
            });

            if ($itemsValid->isEmpty()) {
                return redirect('/sekretaris/presensi-kelas?tanggal=' . $request->tanggal)
                    ->with('error', 'Pilih minimal satu status kehadiran guru sebelum menekan Simpan Semua Presensi.');
            }

            $kelas = Kelas::where('id_sekretaris', Auth::id())->firstOrFail();$jadwalMap = Jadwal::with('guru.user')
                ->where('id_kelas', $kelas->id_kelas)
                ->whereIn('id_jadwal', $itemsValid->keys())
                ->get()
                ->keyBy('id_jadwal');

            $jumlahTersimpan = 0;

            DB::transaction(function () use ($itemsValid, $jadwalMap,$kelas, $request, &$jumlahTersimpan) {
                foreach ($itemsValid as$idJadwal => $item) {$jadwal = $jadwalMap->get((int)$idJadwal);
                    if (!$jadwal) {
                        continue;
                    }

                    $this->simpanSatuPresensi($jadwal,
                        $kelas,$request->tanggal,
                        trim((string) $item['status']),$item['keterangan'] ?? null,
                        (string) $request->ip()
                    );

                    $jumlahTersimpan++;
                }
            });

            return redirect('/sekretaris/presensi-kelas?tanggal=' . $request->tanggal)
                ->with('success', "Berhasil menyimpan {$jumlahTersimpan} data presensi guru sekaligus!");
        }

        // MODE 2: SIMPAN SATUAN PER BARIS
        $request->validate([
            'id_jadwal'  => 'required|exists:jadwal,id_jadwal',
            'tanggal'    => 'required|date',
            'status'     => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $cekKunci = $this->cekStatusKunci($request->tanggal);
        if ($cekKunci['terkunci']) {
            return redirect('/sekretaris/presensi-kelas?tanggal=' . $request->tanggal)
                ->with('error', $cekKunci['alasan']);
        }

        $kelas = Kelas::where('id_sekretaris', Auth::id())->firstOrFail();$jadwal = Jadwal::with('guru.user')
            ->where('id_jadwal', $request->id_jadwal)
            ->where('id_kelas', $kelas->id_kelas)
            ->firstOrFail();

        DB::transaction(function () use ($request, $jadwal,$kelas) {
            $this->simpanSatuPresensi($jadwal,
                $kelas,$request->tanggal,
                $request->status,$request->keterangan,
                (string) $request->ip()
            );
        });

        return redirect('/sekretaris/presensi-kelas?tanggal=' . $request->tanggal)
            ->with('success', 'Presensi guru ' . ($jadwal->guru->user->nama ?? '') . ' berhasil disimpan!');
    }
}