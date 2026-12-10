<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CatatAktivitas;

class Jadwal extends Model
{
    protected $table = 'jadwal';
    protected $primaryKey = 'id_jadwal';
    public $timestamps = false;
    protected $fillable = ['id_guru', 'id_kelas', 'mata_pelajaran', 'hari', 'jam_mulai', 'jam_selesai', 'ruang', 'status_jadwal'];

    public function guru() { return $this->belongsTo(Guru::class, 'id_guru', 'id_guru'); }
    public function kelas() { return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas'); }
    public function pertemuan() { return $this->hasMany(Pertemuan::class, 'id_jadwal', 'id_jadwal'); }
}