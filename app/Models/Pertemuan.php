<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertemuan extends Model
{
    protected $table = 'pertemuan';
    protected $primaryKey = 'id_pertemuan';
    public $timestamps = false;
    protected $fillable = ['id_jadwal', 'id_guru', 'tanggal', 'jenis', 'status', 'dibuat_pada'];

    public function jadwal() { return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal'); }
    public function guru() { return $this->belongsTo(Guru::class, 'id_guru', 'id_guru'); }
    public function presensiGuru() { return $this->hasOne(PresensiGuru::class, 'id_pertemuan', 'id_pertemuan'); }
}