<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\PresensiGuru;
use App\Models\Pertemuan;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\KunciPresensi;
use App\Models\KalenderKhusus;
use App\Models\TindakLanjut;
use App\Models\Sanggahan;
use App\Models\AuditLog;

class PresensiSekolahController extends Controller
{
    /**
     * Mengecek status Kalender Khusus & Kunci Presensi pada tanggal tertentu
     */
    private function cekAturanTanggalTU(string $tanggal): array
    {
        $kalender = null;
        if (Schema::hasColumn('kalender_khusus', 'tanggal_mulai') && Schema::hasColumn('kalender_khusus', 'tanggal_selesai')) {
            $kalender = KalenderKhusus::whereDate('tanggal_mulai', '<=', $tanggal)
                ->whereDate('tanggal_selesai', '>=', $tanggal)
                ->first();
        } elseif (Schema::hasColumn('kalender_khusus', 'tanggal')) {
            $kalender = KalenderKhusus::whereDate('tanggal', $tanggal)->first();
        }

        $kunci = null;
        if (Schema::hasColumn('kunci_presensi', 'tanggal_mulai') && Schema::hasColumn('kunci_presensi', 'tanggal_selesai')) {
            $kunci = KunciPresensi::whereDate('tanggal_mulai', '<=', $tanggal)
                ->whereDate('tanggal_selesai', '>=', $tanggal)
                ->first();
        } elseif (Schema::hasColumn('kunci_presensi', 'tanggal')) {
            $kunci = KunciPresensi::whereDate('tanggal', $tanggal)->first();
        }

        return [
            'kalender' => $kalender,
            'kunci'    => $kunci,
        ];
    }

    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal'); // Kosong = tampilkan semua tanggal terbaru
        $id_kelas = $request->input('id_kelas');
        $status_filter = $request->input('status');

        $query = PresensiGuru::with([
            'guru.user',
            'pertemuan.jadwal.kelas',
            'penginput',
        ]);

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        if ($id_kelas) {
            $query->whereHas('pertemuan.jadwal', function ($q) use ($id_kelas) {
                $q->where('id_kelas', $id_kelas);
            });
        }

        if ($status_filter) {
            $query->where('status', $status_filter);
        }

        $data_presensi = $query->orderByDesc('tanggal')
            ->orderByDesc('id_presensi_guru')
            ->get();

        // Daftar jadwal aktif untuk modal input presensi manual oleh TU
        $data_jadwal = Jadwal::with(['guru.user', 'kelas'])
            ->where('status_jadwal', 'Aktif')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        $data_kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        // Peta rekaman yang sudah tercatat (kunci: "id_jadwal_YYYY-MM-DD") untuk deteksi duplikasi langsung di modal input TU
        $rekaman_sudah_ada = PresensiGuru::with(['pertemuan.jadwal.kelas', 'penginput'])
            ->whereHas('pertemuan')
            ->orderByDesc('tanggal')
            ->limit(1000)
            ->get()
            ->mapWithKeys(function ($item) {
                $idJadwal = $item->pertemuan->id_jadwal ?? null;
                $tgl = $item->tanggal ? Carbon::parse($item->tanggal)->format('Y-m-d') : null;

                if (!$idJadwal || !$tgl) {
                    return [];
                }

                return [
                    $idJadwal . '_' . $tgl => [
                        'id_presensi_guru' => $item->id_presensi_guru,
                        'id_kelas'         => $item->pertemuan->jadwal->id_kelas ?? '',
                        'tanggal'          => $tgl,
                        'status'           => $item->status,
                        'penginput'        => $item->penginput->nama ?? 'Sistem',
                        'role_penginput'   => $item->penginput->role ?? '',
                        'waktu_lapor'      => $item->waktu_lapor ? substr((string) $item->waktu_lapor, 0, 5) : '-',
                        'keterangan'       => $item->keterangan ?: '-',
                    ],
                ];
            });

        // Cek status kunci presensi & kalender khusus pada tanggal yang dipilih (atau hari ini)
        $tanggalCek = $tanggal ?: now('Asia/Jakarta')->toDateString();
        $aturanTanggal = $this->cekAturanTanggalTU($tanggalCek);
        $info_kunci    = $aturanTanggal['kunci'];
        $info_kalender = $aturanTanggal['kalender'];

