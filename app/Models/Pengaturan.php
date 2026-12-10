<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'id_pengaturan';
    public $timestamps = false;

    protected $guarded = [];

    /**
     * Deteksi otomatis nama kolom di tabel pengaturan
     */
    public static function kolom(): array
    {
        $cols = Schema::hasTable('pengaturan') ? Schema::getColumnListing('pengaturan') : [];

        // Cari kolom untuk Key
        $keyCol = collect(['nama_key', 'kunci', 'key_pengaturan', 'kode', 'nama_pengaturan', 'key'])
            ->first(fn($c) => in_array($c, $cols)) ?? ($cols[1] ?? 'id_pengaturan');

        // Cari kolom untuk Value
        $valCol = collect(['nilai', 'value', 'isi', 'nilai_pengaturan'])
            ->first(fn($c) => in_array($c, $cols)) ?? ($cols[2] ?? 'nilai');

        // Cari kolom untuk Keterangan
        $ketCol = collect(['keterangan', 'deskripsi', 'catatan'])
            ->first(fn($c) => in_array($c, $cols));

        // Cari Primary Key
        $pkCol = collect(['id_pengaturan', 'id'])
            ->first(fn($c) => in_array($c, $cols)) ?? ($cols[0] ?? 'id_pengaturan');

        return [
            'pk'  => $pkCol,
            'key' => $keyCol,
            'val' => $valCol,
            'ket' => $ketCol,
        ];
    }

    /**
     * Ambil nilai konfigurasi berdasarkan key dengan nilai default jika belum diatur
     */
    public static function ambil(string $key, $default = null)
    {
        try {
            if (!Schema::hasTable('pengaturan')) {
                return $default;
            }

            $k = static::kolom();
            $record = static::where($k['key'], $key)->first();

            return ($record && $record->{$k['val']} !== null && $record->{$k['val']} !== '')
                ? $record->{$k['val']}
                : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}