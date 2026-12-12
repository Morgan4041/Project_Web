<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Pengaturan;
use Carbon\Carbon;

class RekapBulananController extends Controller
{
    /**
     * Mengelompokkan label status presensi tidak hadir ke kategori ringkas
     */
    private function kategoriStatusTidakHadir(string $status): string
    {
        $normalized = trim($status);

        return match ($normalized) {
            'Sakit'                                      => 'Sakit',
            'Izin'                                       => 'Izin',
            'Dinas Luar', 'Izin/Sakit/Dinas'             => 'Dinas Luar',
            'Memberi Tugas'                              => 'Memberi Tugas',
            'Meninggalkan Kelas'                         => 'Meninggalkan Kelas',
            'Diganti Guru Lain'                          => 'Diganti Guru Lain',
            'Tanpa Keterangan', 'Tidak Masuk', 'Alpa', 'Alpha' => 'Tanpa Keterangan',
            default                                      => $normalized !== '' ? $normalized : 'Tanpa Keterangan',
        };
    }

    /**
     * Format array rincian ketidakhadiran menjadi teks ringkas (misal: "Sakit: 1, Izin: 2")
     */
    private function formatRincianTeks(array $rincian): string
    {
        $urutan = [
            'Sakit',
            'Izin',
            'Dinas Luar',
            'Memberi Tugas',
            'Meninggalkan Kelas',
            'Diganti Guru Lain',
            'Tanpa Keterangan',
        ];

        $bagian = [];
        foreach ($urutan as $kategori) {
            if (!empty($rincian[$kategori])) {
                $bagian[] = $kategori . ': ' . $rincian[$kategori];
            }
        }

        foreach ($rincian as $kategori => $jumlah) {
            if (!in_array($kategori, $urutan, true) && $jumlah > 0) {
                $bagian[] = $kategori . ': ' . $jumlah;
            }
        }

        return implode(', ', $bagian);
    }

    /**
     * Mengambil identitas sekolah & kepala sekolah dari tabel pengaturan (dengan fallback aman)
     */
    private function ambilInfoKopSurat(): array
    {
        $ambilPertama = function (array $keys, string $default = '') {
            foreach ($keys as $key) {
                $val = Pengaturan::ambil($key);
                if (!is_null($val) && trim((string) $val) !== '') {
                    return trim((string) $val);
                }
            }
            return $default;
        };

        $namaInstansi = $ambilPertama(['nama_instansi', 'instansi_induk'], 'PEMERINTAH DAERAH PROVINSI JAWA BARAT - DINAS PENDIDIKAN');
        $namaSekolah  = $ambilPertama(['nama_sekolah', 'sekolah'], 'SMAN 1 RAWAMERTA');
        $alamat       = $ambilPertama(['alamat_sekolah', 'alamat'], 'Jl. Raya Rawamerta, Kec. Rawamerta, Kab. Karawang');
        $kontak       = $ambilPertama(['kontak_sekolah', 'telepon_sekolah', 'telepon', 'email_sekolah'], '');
        $kotaTanggal  = $ambilPertama(['kota_surat', 'kabupaten_kota', 'kota'], 'Karawang');

        // Ambil nama & NIP Kepala Sekolah dari pengaturan, atau fallback ke akun role Kepala Sekolah
        $namaKepsek = $ambilPertama(['nama_kepala_sekolah', 'kepala_sekolah', 'nama_kepsek'], '');
        $nipKepsek  = $ambilPertama(['nip_kepala_sekolah', 'nip_kepsek'], '');

        if ($namaKepsek === '' && Schema::hasTable('users')) {
            $userKepsek = DB::table('users')->where('role', 'Kepala Sekolah')->first();
            if ($userKepsek) {
                $namaKepsek = $userKepsek->nama ?? '';
                if ($nipKepsek === '' && Schema::hasTable('guru')) {
                    $userPk = Schema::hasColumn('users', 'id_user') ? 'id_user' : 'id';
                    $nipKepsek = (string) (DB::table('guru')->where('id_user', $userKepsek->{$userPk})->value('nip') ?? '');
                }
            }
        }

        return [
            'nama_instansi' => $namaInstansi,
            'nama_sekolah'  => $namaSekolah,
            'alamat'        => $alamat,
            'kontak'        => $kontak,
            'kota_surat'    => $kotaTanggal,
            'nama_kepsek'   => $namaKepsek !== '' ? $namaKepsek : '........................................',
            'nip_kepsek'    => $nipKepsek !== '' ? $nipKepsek : '-',
        ];
    }

