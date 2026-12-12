<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\User;
use App\Models\Jadwal;

class KelasController extends Controller
{
    public function index()
    {
        $data_kelas = Kelas::with(['waliKelas.user', 'sekretaris'])
            ->orderBy('tingkat')
            ->get()
            ->sortBy('nama_kelas', SORT_NATURAL)
            ->values();

        $data_guru = Guru::with('user')
            ->get()
            ->sortBy(fn ($g) => mb_strtolower($g->user->nama ?? ''), SORT_NATURAL)
            ->values();

        $data_sekretaris = User::where('role', 'Sekretaris')
            ->orderBy('nama')
            ->get();

        return view('tu.data-kelas', compact('data_kelas', 'data_guru', 'data_sekretaris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas'    => 'required|string|max:50',
            'tingkat'       => 'required|integer',
            'tahun_ajaran'  => 'required|string|max:20',
            'id_wali_kelas' => 'nullable|exists:guru,id_guru',
            'id_sekretaris' => 'nullable|exists:users,id_user|unique:kelas,id_sekretaris',
        ]);

        if ($request->filled('id_wali_kelas')) {
            $wali = Guru::with('user')->findOrFail($request->id_wali_kelas);
            if (($wali->user->status ?? 'Aktif') !== 'Aktif') {
                return redirect('/tu/data-kelas')
                    ->withInput()
                    ->with('error', 'Wali kelas yang dipilih berstatus Nonaktif. Pilih guru yang masih Aktif.');
            }
        }

        if ($request->filled('id_sekretaris')) {
            $sekre = User::findOrFail($request->id_sekretaris);
            if (($sekre->status ?? 'Aktif') !== 'Aktif') {
                return redirect('/tu/data-kelas')
                    ->withInput()
                    ->with('error', 'Akun sekretaris yang dipilih berstatus Nonaktif. Pilih sekretaris yang masih Aktif.');
            }
        }

        Kelas::create($request->only([
            'nama_kelas',
            'tingkat',
            'tahun_ajaran',
            'id_wali_kelas',
            'id_sekretaris',
        ]));

        return redirect('/tu/data-kelas')->with('success', 'Data kelas berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $request->validate([
            'nama_kelas'    => 'required|string|max:50',
            'tingkat'       => 'required|integer',
            'tahun_ajaran'  => 'required|string|max:20',
            'id_wali_kelas' => 'nullable|exists:guru,id_guru',
            'id_sekretaris' => 'nullable|exists:users,id_user|unique:kelas,id_sekretaris,' . $kelas->id_kelas . ',id_kelas',
        ]);

        if ($request->filled('id_wali_kelas') && (int) $request->id_wali_kelas !== (int) $kelas->id_wali_kelas) {
            $wali = Guru::with('user')->findOrFail($request->id_wali_kelas);
            if (($wali->user->status ?? 'Aktif') !== 'Aktif') {
                return redirect('/tu/data-kelas')
                    ->withInput()
                    ->with('error', 'Wali kelas pengganti berstatus Nonaktif. Pilih guru yang masih Aktif.');
            }
        }

        if ($request->filled('id_sekretaris') && (int) $request->id_sekretaris !== (int) $kelas->id_sekretaris) {
            $sekre = User::findOrFail($request->id_sekretaris);
            if (($sekre->status ?? 'Aktif') !== 'Aktif') {
                return redirect('/tu/data-kelas')
                    ->withInput()
                    ->with('error', 'Akun sekretaris pengganti berstatus Nonaktif. Pilih sekretaris yang masih Aktif.');
            }
        }

        $kelas->update($request->only([
            'nama_kelas',
            'tingkat',
            'tahun_ajaran',
            'id_wali_kelas',
            'id_sekretaris',
        ]));

        return redirect('/tu/data-kelas')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        if (Jadwal::where('id_kelas', $kelas->id_kelas)->exists()) {
            return redirect('/tu/data-kelas')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki data jadwal mengajar.');
        }

        $kelas->delete();
        return redirect('/tu/data-kelas')->with('success', 'Data kelas berhasil dihapus!');
    }
}