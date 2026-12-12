<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $primaryKey = 'id_pengumuman';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'judul',
        'isi',
        'tanggal_mulai',
        'tanggal_selesai',
        'tanggal_dibuat',
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function scopeAktif($query)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        return $query->where(function ($q) use ($today) {
            $q->whereDate('tanggal_mulai', '<=', $today)
              ->orWhereNull('tanggal_mulai');
        })->where(function ($q) use ($today) {
            $q->whereDate('tanggal_selesai', '>=', $today)
              ->orWhereNull('tanggal_selesai');
        });
    }
}