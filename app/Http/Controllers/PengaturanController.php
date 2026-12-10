<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaturan;
use App\Models\AuditLog;

class PengaturanController extends Controller
{
    public function index()
    {
        $kolom = Pengaturan::kolom();
        $data_pengaturan = Pengaturan::orderBy($kolom['key'])->get();

        return view('tu.pengaturan', compact('data_pengaturan', 'kolom'));
    }

    public function store(Request $request)
    {
        $kolom = Pengaturan::kolom();

        // Fitur cepat: Generate 5 variabel inti sistem sekaligus
        if ($request->input('aksi_cepat') === 'seed_default') {
            $defaults = [
                [
                    'key'        => 'nama_sekolah',
                    'nilai'      => 'Monitera',
                    'keterangan' => 'Nama aplikasi/instansi yang tampil di header, laporan, dan footer sistem.',
                ],
                [
                    'key'        => 'tahun_ajaran_aktif',
                    'nilai'      => '2026/2027',
                    'keterangan' => 'Tahun ajaran aktif default saat menambah data kelas baru.',
                ],
                [
                    'key'        => 'jam_tutup_otomatis',
                    'nilai'      => '15:30',
                    'keterangan' => 'Batas jam tutup absen harian otomatis untuk Sekretaris jika tidak ada kunci manual.',
                ],
                [
                    'key'        => 'batas_hari_sanggahan',
                    'nilai'      => '7',
                    'keterangan' => 'Maksimal selisih hari bagi guru untuk mengajukan sanggahan presensi.',
                ],
                [
                    'key'        => 'mode_maintenance',
                    'nilai'      => 'nonaktif',
                    'keterangan' => 'Isi "aktif" untuk mengunci sementara akses Guru, Sekretaris, dan Kepsek saat perawatan sistem.',
                ],
            ];

            foreach ($defaults as $item) {
                $payload = [
                    $kolom['key'] => $item['key'],
                    $kolom['val'] => $item['nilai'],
                ];
                if ($kolom['ket']) {
                    $payload[$kolom['ket']] = $item['keterangan'];
                }

                Pengaturan::firstOrCreate([$kolom['key'] => $item['key']], $payload);
            }

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Inisialisasi Konfigurasi Bawaan Sistem',
                'nama_tabel' => 'pengaturan',
                'id_record'  => 0,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);

            return redirect('/tu/pengaturan')->with('success', '5 variabel konfigurasi inti sistem berhasil ditambahkan!');
        }

        $request->validate([
            'nama_key'   => 'required|string|max:100|regex:/^[a-z0-9_]+$/',
            'nilai'      => 'required|string|max:500',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'nama_key.regex' => 'Kunci (Key) hanya boleh berisi huruf kecil, angka, dan garis bawah (_).',
        ]);

        $existing = Pengaturan::where($kolom['key'], $request->nama_key)->first();

        $payload = [
            $kolom['key'] => $request->nama_key,
            $kolom['val'] => $request->nilai,
        ];

        if ($kolom['ket']) {
            $payload[$kolom['ket']] = $request->keterangan;
        }

        if ($existing) {
            $nilaiLama = $existing->{$kolom['val']};
            $existing->update($payload);

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Memperbarui Konfigurasi Sistem: ' . $request->nama_key,
                'nama_tabel' => 'pengaturan',
                'id_record'  => $existing->{$kolom['pk']} ?? 0,
                'nilai_lama' => $nilaiLama,
                'nilai_baru' => $request->nilai,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);

            return redirect('/tu/pengaturan')->with('success', 'Nilai konfigurasi "' . $request->nama_key . '" berhasil diperbarui!');
        }

        $baru = Pengaturan::create($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menambahkan Konfigurasi Sistem: ' . $request->nama_key,
            'nama_tabel' => 'pengaturan',
            'id_record'  => $baru->{$kolom['pk']} ?? 0,
            'nilai_baru' => $request->nilai,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengaturan')->with('success', 'Konfigurasi sistem berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $kolom = Pengaturan::kolom();
        $pengaturan = Pengaturan::where($kolom['pk'], $id)->firstOrFail();

        $request->validate([
            'nilai'      => 'required|string|max:500',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $nilaiLama = $pengaturan->{$kolom['val']};
        $payload = [$kolom['val'] => $request->nilai];

        if ($kolom['ket']) {
            $payload[$kolom['ket']] = $request->keterangan;
        }

        $pengaturan->update($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Mengubah Konfigurasi: ' . $pengaturan->{$kolom['key']},
            'nama_tabel' => 'pengaturan',
            'id_record'  => $id,
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => $request->nilai,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengaturan')->with('success', 'Variabel "' . $pengaturan->{$kolom['key']} . '" berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $kolom = Pengaturan::kolom();
        $pengaturan = Pengaturan::where($kolom['pk'], $id)->firstOrFail();
        $namaKey = $pengaturan->{$kolom['key']};

        $pengaturan->delete();

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menghapus Konfigurasi: ' . $namaKey,
            'nama_tabel' => 'pengaturan',
            'id_record'  => $id,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengaturan')->with('success', 'Variabel konfigurasi dihapus!');
    }
}