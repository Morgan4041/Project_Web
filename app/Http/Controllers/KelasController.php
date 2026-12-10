<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\User;

class KelasController extends Controller
{
    public function index()
    {
        $data_kelas = Kelas::with(['waliKelas.user', 'sekretaris'])->get();
        $data_guru = Guru::with('user')->get();
        // Daftar user ber-role Sekretaris untuk dipilih menjadi sekretaris kelas
        $data_sekretaris = User::where('role', 'Sekretaris')->where('status', 'Aktif')->get();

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
        Kelas::findOrFail($id)->delete();
        return redirect('/tu/data-kelas')->with('success', 'Data kelas berhasil dihapus!');
    }
}