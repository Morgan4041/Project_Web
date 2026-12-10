<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Pengumuman;
use App\Models\AuditLog;

class PengumumanController extends Controller
{
    private function getKolom(): array
    {
        $cols = Schema::hasTable('pengumuman') ? Schema::getColumnListing('pengumuman') : [];

        return [
            'pk'      => collect(['id_pengumuman', 'id'])->first(fn($c) => in_array($c, $cols)) ?? ($cols[0] ?? 'id_pengumuman'),
            'judul'   => collect(['judul', 'judul_pengumuman', 'title'])->first(fn($c) => in_array($c, $cols)) ?? 'judul',
            'isi'     => collect(['isi', 'isi_pengumuman', 'konten', 'pesan'])->first(fn($c) => in_array($c, $cols)) ?? 'isi',
            'target'  => collect(['target_role', 'target', 'untuk_role', 'tujuan'])->first(fn($c) => in_array($c, $cols)),
            'status'  => collect(['status', 'status_pengumuman', 'is_aktif'])->first(fn($c) => in_array($c, $cols)),
            'tanggal' => collect(['tanggal_dibuat', 'tanggal', 'waktu_dibuat', 'created_at'])->first(fn($c) => in_array($c, $cols)),
            'user'    => collect(['id_user', 'id_user_pembuat', 'dibuat_oleh'])->first(fn($c) => in_array($c, $cols)),
        ];
    }

    public function index()
    {
        $kolom = $this->getKolom();
        $kolomUrut = $kolom['tanggal'] ?: $kolom['pk'];

        $data_pengumuman = Pengumuman::orderByDesc($kolomUrut)->get();

        return view('tu.pengumuman', compact('data_pengumuman', 'kolom'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'isi'         => 'required|string|max:3000',
            'target_role' => 'nullable|string|max:50',
            'status'      => 'nullable|in:Aktif,Nonaktif',
        ]);

        $kolom = $this->getKolom();

        $payload = [
            $kolom['judul'] => $request->judul,
            $kolom['isi']   => $request->isi,
        ];

        if ($kolom['target']) {
            $payload[$kolom['target']] = $request->target_role ?? 'Semua';
        }
        if ($kolom['status']) {
            $payload[$kolom['status']] = $request->status ?? 'Aktif';
        }
        if ($kolom['tanggal']) {
            $payload[$kolom['tanggal']] = now();
        }
        if ($kolom['user']) {
            $payload[$kolom['user']] = Auth::id();
        }
        if (Schema::hasColumn('pengumuman', 'tanggal_mulai')) {
            $payload['tanggal_mulai'] = now()->toDateString();
        }
        if (Schema::hasColumn('pengumuman', 'tanggal_selesai')) {
            $payload['tanggal_selesai'] = now()->addDays(30)->toDateString();
        }

        $pengumuman = Pengumuman::create($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menerbitkan Pengumuman: ' . $request->judul,
            'nama_tabel' => 'pengumuman',
            'id_record'  => $pengumuman->{$kolom['pk']} ?? 0,
            'nilai_baru' => json_encode([
                'judul'  => $request->judul,
                'target' => $request->target_role ?? 'Semua',
            ]),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengumuman')->with('success', 'Pengumuman berhasil diterbitkan!');
    }

    public function update(Request $request, $id)
    {
        $kolom = $this->getKolom();
        $pengumuman = Pengumuman::where($kolom['pk'], $id)->firstOrFail();

        $request->validate([
            'judul'       => 'required|string|max:255',
            'isi'         => 'required|string|max:3000',
            'target_role' => 'nullable|string|max:50',
            'status'      => 'nullable|in:Aktif,Nonaktif',
        ]);

        $judulLama = $pengumuman->{$kolom['judul']};

        $payload = [
            $kolom['judul'] => $request->judul,
            $kolom['isi']   => $request->isi,
        ];

        if ($kolom['target'] && $request->filled('target_role')) {
            $payload[$kolom['target']] = $request->target_role;
        }
        if ($kolom['status'] && $request->filled('status')) {
            $payload[$kolom['status']] = $request->status;
        }

        $pengumuman->update($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Memperbarui Pengumuman: ' . $request->judul,
            'nama_tabel' => 'pengumuman',
            'id_record'  => $id,
            'nilai_lama' => json_encode(['judul' => $judulLama]),
            'nilai_baru' => json_encode(['judul' => $request->judul, 'status' => $request->status ?? 'Aktif']),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengumuman')->with('success', 'Pengumuman berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $kolom = $this->getKolom();
        $pengumuman = Pengumuman::where($kolom['pk'], $id)->firstOrFail();
        $judulLama = $pengumuman->{$kolom['judul']};

        $pengumuman->delete();

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menghapus Pengumuman: ' . $judulLama,
            'nama_tabel' => 'pengumuman',
            'id_record'  => $id,
            'nilai_lama' => json_encode(['judul' => $judulLama]),
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengumuman')->with('success', 'Pengumuman berhasil dihapus!');
    }
}