    private function buildRekapData(Request $request): array
    {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));

        // Deteksi kolom tingkat pada tabel kelas
        $hasTingkat = Schema::hasColumn('kelas', 'tingkat');

        if ($hasTingkat) {
            $daftarTingkat = DB::table('kelas')
                ->select('tingkat')
                ->whereNotNull('tingkat')
                ->distinct()
                ->pluck('tingkat')
                ->sort(SORT_NATURAL)
                ->values();
        } else {
            $daftarTingkat = DB::table('kelas')
                ->pluck('nama_kelas')
                ->map(function ($nama) {
                    if (preg_match('/^(XII|XI|X|12|11|10)\b/i', trim($nama), $m)) {
                        return strtoupper($m[1]);
                    }
                    return 'SEMUA';
                })
                ->unique()
                ->sort(SORT_NATURAL)
                ->values();
        }

        $tingkatDipilih = $request->input('tingkat', $daftarTingkat->first() ?? '10');

        // Ambil daftar kelas sesuai tingkat terpilih (urut natural: X-1, X-2, ..., X-10)
        $queryKelas = DB::table('kelas');
        if ($hasTingkat) {
            $queryKelas->where('tingkat', $tingkatDipilih);
        } elseif ($tingkatDipilih !== 'SEMUA') {
            $queryKelas->where('nama_kelas', 'like', $tingkatDipilih . '%');
        }

        $daftarKelas = $queryKelas->get()
            ->sortBy('nama_kelas', SORT_NATURAL)
            ->values();

        $kelasIds = $daftarKelas->pluck('id_kelas')->toArray();

        // Deteksi nama tabel jadwal ('jadwal_mengajar' atau 'jadwal') dan primary key users
        $tabelJadwal = Schema::hasTable('jadwal_mengajar') ? 'jadwal_mengajar' : 'jadwal';
        $userPk = Schema::hasColumn('users', 'id_user') ? 'id_user' : 'id';
        $guruUserFk = Schema::hasColumn('guru', 'id_user') ? 'id_user' : 'user_id';

        // Ambil seluruh guru beserta nama dari tabel users
        $daftarGuru = DB::table('guru')
            ->join('users', "guru.{$guruUserFk}", '=', "users.{$userPk}")
            ->select('guru.id_guru', 'guru.nip', 'users.nama')
            ->orderBy('users.nama', 'asc')
            ->get();

        // Ambil rekaman presensi guru pada bulan, tahun, dan tingkat kelas terpilih
        $rekamanPresensi = collect();
        if (!empty($kelasIds)) {
            $rekamanPresensi = DB::table('presensi_guru as pg')
                ->join('pertemuan as p', 'pg.id_pertemuan', '=', 'p.id_pertemuan')
                ->join("{$tabelJadwal} as j", 'p.id_jadwal', '=', 'j.id_jadwal')
                ->whereIn('j.id_kelas', $kelasIds)
                ->whereMonth('pg.tanggal', $bulan)
                ->whereYear('pg.tanggal', $tahun)
                ->select('pg.id_guru', 'j.id_kelas', 'pg.status')
                ->get();
        }

        // Status yang dihitung ke baris HADIR (sisanya masuk baris TIDAK HADIR beserta rincian alasannya)
        $statusHadirList = ['Hadir', 'Mengajar'];

        $tally = [];
        foreach ($rekamanPresensi as $row) {
            $gId = $row->id_guru;
            $kId = $row->id_kelas;

            if (!isset($tally[$gId][$kId])) {
                $tally[$gId][$kId] = [
                    'hadir'       => 0,
                    'tidak_hadir' => 0,
                    'rincian'     => [],
                ];
            }

            if (in_array($row->status, $statusHadirList, true)) {
                $tally[$gId][$kId]['hadir']++;
            } else {
                $tally[$gId][$kId]['tidak_hadir']++;
                $kategori = $this->kategoriStatusTidakHadir((string) $row->status);
                $tally[$gId][$kId]['rincian'][$kategori] = ($tally[$gId][$kId]['rincian'][$kategori] ?? 0) + 1;
            }
        }

        $matriksGuru = [];
        $grandTotalHadir = 0;
        $grandTotalTidakHadir = 0;

        foreach ($daftarGuru as $guru) {
            $perKelas = [];
            $sumHadir = 0;
            $sumTidakHadir = 0;
            $rincianTotalGuru = [];

            foreach ($daftarKelas as $kls) {
                $h = $tally[$guru->id_guru][$kls->id_kelas]['hadir'] ?? 0;
                $th = $tally[$guru->id_guru][$kls->id_kelas]['tidak_hadir'] ?? 0;
                $rincianKelas = $tally[$guru->id_guru][$kls->id_kelas]['rincian'] ?? [];

                foreach ($rincianKelas as $kat => $jml) {
                    $rincianTotalGuru[$kat] = ($rincianTotalGuru[$kat] ?? 0) + $jml;
                }

                $perKelas[$kls->id_kelas] = [
                    'hadir'        => $h,
                    'tidak_hadir'  => $th,
                    'rincian'      => $rincianKelas,
                    'rincian_teks' => $this->formatRincianTeks($rincianKelas),
                ];

                $sumHadir += $h;
                $sumTidakHadir += $th;
            }

            $totalSesi = $sumHadir + $sumTidakHadir;
            $persentase = $totalSesi > 0 ? round(($sumHadir / $totalSesi) * 100, 1) : null;

            $matriksGuru[] = [
                'id_guru'              => $guru->id_guru,
                'nama'                 => $guru->nama,
                'nip'                  => $guru->nip,
                'per_kelas'            => $perKelas,
                'total_hadir'          => $sumHadir,
                'total_tidak_hadir'    => $sumTidakHadir,
                'rincian_tidak_hadir'  => $rincianTotalGuru,
                'rincian_teks'         => $this->formatRincianTeks($rincianTotalGuru),
                'persentase'           => $persentase,
            ];

            $grandTotalHadir += $sumHadir;
            $grandTotalTidakHadir += $sumTidakHadir;
        }

        $namaBulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $romawiMap = ['10' => 'X', '11' => 'XI', '12' => 'XII'];
        $labelTingkat = $romawiMap[(string) $tingkatDipilih] ?? strtoupper((string) $tingkatDipilih);
        $prefixRoute = $request->is('kepsek*') ? 'kepsek' : 'tu';
        $kopSurat = $this->ambilInfoKopSurat();

        return [
            'bulan'                => $bulan,
            'tahun'                => $tahun,
            'namaBulan'            => $namaBulanList[$bulan] ?? Carbon::create()->month($bulan)->translatedFormat('F'),
            'namaBulanList'        => $namaBulanList,
            'daftarTingkat'        => $daftarTingkat,
            'tingkatDipilih'       => $tingkatDipilih,
            'labelTingkat'         => $labelTingkat,
            'daftarKelas'          => $daftarKelas,
            'matriksGuru'          => $matriksGuru,
            'grandTotalHadir'      => $grandTotalHadir,
            'grandTotalTidakHadir' => $grandTotalTidakHadir,
            'prefixRoute'          => $prefixRoute,
            'kopSurat'             => $kopSurat,
        ];
    }

    public function index(Request $request)
    {
        return view('rekap.bulanan', $this->buildRekapData($request));
    }

    public function exportExcel(Request $request)
    {
        $data = $this->buildRekapData($request);

        $namaFile = sprintf(
            '%d. %s %d - KELAS %s - REKAP DAFTAR HADIR GURU DI KELAS.xls',
            $data['bulan'],
            strtoupper($data['namaBulan']),
            $data['tahun'],
            $data['labelTingkat']
        );

        return response()->streamDownload(function () use ($data) {
            $jumlahKelas = max(1, $data['daftarKelas']->count());
            // Kolom: NO, NAMA GURU, KETERANGAN, [KELAS...], JUMLAH, RINCIAN ALASAN
            $totalKolom = 5 + $jumlahKelas;
            $kop = $data['kopSurat'];
            $tanggalCetak = Carbon::now('Asia/Jakarta')->translatedFormat('d F Y');

            echo '<html><head><meta charset="UTF-8"><style>
                table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 10.5pt; }
                th, td { border: 1px solid #000000; padding: 5px 7px; vertical-align: middle; }
                .kop-instansi { font-size: 11pt; font-weight: bold; text-align: center; border: none; }
                .kop-sekolah { font-size: 14pt; font-weight: bold; text-align: center; border: none; }
                .kop-alamat { font-size: 9.5pt; text-align: center; border: none; border-bottom: 2px solid #000000; padding-bottom: 6px; }
                .title { font-size: 12pt; font-weight: bold; text-align: center; border: none; padding-top: 8px; }
                .subtitle { font-size: 10.5pt; font-weight: bold; text-align: center; border: none; }
                .thead { background-color: #D9E1F2; font-weight: bold; text-align: center; }
                .hadir-label { background-color: #E2EFDA; font-weight: bold; text-align: center; }
                .tidakhadir-label { background-color: #FCE4D6; font-weight: bold; text-align: center; }
                .num { text-align: center; }
                .total-col { background-color: #FFF2CC; font-weight: bold; text-align: center; }
                .rincian-col { font-size: 9.5pt; text-align: left; }
                .ttd-cell { border: none; text-align: center; font-size: 10.5pt; }
            </style></head><body>';

            echo '<table>';

            // ==================== KOP SURAT OTOMATIS DARI PENGATURAN ====================
            echo '<tr><td colspan="' . $totalKolom . '" class="kop-instansi">' . htmlspecialchars(strtoupper($kop['nama_instansi'])) . '</td></tr>';
            echo '<tr><td colspan="' . $totalKolom . '" class="kop-sekolah">' . htmlspecialchars(strtoupper($kop['nama_sekolah'])) . '</td></tr>';
            $barisAlamat = $kop['alamat'] . ($kop['kontak'] !== '' ? ' | ' . $kop['kontak'] : '');
            echo '<tr><td colspan="' . $totalKolom . '" class="kop-alamat">' . htmlspecialchars($barisAlamat) . '</td></tr>';

            // Judul Laporan
            echo '<tr><td colspan="' . $totalKolom . '" class="title">REKAP DAFTAR HADIR GURU DI KELAS</td></tr>';
            echo '<tr><td colspan="' . $totalKolom . '" class="subtitle">BULAN ' . strtoupper($data['namaBulan']) . ' ' . $data['tahun'] . ' &mdash; KELAS ' . htmlspecialchars($data['labelTingkat']) . '</td></tr>';
            echo '<tr><td colspan="' . $totalKolom . '" style="border:none;">&nbsp;</td></tr>';

            // Header Tabel
            echo '<tr>';
            echo '<th rowspan="2" class="thead" style="width:40px;">NO</th>';
            echo '<th rowspan="2" class="thead" style="width:240px;">NAMA GURU</th>';
            echo '<th rowspan="2" class="thead" style="width:115px;">KETERANGAN</th>';
            echo '<th colspan="' . $jumlahKelas . '" class="thead">KELAS</th>';
            echo '<th rowspan="2" class="thead" style="width:75px;">JUMLAH</th>';
            echo '<th rowspan="2" class="thead" style="width:210px;">RINCIAN KETIDAKHADIRAN</th>';
            echo '</tr>';

            echo '<tr>';
            if ($data['daftarKelas']->isEmpty()) {
                echo '<th class="thead">-</th>';
            } else {
                foreach ($data['daftarKelas'] as $kls) {
                    echo '<th class="thead" style="width:60px;">' . htmlspecialchars($kls->nama_kelas) . '</th>';
                }
            }
            echo '</tr>';

            // Isi Matriks (2 baris per guru: HADIR & TIDAK HADIR)
            foreach ($data['matriksGuru'] as $idx => $row) {
                echo '<tr>';
                echo '<td rowspan="2" class="num">' . ($idx + 1) . '</td>';
                echo '<td rowspan="2" style="font-weight:bold;">' . htmlspecialchars($row['nama']) . ($row['nip'] ? '<br><span style="font-weight:normal;font-size:9pt;">NIP. ' . htmlspecialchars($row['nip']) . '</span>' : '') . '</td>';
                echo '<td class="hadir-label">HADIR</td>';

                if ($data['daftarKelas']->isEmpty()) {
                    echo '<td class="num">0</td>';
                } else {
                    foreach ($data['daftarKelas'] as $kls) {
                        $val = $row['per_kelas'][$kls->id_kelas]['hadir'] ?? 0;
                        echo '<td class="num">' . $val . '</td>';
                    }
                }
                echo '<td class="total-col">' . $row['total_hadir'] . '</td>';
                echo '<td rowspan="2" class="rincian-col">' . ($row['rincian_teks'] !== '' ? htmlspecialchars($row['rincian_teks']) : '-') . '</td>';
                echo '</tr>';

                echo '<tr>';
                echo '<td class="tidakhadir-label">TIDAK HADIR</td>';

                if ($data['daftarKelas']->isEmpty()) {
                    echo '<td class="num">0</td>';
                } else {
                    foreach ($data['daftarKelas'] as $kls) {
                        $val = $row['per_kelas'][$kls->id_kelas]['tidak_hadir'] ?? 0;
                        echo '<td class="num">' . $val . '</td>';
                    }
                }
                echo '<td class="total-col">' . $row['total_tidak_hadir'] . '</td>';
                echo '</tr>';
            }

            // ==================== BLOK TANDA TANGAN KEPALA SEKOLAH ====================
            $colKiri = max(2, (int) floor($totalKolom / 2));
            $colKanan = $totalKolom - $colKiri;

            echo '<tr><td colspan="' . $totalKolom . '" style="border:none;">&nbsp;</td></tr>';
            echo '<tr>';
            echo '<td colspan="' . $colKiri . '" class="ttd-cell">Mengetahui,<br>Kepala ' . htmlspecialchars($kop['nama_sekolah']) . '</td>';
            echo '<td colspan="' . $colKanan . '" class="ttd-cell">' . htmlspecialchars($kop['kota_surat']) . ', ' . htmlspecialchars($tanggalCetak) . '<br>Petugas Tata Usaha / Rekapitulasi</td>';
            echo '</tr>';
            echo '<tr><td colspan="' . $totalKolom . '" style="border:none;height:48px;">&nbsp;</td></tr>';
            echo '<tr>';
            echo '<td colspan="' . $colKiri . '" class="ttd-cell"><strong><u>' . htmlspecialchars($kop['nama_kepsek']) . '</u></strong><br>NIP. ' . htmlspecialchars($kop['nip_kepsek']) . '</td>';
            echo '<td colspan="' . $colKanan . '" class="ttd-cell"><strong><u>' . htmlspecialchars(auth()->user()->nama ?? 'Petugas Tata Usaha') . '</u></strong><br>&nbsp;</td>';
            echo '</tr>';

            echo '</table></body></html>';
        }, $namaFile, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}