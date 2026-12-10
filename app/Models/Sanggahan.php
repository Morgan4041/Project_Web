<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CatatAktivitas;

class Sanggahan extends Model
{
    protected $table = 'sanggahan';
    protected $primaryKey = 'id_sanggahan';
    public $timestamps = false;
    protected $fillable = [
        'id_presensi_guru', 'id_user_guru', 'id_user_kepsek',
        'status_sebelumnya', 'status_diajukan', 'alasan', 'bukti_pendukung',
        'status', 'waktu_ajuan', 'waktu_validasi', 'catatan_validasi'
    ];

    public function presensiGuru() { return $this->belongsTo(PresensiGuru::class, 'id_presensi_guru', 'id_presensi_guru'); }
    public function guruPengaju() { return $this->belongsTo(User::class, 'id_user_guru', 'id_user'); }
    public function kepsekValidator() { return $this->belongsTo(User::class, 'id_user_kepsek', 'id_user'); }
}