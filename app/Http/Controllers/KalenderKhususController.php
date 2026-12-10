<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\KalenderKhusus;
use App\Models\AuditLog;

class KalenderKhususController extends Controller
{
    public function index()
    {
        $kolomUrut = Schema::hasColumn('kalender_khusus', 'tanggal_mulai')
            ? 'tanggal_mulai'
            : (Schema::hasColumn('kalender_khusus', 'tanggal') ? 'tanggal' : 'id_kalender');

        $data_kalender = KalenderKhusus::orderByDesc($kolomUrut)->get();

        return view('tu.kalender-khusus', compact('data_kalender'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'nama_kegiatan'   => 'required|string|max:255',
            'jenis'           => 'required|string|max:100',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        $payload = [];

        if (Schema::hasColumn('kalender_khusus', 'tanggal_mulai')) {
            $payload['tanggal_mulai'] = $request->tanggal_mulai;
        }
        if (Schema::hasColumn('kalender_khusus', 'tanggal_selesai')) {
            $payload['tanggal_selesai'] = $request->tanggal_selesai;
        }
        if (Schema::hasColumn('kalender_khusus', 'tanggal')) {
            $payload['tanggal'] = $request->tanggal_mulai;
        }
        if (Schema::hasColumn('kalender_khusus', 'nama_kegiatan')) {
            $payload['nama_kegiatan'] = $request->nama_kegiatan;
        }
        if (Schema::hasColumn('kalender_khusus', 'jenis')) {
            $payload['jenis'] = $request->jenis;
        }
        if (Schema::hasColumn('kalender_khusus', 'keterangan')) {
            $payload['keterangan'] = $request->keterangan ?? $request->nama_kegiatan;
        }
        if (Schema::hasColumn('kalender_khusus', 'id_user')) {
            $payload['id_user'] = Auth::id();
        }

        $kalender = KalenderKhusus::create($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menambahkan Agenda Kalender Khusus',
            'nama_tabel' => 'kalender_khusus',
            'id_record'  => $kalender->id_kalender ?? $kalender->id ?? 0,
            'nilai_baru' => json_encode($payload),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/kalender-khusus')->with('success', 'Agenda kalender khusus berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kalender = KalenderKhusus::findOrFail($id);

        $request->validate([
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'nama_kegiatan'   => 'required|string|max:255',
            'jenis'           => 'required|string|max:100',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        $nilaiLama = json_encode($kalender->toArray());
        $payload = [];

        if (Schema::hasColumn('kalender_khusus', 'tanggal_mulai')) {
            $payload['tanggal_mulai'] = $request->tanggal_mulai;
        }
        if (Schema::hasColumn('kalender_khusus', 'tanggal_selesai')) {
            $payload['tanggal_selesai'] = $request->tanggal_selesai;
        }
        if (Schema::hasColumn('kalender_khusus', 'tanggal')) {
            $payload['tanggal'] = $request->tanggal_mulai;
        }
        if (Schema::hasColumn('kalender_khusus', 'nama_kegiatan')) {
            $payload['nama_kegiatan'] = $request->nama_kegiatan;
        }
        if (Schema::hasColumn('kalender_khusus', 'jenis')) {
            $payload['jenis'] = $request->jenis;
        }
        if (Schema::hasColumn('kalender_khusus', 'keterangan')) {
            $payload['keterangan'] = $request->keterangan ?? $request->nama_kegiatan;
        }

        $kalender->update($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Memperbarui Agenda Kalender Khusus',
            'nama_tabel' => 'kalender_khusus',
            'id_record'  => $kalender->id_kalender ?? $kalender->id ?? $id,
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => json_encode($payload),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/kalender-khusus')->with('success', 'Agenda kalender khusus berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $kalender = KalenderKhusus::findOrFail($id);
        $nilaiLama = json_encode($kalender->toArray());
        $kalender->delete();

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menghapus Agenda Kalender Khusus',
            'nama_tabel' => 'kalender_khusus',
            'id_record'  => $id,
            'nilai_lama' => $nilaiLama,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/kalender-khusus')->with('success', 'Agenda kalender khusus berhasil dihapus!');
    }
}