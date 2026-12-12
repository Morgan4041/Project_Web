<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengaturan;
use App\Models\AuditLog;

class PengaturanController extends Controller
{
    /**
     * Aturan validasi khusus berdasarkan nama key konfigurasi sistem
     */
    private function aturanValidasiNilai(string $keyName): array
    {
        return match ($keyName) {
            'batas_hari_sanggahan' => [
                'rules'    => 'required|integer|min:0|max:365',
                'messages' => [
                    'nilai.required' => 'Nilai batas hari sanggahan wajib diisi.',
                    'nilai.integer'  => 'Nilai batas hari sanggahan harus berupa bilangan bulat (angka).',
                    'nilai.min'      => 'Nilai batas hari sanggahan tidak boleh bernilai negatif (minimal 0 hari).',
                    'nilai.max'      => 'Nilai batas hari sanggahan maksimal 365 hari.',
                ],
            ],
            'jam_tutup_otomatis' => [
                'rules'    => 'required|date_format:H:i',
                'messages' => [
                    'nilai.required'    => 'Jam tutup otomatis wajib diisi.',
                    'nilai.date_format' => 'Format jam tutup otomatis harus HH:MM (contoh: 15:30).',
                ],
            ],
            'mode_maintenance' => [
                'rules'    => 'required|in:aktif,nonaktif',
                'messages' => [
                    'nilai.required' => 'Status mode maintenance wajib dipilih.',
                    'nilai.in'       => 'Nilai mode maintenance hanya boleh "aktif" atau "nonaktif".',
                ],
            ],
            default => [
                'rules'    => 'required|string|max:500',
                'messages' => [
                    'nilai.required' => 'Nilai konfigurasi wajib diisi.',
                    'nilai.max'      => 'Nilai konfigurasi maksimal 500 karakter.',
                ],
            ],
        };
    }

    /**
     * Normalisasi nilai sebelum disimpan ke database
     */
    private function normalisasiNilai(string $keyName, mixed $nilai): string
    {
        return match ($keyName) {
            'batas_hari_sanggahan' => (string) max(0, (int) $nilai),
            'mode_maintenance'     => strtolower(trim((string) $nilai)),
            default                => trim((string) $nilai),
        };
    }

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
                    'keterangan' => 'Maksimal selisih hari bagi guru untuk mengajukan sanggahan presensi (0 = tanpa batas).',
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

        $namaKey = strtolower(trim((string) $request->input('nama_key')));
        $aturanNilai = $this->aturanValidasiNilai($namaKey);

        $request->merge(['nama_key' => $namaKey]);

        $request->validate(
            array_merge([
                'nama_key'   => 'required|string|max:100|regex:/^[a-z0-9_]+$/',
                'nilai'      => $aturanNilai['rules'],
                'keterangan' => 'nullable|string|max:500',
            ]),
            array_merge([
                'nama_key.regex' => 'Kunci (Key) hanya boleh berisi huruf kecil, angka, dan garis bawah (_).',
            ], $aturanNilai['messages'])
        );

        $nilaiBersih = $this->normalisasiNilai($namaKey, $request->nilai);
        $existing = Pengaturan::where($kolom['key'], $namaKey)->first();

        $payload = [
            $kolom['key'] => $namaKey,
            $kolom['val'] => $nilaiBersih,
        ];

        if ($kolom['ket']) {
            $payload[$kolom['ket']] = $request->keterangan;
        }

        if ($existing) {
            $nilaiLama = $existing->{$kolom['val']};
            $existing->update($payload);

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Memperbarui Konfigurasi Sistem: ' . $namaKey,
                'nama_tabel' => 'pengaturan',
                'id_record'  => $existing->{$kolom['pk']} ?? 0,
                'nilai_lama' => $nilaiLama,
                'nilai_baru' => $nilaiBersih,
                'ip_address' => $request->ip(),
                'waktu'      => now(),
            ]);

            return redirect('/tu/pengaturan')->with('success', 'Nilai konfigurasi "' . $namaKey . '" berhasil diperbarui!');
        }

        $baru = Pengaturan::create($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Menambahkan Konfigurasi Sistem: ' . $namaKey,
            'nama_tabel' => 'pengaturan',
            'id_record'  => $baru->{$kolom['pk']} ?? 0,
            'nilai_baru' => $nilaiBersih,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengaturan')->with('success', 'Konfigurasi sistem berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $kolom = Pengaturan::kolom();
        $pengaturan = Pengaturan::where($kolom['pk'], $id)->firstOrFail();
        $namaKey = (string) $pengaturan->{$kolom['key']};

        $aturanNilai = $this->aturanValidasiNilai($namaKey);

        $request->validate(
            [
                'nilai'      => $aturanNilai['rules'],
                'keterangan' => 'nullable|string|max:500',
            ],
            $aturanNilai['messages']
        );

        $nilaiLama = $pengaturan->{$kolom['val']};
        $nilaiBersih = $this->normalisasiNilai($namaKey, $request->nilai);
        $payload = [$kolom['val'] => $nilaiBersih];

        if ($kolom['ket']) {
            $payload[$kolom['ket']] = $request->keterangan;
        }

        $pengaturan->update($payload);

        AuditLog::create([
            'id_user'    => Auth::id(),
            'aksi'       => 'Mengubah Konfigurasi: ' . $namaKey,
            'nama_tabel' => 'pengaturan',
            'id_record'  => $id,
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => $nilaiBersih,
            'ip_address' => $request->ip(),
            'waktu'      => now(),
        ]);

        return redirect('/tu/pengaturan')->with('success', 'Variabel "' . $namaKey . '" berhasil diperbarui!');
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