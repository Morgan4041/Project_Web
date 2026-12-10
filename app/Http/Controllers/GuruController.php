<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\PresensiGuru;
use App\Models\AuditLog;

class GuruController extends Controller
{
    // =====================================================
    // BAGIAN 1: DATA MASTER GURU
    // =====================================================

    public function index()
    {
        $data_guru = Guru::with('user')->get();$data_users = User::orderBy('role')->orderBy('nama')->get();

        return view('tu.data-master', compact('data_guru', 'data_users'));
    }

    public function store(Request $request)
    {
        // Dukungan kompatibilitas jika form mengirim 1 data tunggal atau multi-baris (array guru)
        if (!$request->has('guru') && $request->has('nama')) {$request->merge([
                'guru' => [$request->only(['nama', 'username', 'email', 'password', 'nip', 'no_hp', 'status_kepegawaian'])]
            ]);
        }

        $request->validate([
            'guru'                      => 'required|array|min:1',
            'guru.*.nama'               => 'required|string|max:255',
            'guru.*.username'           => 'required|string|max:100|distinct|unique:users,username',
            'guru.*.email'              => 'required|email|max:255|distinct|unique:users,email',
            'guru.*.password'           => 'required|string|min:6',
            'guru.*.nip'                => 'nullable|string|max:50|distinct|unique:guru,nip',
            'guru.*.no_hp'              => 'nullable|string|max:20',
            'guru.*.status_kepegawaian' => 'nullable|string|max:100',
        ], [
            'guru.*.nama.required'     => 'Nama guru pada baris ke-:position wajib diisi.',
            'guru.*.username.required' => 'Username pada baris ke-:position wajib diisi.',
            'guru.*.username.distinct' => 'Username pada baris ke-:position tidak boleh sama dengan baris lain.',
            'guru.*.username.unique'   => 'Username pada baris ke-:position sudah digunakan akun lain.',
            'guru.*.email.required'    => 'Email pada baris ke-:position wajib diisi.',
            'guru.*.email.email'       => 'Format email pada baris ke-:position tidak valid.',
            'guru.*.email.distinct'    => 'Email pada baris ke-:position tidak boleh sama dengan baris lain.',
            'guru.*.email.unique'      => 'Email pada baris ke-:position sudah terdaftar.',
            'guru.*.password.required' => 'Password pada baris ke-:position wajib diisi.',
            'guru.*.password.min'      => 'Password pada baris ke-:position minimal 6 karakter.',
            'guru.*.nip.distinct'      => 'NIP pada baris ke-:position tidak boleh sama dengan baris lain.',
            'guru.*.nip.unique'        => 'NIP pada baris ke-:position sudah terdaftar.',
        ]);

        $jumlahTersimpan = 0;

        DB::transaction(function () use ($request, &$jumlahTersimpan) {
            foreach ($request->guru as $item) {$user = User::create([
                    'nama'     => $item['nama'],
                    'username' => $item['username'],
                    'email'    => $item['email'],
                    'password' => Hash::make($item['password']),
                    'role'     => 'Guru',
                    'status'   => 'Aktif',
                ]);

                $guru = Guru::create([
                    'id_user'            => $user->id_user,
                    'nip'                => $item['nip'] ?? null,
                    'no_hp'              => $item['no_hp'] ?? null,
                    'status_kepegawaian' => $item['status_kepegawaian'] ?? null,
                ]);

                AuditLog::create([
                    'id_user'    => Auth::id(),
                    'aksi'       => 'Menambahkan Data Guru',
                    'nama_tabel' => 'guru',
                    'id_record'  => $guru->id_guru,
                    'nilai_baru' => json_encode([
                        'nama'     => $user->nama,
                        'username' => $user->username,
                        'nip'      => $guru->nip,
                    ]),
                    'ip_address' => $request->ip(),
                    'waktu'      => now(),
                ]);

                $jumlahTersimpan++;
            }
        });

        $pesan =$jumlahTersimpan > 1
            ? "Berhasil menambahkan {$jumlahTersimpan} data guru beserta akun login sekaligus!"
            : "Data guru dan akun login berhasil ditambahkan!";

        return redirect('/tu/data-master')->with('success', $pesan);
    }

