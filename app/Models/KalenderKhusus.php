<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CatatAktivitas;

class KalenderKhusus extends Model
{
    protected $table = 'kalender_khusus';
    protected $primaryKey = 'id_kalender';
    public $timestamps = false;
    protected $fillable = ['nama_kegiatan', 'tanggal_mulai', 'tanggal_selesai', 'jenis', 'keterangan'];
}