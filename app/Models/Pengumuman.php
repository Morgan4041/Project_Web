<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CatatAktivitas;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $primaryKey = 'id_pengumuman';
    public $timestamps = false;
    protected $fillable = ['id_user', 'judul', 'isi', 'tanggal_mulai', 'tanggal_selesai', 'tanggal_dibuat'];

    public function pembuat() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }

    public function scopeAktif($query)
    {
        $today = now()->toDateString();
        return $query->whereDate('tanggal_mulai', '<=', $today)
                     ->whereDate('tanggal_selesai', '>=', $today);
    }
}