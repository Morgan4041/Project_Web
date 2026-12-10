<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiGuru extends Model
{
    protected $table = 'presensi_guru';
    protected $primaryKey = 'id_presensi_guru';
    public $timestamps = false;
    protected $fillable = ['id_pertemuan', 'id_guru', 'id_user', 'tanggal', 'status', 'waktu_lapor', 'keterangan'];

    public function pertemuan() { return $this->belongsTo(Pertemuan::class, 'id_pertemuan', 'id_pertemuan'); }
    public function guru() { return $this->belongsTo(Guru::class, 'id_guru', 'id_guru'); }
    public function penginput() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
    public function sanggahan() { return $this->hasMany(Sanggahan::class, 'id_presensi_guru', 'id_presensi_guru'); }
    public function tindakLanjut() { return $this->hasMany(TindakLanjut::class, 'id_presensi_guru', 'id_presensi_guru'); }
}
