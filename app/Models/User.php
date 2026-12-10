<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama', 'username', 'email', 'password', 'role', 'status', 'foto'
    ];

    protected $hidden = ['password'];

    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_user', 'id_user');
    }

    public function kelasSekretaris()
    {
        return $this->hasOne(Kelas::class, 'id_sekretaris', 'id_user');
    }
}