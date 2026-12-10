<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\KunciPresensi;
use App\Models\AuditLog;

class KunciPresensiController extends Controller
{
    public function index()
    {
        $data_kunci = KunciPresensi::orderByDesc('tanggal')->get();
        return view('tu.kunci-presensi', compact('data_kunci'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'    => 'required|date',
            'jam_mulai'  => 'required',
            'jam_tutup'  => 'required|after:jam_mulai',
            'target'     => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'jam_tutup.after' => 'Jam tutup absen harus lebih lambat dari jam mulai absen.',
        ]);

        $kunci = KunciPresensi::whereDate('tanggal', $request->tanggal)->first();

        $payload = [
            'tanggal' => $request->tanggal,
        ];

        if (Schema::hasColumn('kunci_presensi', 'jam_mulai')) {
            $payload['jam_mulai'] = $request->jam_mulai;
        }

        // Cek semua kemungkinan nama kolom jam tutup di database
        if (Schema::hasColumn('kunci_presensi', 'batas_waktu_input')) {
            $payload['batas_waktu_input'] = $request->jam_tutup;
        } elseif (Schema::hasColumn('kunci_presensi', 'jam_tutup')) {
            $payload['jam_tutup'] = $request->jam_tutup;
        } elseif (Schema::hasColumn('kunci_presensi', 'jam_batas')) {
            $payload['jam_batas'] = $request->jam_tutup;
        } elseif (Schema::hasColumn('kunci_presensi', 'batas_waktu')) {
            $payload['batas_waktu'] = $request->jam_tutup;
        }

        // Petakan nilai target agar selalu sesuai dengan ENUM ('Sekretaris' / 'Semua')
        $targetValue = $request->target ?? 'Sekretaris';
        if (str_contains($targetValue, 'Sekretaris')) {
            $targetValue = 'Sekretaris';
        } elseif (str_contains($targetValue, 'Semua')) {
            $targetValue = 'Semua';
        }

        if (Schema::hasColumn('kunci_presensi', 'jenis_pengguna')) {
            $payload['jenis_pengguna'] = $targetValue;
        } elseif (Schema::hasColumn('kunci_presensi', 'target')) {
            $payload['target'] = $targetValue;
        }

        // Sesuaikan dengan nama kolom status asli (status_kunci / status)
        if (Schema::hasColumn('kunci_presensi', 'status_kunci')) {
            $payload['status_kunci'] = 'Terkunci';
        } elseif (Schema::hasColumn('kunci_presensi', 'status')) {
            $payload['status'] = 'Terkunci';
        }

        if (Schema::hasColumn('kunci_presensi', 'keterangan')) {
            $payload['keterangan'] = $request->keterangan;
        }

        if (Schema::hasColumn('kunci_presensi', 'id_user')) {
            $payload['id_user'] = Auth::id();
        }

        if ($kunci) {
            $kunci->update($payload);
            $aksi = 'Memperbarui Kunci Presensi';
        } else {
            $kunci = KunciPresensi::create($payload);
            $aksi = 'Menyetel Kunci Presensi';
        }

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => $aksi,
            'nama_tabel' => 'kunci_presensi',
            'id_record'  => $kunci->id_kunci ?? $kunci->id_kunci_presensi ?? $kunci->id ?? 0,
            'nilai_baru' => json_encode($payload),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/kunci-presensi')->with('success', 'Aturan jam akses presensi berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $kunci = KunciPresensi::findOrFail($id);
        $kunci->update($request->all());

        return redirect('/tu/kunci-presensi')->with('success', 'Data kunci presensi diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $kunci = KunciPresensi::findOrFail($id);
        $nilaiLama = json_encode($kunci->toArray());
        $kunci->delete();

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Membuka / Menghapus Kunci Presensi',
            'nama_tabel' => 'kunci_presensi',
            'id_record'  => $id,
            'nilai_lama' => $nilaiLama,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/kunci-presensi')->with('success', 'Kunci presensi dihapus, akses dibuka kembali!');
    }
}