<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\AuditLog;

class JadwalController extends Controller
{
    public function index()
    {
        $data_jadwal = Jadwal::with([
            'guru.user',
            'kelas',
            'pertemuan' => function ($query) {$query->orderBy('tanggal', 'asc')->orderBy('id_pertemuan', 'asc');
            },
            'pertemuan.presensiGuru',
            'pertemuan.guru.user',
        ])
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();

        $data_guru = Guru::with('user')->get();$data_kelas = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();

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
        ]);

        $jadwal = Jadwal::create([
            'id_guru'        => $request->id_guru,
            'id_kelas'       => $request->id_kelas,
            'mata_pelajaran' => $request->mata_pelajaran,
            'hari'           => $request->hari,
            'jam_mulai'      => $request->jam_mulai,
            'jam_selesai'    => $request->jam_selesai,
            'ruang'          => $request->ruang,
            'status_jadwal'  => $request->status_jadwal ?? 'Aktif',
        ]);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menambahkan Jadwal',
            'nama_tabel' => 'jadwal',
            'id_record'  => $jadwal->id_jadwal,
            'nilai_baru' => json_encode($jadwal->toArray()),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/data-jadwal')->with('success', 'Data jadwal berhasil ditambahkan!');
    }

    public function update(Request $request,$id)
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
        ]);

        $nilaiLama = json_encode($jadwal->toArray());

        $jadwal->update([
            'id_guru'        => $request->id_guru,
            'id_kelas'       => $request->id_kelas,
            'mata_pelajaran' => $request->mata_pelajaran,
            'hari'           => $request->hari,
            'jam_mulai'      => $request->jam_mulai,
            'jam_selesai'    => $request->jam_selesai,
            'ruang'          => $request->ruang,
            'status_jadwal'  => $request->status_jadwal ?? 'Aktif',
        ]);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Memperbarui Jadwal',
            'nama_tabel' => 'jadwal',
            'id_record'  => $jadwal->id_jadwal,
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => json_encode($jadwal->toArray()),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/data-jadwal')->with('success', 'Data jadwal berhasil diperbarui!');
    }

    public function destroy(Request $request,$id)
    {
        $jadwal = Jadwal::findOrFail($id);$nilaiLama = json_encode($jadwal->toArray());$jadwal->delete();

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menghapus Jadwal',
            'nama_tabel' => 'jadwal',
            'id_record'  => $id,
            'nilai_lama' => $nilaiLama,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/data-jadwal')->with('success', 'Data jadwal berhasil dihapus!');
    }
}