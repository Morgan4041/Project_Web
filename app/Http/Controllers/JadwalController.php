<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\AuditLog;

class JadwalController extends Controller
{
    /**
     * Mengecek bentrok jadwal aktif (Guru, Kelas, dan Ruangan) pada hari & irisan jam yang sama
     */
    private function cekBentrokJadwal(
        string $hari,
        string $jamMulai,
        string $jamSelesai,
        int $idGuru,
        int $idKelas,
        ?string $ruang = null,
        ?int $ignoreId = null
    ): ?string {
        $baseQuery = Jadwal::with(['guru.user', 'kelas'])
            ->where('hari', $hari)
            ->where('status_jadwal', 'Aktif')
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai);

        if ($ignoreId !== null) {
            $baseQuery->where('id_jadwal', '!=', $ignoreId);
        }

        // 1. Cek bentrok Guru (guru mengajar di 2 kelas bersamaan)
        $bentrokGuru = (clone $baseQuery)
            ->where('id_guru', $idGuru)
            ->first();

        if ($bentrokGuru) {
            $namaGuru  = $bentrokGuru->guru->user->nama ?? 'Guru tersebut';
            $namaKelas = $bentrokGuru->kelas->nama_kelas ?? '-';
            $jamBentrok = substr($bentrokGuru->jam_mulai, 0, 5) . ' - ' . substr($bentrokGuru->jam_selesai, 0, 5);

            return "Bentrok Jadwal Guru! {$namaGuru} sudah terdaftar mengajar {$bentrokGuru->mata_pelajaran} di kelas {$namaKelas} pada hari {$hari} pukul {$jamBentrok} WIB.";
        }

        // 2. Cek bentrok Kelas (1 kelas diisi 2 pelajaran bersamaan)
        $bentrokKelas = (clone $baseQuery)
            ->where('id_kelas', $idKelas)
            ->first();

        if ($bentrokKelas) {
            $namaKelas = $bentrokKelas->kelas->nama_kelas ?? 'Kelas tersebut';
            $namaGuru  = $bentrokKelas->guru->user->nama ?? '-';
            $jamBentrok = substr($bentrokKelas->jam_mulai, 0, 5) . ' - ' . substr($bentrokKelas->jam_selesai, 0, 5);

            return "Bentrok Jadwal Kelas! Kelas {$namaKelas} sudah memiliki jadwal {$bentrokKelas->mata_pelajaran} ({$namaGuru}) pada hari {$hari} pukul {$jamBentrok} WIB.";
        }

        // 3. Cek bentrok Ruangan (jika kolom ruang diisi)
        $ruangBersih = trim((string) $ruang);
        if ($ruangBersih !== '') {
            $bentrokRuang = (clone $baseQuery)
                ->whereNotNull('ruang')
                ->whereRaw('LOWER(TRIM(ruang)) = ?', [mb_strtolower($ruangBersih)])
                ->first();

            if ($bentrokRuang) {
                $namaKelas = $bentrokRuang->kelas->nama_kelas ?? '-';
                $jamBentrok = substr($bentrokRuang->jam_mulai, 0, 5) . ' - ' . substr($bentrokRuang->jam_selesai, 0, 5);

                return "Bentrok Ruangan! Ruang {$bentrokRuang->ruang} sedang digunakan oleh kelas {$namaKelas} ({$bentrokRuang->mata_pelajaran}) pada hari {$hari} pukul {$jamBentrok} WIB.";
            }
        }

