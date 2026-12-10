<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CatatAktivitas;

class KunciPresensi extends Model
{
    protected $table = 'kunci_presensi';
    protected $primaryKey = 'id_kunci';
    public $timestamps = false;

    protected $fillable = [
        'id_pertemuan',
        'jenis_pengguna',
        'tanggal',
        'jam_mulai',
        'batas_waktu_input',
        'status_kunci',
        'keterangan',
    ];

    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class, 'id_pertemuan', 'id_pertemuan');
    }
}