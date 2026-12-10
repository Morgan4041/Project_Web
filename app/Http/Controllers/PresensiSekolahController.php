<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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

        // Cek status kunci presensi & kalender khusus pada tanggal yang dipilih (atau hari ini)
        $tanggalCek = $tanggal ?: now()->toDateString();
        $info_kunci = KunciPresensi::whereDate('tanggal', $tanggalCek)->first();

        $info_kalender = null;
        if (Schema::hasColumn('kalender_khusus', 'tanggal_mulai') && Schema::hasColumn('kalender_khusus', 'tanggal_selesai')) {
            $info_kalender = KalenderKhusus::whereDate('tanggal_mulai', '<=', $tanggalCek)
                ->whereDate('tanggal_selesai', '>=', $tanggalCek)
                ->first();
        } elseif (Schema::hasColumn('kalender_khusus', 'tanggal')) {
            $info_kalender = KalenderKhusus::whereDate('tanggal', $tanggalCek)->first();
        }

        return view('tu.presensi-sekolah', compact(
            'data_presensi',
            'data_jadwal',
            'data_kelas',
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

        $jadwal = Jadwal::with(['guru.user', 'kelas'])->findOrFail($request->id_jadwal);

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
                'tanggal'   => $request->tanggal,
            ],
            $pertemuanDefaults
        );

        // Cegah duplikasi presensi pada pertemuan dan guru yang sama
        $sudahAda = PresensiGuru::where('id_pertemuan', $pertemuan->id_pertemuan)
            ->where('id_guru', $jadwal->id_guru)
            ->exists();

        if ($sudahAda) {
            return redirect('/tu/presensi-guru')
                ->with('error', 'Presensi untuk jadwal dan tanggal tersebut sudah tercatat. Gunakan tombol Edit pada tabel untuk mengubah statusnya.');
        }

        DB::transaction(function () use ($request, $jadwal, $pertemuan) {
            $dataPresensi = [
                'id_pertemuan' => $pertemuan->id_pertemuan,
                'id_guru'      => $jadwal->id_guru,
                'tanggal'      => $request->tanggal,
                'status'       => $request->status,
                'keterangan'   => $request->keterangan,
            ];

            if (Schema::hasColumn('presensi_guru', 'id_user_penginput')) {
                $dataPresensi['id_user_penginput'] = Auth::id();
            } elseif (Schema::hasColumn('presensi_guru', 'id_user')) {
                $dataPresensi['id_user'] = Auth::id();
            }

            if (Schema::hasColumn('presensi_guru', 'waktu_lapor')) {
                $dataPresensi['waktu_lapor'] = now()->format('H:i:s');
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
                    'tanggal' => $request->tanggal,
                    'status'  => $request->status,
                ]),
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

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

        $statusLama = $presensi->status;
        $keteranganLama = $presensi->keterangan;

        DB::transaction(function () use ($request, $presensi, $statusLama, $keteranganLama) {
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
            $presensi->delete();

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