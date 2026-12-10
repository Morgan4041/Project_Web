<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CatatAktivitas;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $timestamps = false;
    protected $fillable = ['nama_kelas', 'tingkat', 'tahun_ajaran', 'id_wali_kelas', 'id_sekretaris'];

    public function waliKelas() { return $this->belongsTo(Guru::class, 'id_wali_kelas', 'id_guru'); }
    public function sekretaris() { return $this->belongsTo(User::class, 'id_sekretaris', 'id_user'); }
    public function jadwal() { return $this->hasMany(Jadwal::class, 'id_kelas', 'id_kelas'); }
}