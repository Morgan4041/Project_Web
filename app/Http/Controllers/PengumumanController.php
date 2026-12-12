<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Pengumuman;
use App\Models\AuditLog;

class PengumumanController extends Controller
{
    public function index()
    {
        $data_pengumuman = Pengumuman::with('pembuat')
            ->orderByDesc('tanggal_dibuat')
            ->orderByDesc('id_pengumuman')
            ->get();

        // Tetap disediakan sebagai fallback jika blade lama masih mengakses $kolom
        $kolom = [
            'pk'      => 'id_pengumuman',
            'judul'   => 'judul',
            'isi'     => 'isi',
            'target'  => null,
            'status'  => null,
            'tanggal' => 'tanggal_dibuat',
            'user'    => 'id_user',
        ];

        return view('tu.pengumuman', compact('data_pengumuman', 'kolom'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'           => 'required|string|max:255',
            'isi'             => 'required|string|max:3000',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tayang tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $sekarang = Carbon::now('Asia/Jakarta');

        $pengumuman = Pengumuman::create([
            'id_user'         => Auth::id(),
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'tanggal_dibuat'  => $sekarang,
        ]);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menerbitkan Pengumuman: ' . $request->judul,
            'nama_tabel' => 'pengumuman',
            'id_record'  => $pengumuman->id_pengumuman,
            'nilai_baru' => json_encode([
                'judul'           => $request->judul,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
            ]),
            'ip_address' => $request->ip(),
            'waktu'      => $sekarang,
        ]);

        return redirect('/tu/pengumuman')->with('success', 'Pengumuman berhasil diterbitkan!');
    }

    public function update(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $request->validate([
            'judul'           => 'required|string|max:255',
            'isi'             => 'required|string|max:3000',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tayang tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $dataLama = [
            'judul'           => $pengumuman->judul,
            'tanggal_mulai'   => $pengumuman->tanggal_mulai,
            'tanggal_selesai' => $pengumuman->tanggal_selesai,
        ];

        $pengumuman->update([
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ]);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Memperbarui Pengumuman: ' . $request->judul,
            'nama_tabel' => 'pengumuman',
            'id_record'  => $pengumuman->id_pengumuman,
            'nilai_lama' => json_encode($dataLama),
            'nilai_baru' => json_encode([
                'judul'           => $request->judul,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
            ]),
            'ip_address' => $request->ip(),
            'waktu'      => Carbon::now('Asia/Jakarta'),
        ]);

        return redirect('/tu/pengumuman')->with('success', 'Pengumuman berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $judulLama = $pengumuman->judul;

        $pengumuman->delete();

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menghapus Pengumuman: ' . $judulLama,
            'nama_tabel' => 'pengumuman',
            'id_record'  => $id,
            'nilai_lama' => json_encode(['judul' => $judulLama]),
            'ip_address' => $request->ip(),
            'waktu'      => Carbon::now('Asia/Jakarta'),
        ]);

        return redirect('/tu/pengumuman')->with('success', 'Pengumuman berhasil dihapus!');
    }
}