    public function update(Request $request,$id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        $request->validate([
            'nama'               => 'required|string|max:255',
            'username'           => 'required|string|max:100|unique:users,username,' . $guru->id_user . ',id_user',
            'email'              => 'required|email|max:255|unique:users,email,' . $guru->id_user . ',id_user',
            'nip'                => 'nullable|string|max:50|unique:guru,nip,' . $guru->id_guru . ',id_guru',
            'no_hp'              => 'nullable|string|max:20',
            'status_kepegawaian' => 'nullable|string|max:100',
            'status'             => 'nullable|in:Aktif,Nonaktif',
        ]);

        DB::transaction(function () use ($request,$guru) {
            if ($guru->user) {$dataUser = [
                    'nama'     => $request->nama,
                    'username' => $request->username,
                    'email'    => $request->email,
                ];

                if ($request->filled('status')) {
                    $dataUser['status'] =$request->status;
                }

                if ($request->filled('password')) {
                    $dataUser['password'] = Hash::make($request->password);
                }

                $guru->user->update($dataUser);
            }

            $guru->update([
                'nip'                => $request->nip,
                'no_hp'              => $request->no_hp,
                'status_kepegawaian' => $request->status_kepegawaian,
            ]);
        });

        return redirect('/tu/data-master')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy(Request $request,$id)
    {
        $guru = Guru::with('user')->findOrFail($id);

        $punyaJadwal = Jadwal::where('id_guru',$guru->id_guru)->exists();
        $punyaPresensi = PresensiGuru::where('id_guru',$guru->id_guru)->exists();

            if ($punyaJadwal || $punyaPresensi) {
            return redirect('/tu/data-master')
                ->with('error', 'Data guru tidak dapat dihapus karena masih memiliki jadwal mengajar atau riwayat presensi. Ubah status akunnya menjadi Nonaktif saja.');
        }

        $userId =$guru->id_user;
        $namaGuru = $guru->user->nama ?? 'Guru #' . $guru->id_guru;

        DB::transaction(function () use ($guru,$userId, $namaGuru,$request) {
            Kelas::where('id_wali_kelas', $guru->id_guru)->update([
                'id_wali_kelas' => null,
            ]);

            $guru->delete();

            if ($userId) {
                User::where('id_user', $userId)->delete();
            }

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Menghapus Data Guru',
                'nama_tabel' => 'guru',
                'id_record'  => $guru->id_guru,
                'nilai_lama' => json_encode(['nama' => $namaGuru]),
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

        return redirect('/tu/data-master')->with('success', 'Data guru berhasil dihapus!');
    }

    // =====================================================
    // BAGIAN 2: DATA MASTER SEKRETARIS KELAS
    // =====================================================

    public function indexSekretaris()
    {
        $data_sekretaris = User::where('role', 'Sekretaris')
            ->orderBy('nama')
            ->get();

        $data_kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $kelas_by_sekretaris =$data_kelas->whereNotNull('id_sekretaris')->keyBy('id_sekretaris');

        return view('tu.data-sekretaris', compact('data_sekretaris', 'data_kelas', 'kelas_by_sekretaris'));
    }

    public function storeSekretaris(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email'    => 'nullable|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'id_kelas' => 'nullable|exists:kelas,id_kelas',
        ]);

        DB::transaction(function () use ($request) {
            $email =$request->filled('email')
                ? $request->email
                : strtolower($request->username) . '@sekretaris.monitera.sch.id';

            $user = User::create([
                'nama'     => $request->nama,
                'username' => $request->username,
                'email'    => $email,
                'password' => Hash::make($request->password),
                'role'     => 'Sekretaris',
                'status'   => 'Aktif',
            ]);

            if ($request->filled('id_kelas')) {
                Kelas::where('id_kelas', $request->id_kelas)->update([
                    'id_sekretaris' => $user->id_user,
                ]);
            }

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Menambahkan Akun Sekretaris',
                'nama_tabel' => 'users',
                'id_record'  => $user->id_user,
                'nilai_baru' => json_encode([
                    'nama'     => $user->nama,
                    'username' => $user->username,
                    'id_kelas' => $request->id_kelas,
                ]),
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

        return redirect('/tu/data-sekretaris')->with('success', 'Akun sekretaris kelas berhasil ditambahkan!');
    }

    public function updateSekretaris(Request $request,$id)
    {
        $user = User::where('role', 'Sekretaris')->findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,' . $user->id_user . ',id_user',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id_user . ',id_user',
            'password' => 'nullable|string|min:6',
            'status'   => 'required|in:Aktif,Nonaktif',
            'id_kelas' => 'nullable|exists:kelas,id_kelas',
        ]);

        DB::transaction(function () use ($request, $user) {$dataUpdate = [
                'nama'     => $request->nama,
                'username' => $request->username,
                'email'    => $request->email,
                'status'   => $request->status,
            ];

            if ($request->filled('password')) {
                $dataUpdate['password'] = Hash::make($request->password);
            }

            $user->update($dataUpdate);

            Kelas::where('id_sekretaris', $user->id_user)->update([
                'id_sekretaris' => null,
            ]);

            if ($request->filled('id_kelas')) {
                Kelas::where('id_kelas', $request->id_kelas)->update([
                    'id_sekretaris' => $user->id_user,
                ]);
            }
        });

        return redirect('/tu/data-sekretaris')->with('success', 'Data akun sekretaris berhasil diperbarui!');
    }

    public function destroySekretaris(Request $request,$id)
    {
        $user = User::where('role', 'Sekretaris')->findOrFail($id);

        DB::transaction(function () use ($user,$request) {
            Kelas::where('id_sekretaris', $user->id_user)->update([
                'id_sekretaris' => null,
            ]);

            $namaLama =$user->nama;
            $user->delete();

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Menghapus Akun Sekretaris',
                'nama_tabel' => 'users',
                'id_record'  => $user->id_user,
                'nilai_lama' => json_encode(['nama' => $namaLama]),
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);
        });

        return redirect('/tu/data-sekretaris')->with('success', 'Akun sekretaris berhasil dihapus!');
    }
}