        return view('tu.presensi-sekolah', compact(
            'data_presensi',
            'data_jadwal',
            'data_kelas',
            'rekaman_sudah_ada',
            'tanggal',
            'id_kelas',
            'status_filter',
            'info_kunci',
            'info_kalender'
        ));
    }

    public function create()
    {
        return redirect('/tu/presensi-guru');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal'  => 'required|exists:jadwal,id_jadwal',
            'tanggal'    => 'required|date',
            'status'     => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $tanggalNorm = Carbon::parse($request->tanggal)->format('Y-m-d');
        $aturan = $this->cekAturanTanggalTU($tanggalNorm);

        // 1. Blokir input jika tanggal masuk Kalender Khusus (Libur / Agenda Non-KBM)
        if ($aturan['kalender']) {
            $namaAgenda = $aturan['kalender']->nama_kegiatan ?? $aturan['kalender']->keterangan ?? 'Hari Khusus / Libur';
            $jenisAgenda = !empty($aturan['kalender']->jenis) ? ' (' . $aturan['kalender']->jenis . ')' : '';

            return redirect('/tu/presensi-guru')
                ->withInput()
                ->with('open_modal_tambah', true)
                ->with('error', 'Input presensi ditolak! Tanggal ' . Carbon::parse($tanggalNorm)->format('d M Y') . ' terdaftar dalam Kalender Khusus: ' . $namaAgenda . $jenisAgenda . '.');
        }

        // 2. Blokir jika Kunci Presensi secara eksplisit mengunci role TU
        $catatanAuditKunci = null;
        if ($aturan['kunci']) {
            $statusKunci = $aturan['kunci']->status_kunci ?? $aturan['kunci']->status ?? 'Terkunci';
            $target = $aturan['kunci']->jenis_pengguna ?? $aturan['kunci']->target ?? 'Sekretaris';

            if ($statusKunci === 'Terkunci' && str_contains($target, 'TU')) {
                return redirect('/tu/presensi-guru')
                    ->withInput()
                    ->with('open_modal_tambah', true)
                    ->with('error', 'Input presensi pada tanggal ' . Carbon::parse($tanggalNorm)->format('d M Y') . ' sedang dikunci untuk Tata Usaha. Buka kunci terlebih dahulu di menu Kunci Presensi.');
            }

            if ($statusKunci === 'Terkunci') {
                $catatanAuditKunci = 'Input penyesuaian TU pada tanggal yang dikunci untuk Sekretaris';
            }
        }

        $jadwal = Jadwal::with(['guru.user', 'kelas'])->findOrFail($request->id_jadwal);

        // 3. Cek duplikasi presensi sebelum membuat pertemuan baru (mencegah data ganda & pertemuan kosong)
        $presensiEksisting = PresensiGuru::with(['penginput'])
            ->whereHas('pertemuan', function ($q) use ($jadwal, $tanggalNorm) {
                $q->where('id_jadwal', $jadwal->id_jadwal)
                    ->whereDate('tanggal', $tanggalNorm);
            })
            ->first();

        if ($presensiEksisting) {
            $namaPenginput = $presensiEksisting->penginput->nama ?? 'Sistem';
            $rolePenginput = !empty($presensiEksisting->penginput?->role) ? ' (' . $presensiEksisting->penginput->role . ')' : '';
            $namaKelas     = $jadwal->kelas->nama_kelas ?? '-';

            return redirect('/tu/presensi-guru?tanggal=' . $tanggalNorm . '&id_kelas=' . $jadwal->id_kelas)
                ->withInput()
                ->with('error', "Duplikasi dicegah! Jadwal {$jadwal->mata_pelajaran} kelas {$namaKelas} pada tanggal " . Carbon::parse($tanggalNorm)->format('d M Y') . " sudah tercatat dengan status \"{$presensiEksisting->status}\" oleh {$namaPenginput}{$rolePenginput}. Gunakan tombol Edit pada tabel di bawah untuk memperbaruinya.");
        }

        $berhasilSimpan = DB::transaction(function () use ($request, $jadwal, $tanggalNorm, $catatanAuditKunci) {
            // Kunci pengecekan ulang di dalam transaksi untuk mencegah race condition
            $cekUlang = PresensiGuru::whereHas('pertemuan', function ($q) use ($jadwal, $tanggalNorm) {
                    $q->where('id_jadwal', $jadwal->id_jadwal)
                        ->whereDate('tanggal', $tanggalNorm);
                })
                ->lockForUpdate()
                ->exists();

            if ($cekUlang) {
                return false;
            }

            // Siapkan atribut pertemuan sesuai kolom yang tersedia di database
            $pertemuanDefaults = [];
            if (Schema::hasColumn('pertemuan', 'id_guru')) {
                $pertemuanDefaults['id_guru'] = $jadwal->id_guru;
            }
            if (Schema::hasColumn('pertemuan', 'id_kelas')) {
                $pertemuanDefaults['id_kelas'] = $jadwal->id_kelas;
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
                    'tanggal'   => $tanggalNorm,
                ],
                $pertemuanDefaults
            );

            $dataPresensi = [
                'id_pertemuan' => $pertemuan->id_pertemuan,
                'id_guru'      => $jadwal->id_guru,
                'tanggal'      => $tanggalNorm,
                'status'       => $request->status,
                'keterangan'   => $request->keterangan,
            ];

            if (Schema::hasColumn('presensi_guru', 'id_user_penginput')) {
                $dataPresensi['id_user_penginput'] = Auth::id();
            } elseif (Schema::hasColumn('presensi_guru', 'id_user')) {
                $dataPresensi['id_user'] = Auth::id();
            }

            if (Schema::hasColumn('presensi_guru', 'waktu_lapor')) {
                $dataPresensi['waktu_lapor'] = Carbon::now('Asia/Jakarta')->format('H:i:s');
            }

            $presensi = PresensiGuru::create($dataPresensi);

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Input Manual Presensi Guru (TU)',
                'nama_tabel' => 'presensi_guru',
                'id_record'  => $presensi->id_presensi_guru,
                'nilai_baru' => json_encode([
                    'guru'    => $jadwal->guru->user->nama ?? '-',
                    'kelas'   => $jadwal->kelas->nama_kelas ?? '-',
                    'tanggal' => $tanggalNorm,
                    'status'  => $request->status,
                ]),
                'keterangan' => $catatanAuditKunci,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);

            return true;
        });

        if (!$berhasilSimpan) {
            return redirect('/tu/presensi-guru?tanggal=' . $tanggalNorm . '&id_kelas=' . $jadwal->id_kelas)
                ->with('error', 'Rekaman presensi untuk jadwal dan tanggal tersebut baru saja dicatat. Gunakan tombol Edit pada tabel untuk mengubah statusnya.');
        }

        return redirect('/tu/presensi-guru')->with('success', 'Data presensi guru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        return redirect('/tu/presensi-guru');
    }

    public function update(Request $request, $id)
    {
        $presensi = PresensiGuru::with(['guru.user', 'pertemuan.jadwal.kelas'])->findOrFail($id);

        $request->validate([
            'status'     => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $aturan = $this->cekAturanTanggalTU((string) $presensi->tanggal);
        $catatanAuditKunci = null;

        if ($aturan['kunci']) {
            $statusKunci = $aturan['kunci']->status_kunci ?? $aturan['kunci']->status ?? 'Terkunci';
            $target = $aturan['kunci']->jenis_pengguna ?? $aturan['kunci']->target ?? 'Sekretaris';

            if ($statusKunci === 'Terkunci' && str_contains($target, 'TU')) {
                return redirect('/tu/presensi-guru')
                    ->with('error', 'Perubahan ditolak karena presensi tanggal ' . Carbon::parse($presensi->tanggal)->format('d M Y') . ' sedang dikunci untuk Tata Usaha.');
            }

            if ($statusKunci === 'Terkunci') {
                $catatanAuditKunci = 'Perubahan status oleh TU pada tanggal yang dikunci untuk Sekretaris';
            }
        }

        $statusLama = $presensi->status;
        $keteranganLama = $presensi->keterangan;

        DB::transaction(function () use ($request, $presensi, $statusLama, $keteranganLama, $catatanAuditKunci) {
            $presensi->update([
                'status'     => $request->status,
                'keterangan' => $request->keterangan,
            ]);

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Perbarui Presensi Guru (TU)',
                'nama_tabel' => 'presensi_guru',
                'id_record'  => $presensi->id_presensi_guru,
                'nilai_lama' => json_encode(['status' => $statusLama, 'keterangan' => $keteranganLama]),
                'nilai_baru' => json_encode(['status' => $request->status, 'keterangan' => $request->keterangan]),
                'keterangan' => $catatanAuditKunci,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

        return redirect('/tu/presensi-guru')->with('success', 'Status presensi guru berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $presensi = PresensiGuru::with(['guru.user'])->findOrFail($id);

        // Cegah hapus jika sudah terhubung ke Tindak Lanjut atau Sanggahan
        $terkaitTindakLanjut = TindakLanjut::where('id_presensi_guru', $presensi->id_presensi_guru)->exists();
        $terkaitSanggahan = Sanggahan::where('id_presensi_guru', $presensi->id_presensi_guru)->exists();

        if ($terkaitTindakLanjut || $terkaitSanggahan) {
            return redirect('/tu/presensi-guru')
                ->with('error', 'Data presensi tidak dapat dihapus karena sudah terhubung dengan riwayat Tindak Lanjut atau Sanggahan. Gunakan tombol Edit untuk mengubah statusnya.');
        }

        $nilaiLama = json_encode([
            'guru'    => $presensi->guru->user->nama ?? '-',
            'tanggal' => $presensi->tanggal,
            'status'  => $presensi->status,
        ]);

        DB::transaction(function () use ($presensi, $nilaiLama, $request) {
            $idRecord = $presensi->id_presensi_guru;
            $idPertemuan = $presensi->id_pertemuan;

            $presensi->delete();

            // Bersihkan pertemuan jika tidak ada lagi rekaman presensi yang menautkannya
            if ($idPertemuan) {
                $masihDipakai = PresensiGuru::where('id_pertemuan', $idPertemuan)->exists();
                if (!$masihDipakai) {
                    Pertemuan::where('id_pertemuan', $idPertemuan)->delete();
                }
            }

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Hapus Presensi Guru (TU)',
                'nama_tabel' => 'presensi_guru',
                'id_record'  => $idRecord,
                'nilai_lama' => $nilaiLama,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

        return redirect('/tu/presensi-guru')->with('success', 'Data presensi guru berhasil dihapus!');
    }
}