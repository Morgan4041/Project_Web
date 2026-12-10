<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TindakLanjut;
use App\Models\PresensiGuru;
use App\Models\Guru;

class TindakLanjutController extends Controller
{
    public function index()
    {
        $daftar_tindak_lanjut = TindakLanjut::with([
                'presensiGuru.guru.user',
                'presensiGuru.pertemuan.jadwal.kelas',
                'petugasTu',
                'guruPengganti.user',
            ])
            ->orderByDesc('tanggal')
            ->get();

        // Daftar presensi guru bermasalah / tidak hadir untuk ditindaklanjuti TU
        $presensi_perlu_tindakan = PresensiGuru::with(['guru.user', 'pertemuan.jadwal.kelas'])
            ->whereIn('status', [
                'Izin',
                'Sakit',
                'Dinas Luar',
                'Izin/Sakit/Dinas',
                'Tidak Masuk',
                'Tanpa Keterangan',
                'Alpa',
                'Memberi Tugas',
                'Meninggalkan Kelas',
            ])
            ->orderByDesc('tanggal')
            ->get();

        $daftar_guru = Guru::with('user')->get();

        return view('tu.tindak-lanjut', compact(
            'daftar_tindak_lanjut',
            'presensi_perlu_tindakan',
            'daftar_guru'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_presensi_guru'    => 'required|exists:presensi_guru,id_presensi_guru',
            'id_guru'             => 'nullable|exists:guru,id_guru',
            'jenis_tindak_lanjut' => 'required|string|max:100',
            'status'              => 'required|string|max:50',
            'catatan'             => 'nullable|string|max:500',
            'tanggal'             => 'required|date',
        ]);

        TindakLanjut::create([
            'id_presensi_guru'    => $request->id_presensi_guru,
            'id_user'             => Auth::id(),
            'id_guru'             => $request->id_guru,
            'jenis_tindak_lanjut' => $request->jenis_tindak_lanjut,
            'status'              => $request->status,
            'catatan'             => $request->catatan,
            'tanggal'             => $request->tanggal,
        ]);

        return redirect('/tu/tindak-lanjut')->with('success', 'Tindak lanjut berhasil dicatat!');
    }

    public function update(Request $request, $id)
    {
        $tindakLanjut = TindakLanjut::findOrFail($id);

        $request->validate([
            'status'  => 'required|string|max:50',
            'id_guru' => 'nullable|exists:guru,id_guru',
            'catatan' => 'nullable|string|max:500',
        ]);

        $tindakLanjut->update([
            'status'  => $request->status,
            'id_guru' => $request->id_guru,
            'catatan' => $request->catatan,
        ]);

        return redirect('/tu/tindak-lanjut')->with('success', 'Status tindak lanjut berhasil diperbarui!');
    }
}