<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\TindakLanjut;
use App\Models\PresensiGuru;
use App\Models\Sanggahan;
use App\Models\Guru;
use App\Models\AuditLog;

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
            ->orderByDesc('id_tindak_lanjut')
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
                'Alpha',
                'Memberi Tugas',
                'Meninggalkan Kelas',
                'Diganti Guru Lain',
            ])
            ->orderByDesc('tanggal')
            ->get();

        // Ambil sanggahan yang masih berstatus 'Diajukan' untuk presensi terkait
        $semuaIdPresensi =$presensi_perlu_tindakan->pluck('id_presensi_guru')
            ->merge($daftar_tindak_lanjut->pluck('id_presensi_guru'))
            ->filter()
            ->unique()
            ->values();

        $sanggahan_diajukan_map =$semuaIdPresensi->isNotEmpty()
            ? Sanggahan::whereIn('id_presensi_guru', $semuaIdPresensi)
                ->where('status', 'Diajukan')
                ->orderByDesc('waktu_ajuan')
                ->get()
                ->keyBy('id_presensi_guru')
            : collect();

        $daftar_guru = Guru::with('user')
            ->get()
            ->sortBy(fn ($g) => mb_strtolower($g->user->nama ?? ''), SORT_NATURAL)
            ->values();

        return view('tu.tindak-lanjut', compact(
            'daftar_tindak_lanjut',
            'presensi_perlu_tindakan',
            'sanggahan_diajukan_map',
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

        $presensi = PresensiGuru::with(['guru.user', 'pertemuan.jadwal.kelas'])->findOrFail($request->id_presensi_guru);

        // Cegah guru yang berhalangan ditunjuk sebagai pengganti dirinya sendiri
        if ($request->filled('id_guru') && (int) $request->id_guru === (int)$presensi->id_guru) {
            return redirect('/tu/tindak-lanjut')
                ->with('error', 'Guru pengganti (inval) tidak boleh sama dengan guru yang berhalangan hadir.');
        }

        $guruPengganti = null;
        if ($request->filled('id_guru')) {
            $guruPengganti = Guru::with('user')->findOrFail($request->id_guru);
            if (($guruPengganti->user->status ?? 'Aktif') !== 'Aktif') {
                return redirect('/tu/tindak-lanjut')
                    ->with('error', 'Guru pengganti (inval) yang dipilih berstatus Nonaktif. Pilih guru yang masih Aktif.');
            }
        }

        DB::transaction(function () use ($request,$presensi, $guruPengganti) {$tindakLanjut = TindakLanjut::create([
                'id_presensi_guru'    => $request->id_presensi_guru,
                'id_user'             => Auth::id(),
                'id_guru'             => $request->id_guru,
                'jenis_tindak_lanjut' => $request->jenis_tindak_lanjut,
                'status'              => $request->status,
                'catatan'             => $request->catatan,
                'tanggal'             => $request->tanggal,
            ]);

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Catat Tindak Lanjut (' . $request->jenis_tindak_lanjut . ')',
                'nama_tabel' => 'tindak_lanjut',
                'id_record'  => $tindakLanjut->id_tindak_lanjut,
                'nilai_baru' => json_encode([
                    'guru_berhalangan' => $presensi->guru->user->nama ?? '-',
                    'kelas'            => $presensi->pertemuan->jadwal->kelas->nama_kelas ?? '-',
                    'guru_pengganti'   => $guruPengganti?->user?->nama ?? 'Tidak ada / Tugas Mandiri',
                    'status'           => $request->status,
                ]),
                'keterangan' => $request->catatan,
                'ip_address' => $request->ip(),
                'waktu'      => Carbon::now('Asia/Jakarta'),
            ]);
        });

        $pesan =$guruPengganti
            ? 'Tindak lanjut berhasil dicatat dan penugasan guru pengganti (' . ($guruPengganti->user->nama ?? '-') . ') telah diteruskan ke kelas!'
            : 'Tindak lanjut berhasil dicatat!';

        return redirect('/tu/tindak-lanjut')->with('success', $pesan);
    }

    public function update(Request $request,$id)
    {
        $tindakLanjut = TindakLanjut::with(['presensiGuru.guru.user', 'guruPengganti.user'])->findOrFail($id);

        $request->validate([
            'status'  => 'required|string|max:50',
            'id_guru' => 'nullable|exists:guru,id_guru',
            'catatan' => 'nullable|string|max:500',
        ]);

        if ($request->filled('id_guru') && (int) $request->id_guru === (int)$tindakLanjut->presensiGuru?->id_guru) {
            return redirect('/tu/tindak-lanjut')
                ->with('error', 'Guru pengganti (inval) tidak boleh sama dengan guru yang berhalangan hadir.');
        }

        $guruPenggantiBaru = null;
        if ($request->filled('id_guru')) {
            $guruPenggantiBaru = Guru::with('user')->findOrFail($request->id_guru);
            if ((int) $request->id_guru !== (int) $tindakLanjut->id_guru && ($guruPenggantiBaru->user->status ?? 'Aktif') !== 'Aktif') {
                return redirect('/tu/tindak-lanjut')
                    ->with('error', 'Guru pengganti (inval) yang dipilih berstatus Nonaktif. Pilih guru yang masih Aktif.');
            }
        }

        DB::transaction(function () use ($request,$tindakLanjut, $guruPenggantiBaru) {$dataLama = [
                'status'         => $tindakLanjut->status,
                'guru_pengganti' => $tindakLanjut->guruPengganti?->user?->nama ?? '-',
                'catatan'        => $tindakLanjut->catatan,
            ];

            $tindakLanjut->update([
                'status'  => $request->status,
                'id_guru' => $request->id_guru,
                'catatan' => $request->catatan,
            ]);

            AuditLog::create([
                'id_user'    => Auth::id(),
                'aksi'       => 'Perbarui Tindak Lanjut',
                'nama_tabel' => 'tindak_lanjut',
                'id_record'  => $tindakLanjut->id_tindak_lanjut,
                'nilai_lama' => json_encode($dataLama),
                'nilai_baru' => json_encode([
                    'status'         => $request->status,
                    'guru_pengganti' => $guruPenggantiBaru?->user?->nama ?? '-',
                    'catatan'        => $request->catatan,
                ]),
                'keterangan' => $request->catatan,
                'ip_address' => $request->ip(),
                'waktu'      => Carbon::now('Asia/Jakarta'),
            ]);
        });

        return redirect('/tu/tindak-lanjut')->with('success', 'Status tindak lanjut berhasil diperbarui!');
    }
}