        return null;
    }

    public function index()
    {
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

        $data_guru = Guru::with('user')
            ->get()
            ->sortBy(fn ($g) => mb_strtolower($g->user->nama ?? ''), SORT_NATURAL)
            ->values();

        $data_kelas = Kelas::orderBy('tingkat')
            ->get()
            ->sortBy('nama_kelas', SORT_NATURAL)
            ->values();

        return view('tu.data-jadwal', compact('data_jadwal', 'data_guru', 'data_kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_guru'        => 'required|exists:guru,id_guru',
            'id_kelas'       => 'required|exists:kelas,id_kelas',
            'mata_pelajaran' => 'required|string|max:150',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
            'ruang'          => 'nullable|string|max:50',
            'status_jadwal'  => 'nullable|in:Aktif,Nonaktif',
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
        ]);

        // Pastikan guru yang dipilih berstatus Aktif
        $guruTerpilih = Guru::with('user')->findOrFail($request->id_guru);
        if (($guruTerpilih->user->status ?? 'Aktif') !== 'Aktif') {
            return redirect('/tu/data-jadwal')
                ->withInput()
                ->with('error', 'Guru yang dipilih berstatus Nonaktif dan tidak dapat ditambahkan ke jadwal baru.');
        }

        $jamMulaiNorm   = Carbon::parse($request->jam_mulai)->format('H:i:s');
        $jamSelesaiNorm = Carbon::parse($request->jam_selesai)->format('H:i:s');
        $statusJadwal   = $request->status_jadwal ?? 'Aktif';

        if ($statusJadwal === 'Aktif') {
            $pesanBentrok = $this->cekBentrokJadwal(
                $request->hari,
                $jamMulaiNorm,
                $jamSelesaiNorm,
                (int) $request->id_guru,
                (int) $request->id_kelas,
                $request->ruang
            );

            if ($pesanBentrok) {
                return redirect('/tu/data-jadwal')
                    ->withInput()
                    ->with('error', $pesanBentrok);
            }
        }

        $jadwal = Jadwal::create([
            'id_guru'        => $request->id_guru,
            'id_kelas'       => $request->id_kelas,
            'mata_pelajaran' => $request->mata_pelajaran,
            'hari'           => $request->hari,
            'jam_mulai'      => $jamMulaiNorm,
            'jam_selesai'    => $jamSelesaiNorm,
            'ruang'          => $request->ruang,
            'status_jadwal'  => $statusJadwal,
        ]);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menambahkan Jadwal',
            'nama_tabel' => 'jadwal',
            'id_record'  => $jadwal->id_jadwal,
            'nilai_baru' => json_encode($jadwal->toArray()),
            'ip_address' => $request->ip(),
            'waktu'      => Carbon::now('Asia/Jakarta'),
        ]);

        return redirect('/tu/data-jadwal')->with('success', 'Data jadwal berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $request->validate([
            'id_guru'        => 'required|exists:guru,id_guru',
            'id_kelas'       => 'required|exists:kelas,id_kelas',
            'mata_pelajaran' => 'required|string|max:150',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
            'ruang'          => 'nullable|string|max:50',
            'status_jadwal'  => 'nullable|in:Aktif,Nonaktif',
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
        ]);

        // Jika mengganti guru ke guru baru, pastikan guru penggantinya berstatus Aktif
        if ((int) $request->id_guru !== (int) $jadwal->id_guru) {
            $guruBaru = Guru::with('user')->findOrFail($request->id_guru);
            if (($guruBaru->user->status ?? 'Aktif') !== 'Aktif') {
                return redirect('/tu/data-jadwal')
                    ->withInput()
                    ->with('error', 'Guru pengganti yang dipilih berstatus Nonaktif. Pilih guru yang masih Aktif.');
            }
        }

        $jamMulaiNorm   = Carbon::parse($request->jam_mulai)->format('H:i:s');
        $jamSelesaiNorm = Carbon::parse($request->jam_selesai)->format('H:i:s');
        $statusJadwal   = $request->status_jadwal ?? 'Aktif';

        if ($statusJadwal === 'Aktif') {
            $pesanBentrok = $this->cekBentrokJadwal(
                $request->hari,
                $jamMulaiNorm,
                $jamSelesaiNorm,
                (int) $request->id_guru,
                (int) $request->id_kelas,
                $request->ruang,
                (int) $jadwal->id_jadwal
            );

            if ($pesanBentrok) {
                return redirect('/tu/data-jadwal')
                    ->withInput()
                    ->with('error', $pesanBentrok);
            }
        }

        $nilaiLama = json_encode($jadwal->toArray());

        $jadwal->update([
            'id_guru'        => $request->id_guru,
            'id_kelas'       => $request->id_kelas,
            'mata_pelajaran' => $request->mata_pelajaran,
            'hari'           => $request->hari,
            'jam_mulai'      => $jamMulaiNorm,
            'jam_selesai'    => $jamSelesaiNorm,
            'ruang'          => $request->ruang,
            'status_jadwal'  => $statusJadwal,
        ]);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Memperbarui Jadwal',
            'nama_tabel' => 'jadwal',
            'id_record'  => $jadwal->id_jadwal,
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => json_encode($jadwal->toArray()),
            'ip_address' => $request->ip(),
            'waktu'      => Carbon::now('Asia/Jakarta'),
        ]);

        return redirect('/tu/data-jadwal')->with('success', 'Data jadwal berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        if ($jadwal->pertemuan()->exists()) {
            return redirect('/tu/data-jadwal')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah memiliki riwayat pertemuan/presensi. Ubah status jadwal menjadi Nonaktif.');
        }

        $nilaiLama = json_encode($jadwal->toArray());
        $jadwal->delete();

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menghapus Jadwal',
            'nama_tabel' => 'jadwal',
            'id_record'  => $id,
            'nilai_lama' => $nilaiLama,
            'ip_address' => $request->ip(),
            'waktu'      => Carbon::now('Asia/Jakarta'),
        ]);

        return redirect('/tu/data-jadwal')->with('success', 'Data jadwal berhasil dihapus!');
    }
}