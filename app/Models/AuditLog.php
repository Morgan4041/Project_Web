<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_log';
    protected $primaryKey = 'id_log';
    public $timestamps = false;
    protected $fillable = ['id_user', 'aksi', 'nama_tabel', 'id_record', 'nilai_lama', 'nilai_baru', 'keterangan', 'ip_address', 'waktu'];

    public function user() { return $this->belongsTo(User::class, 'id_user', 'id_user'); }
}