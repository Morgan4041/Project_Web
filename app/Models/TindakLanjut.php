<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CatatAktivitas;

class TindakLanjut extends Model
{
    protected $table = 'tindak_lanjut';
    protected $primaryKey = 'id_tindak_lanjut';
    public $timestamps = false;
    protected $fillable = ['id_presensi_guru', 'id_user', 'id_guru', 'jenis_tindak_lanjut', 'status', 'catatan', 'tanggal'];

    public function presensiGuru() { return $this->belongsTo(PresensiGuru::class, 'id_presensi_guru', 'id_presensi_guru'); }
    public function petugasTu() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function guruPengganti() { return $this->belongsTo(Guru::class, 'id_guru', 'id_guru'); }
}