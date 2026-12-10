<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama'     => 'Admin Tata Usaha',
                'username' => 'admin_tu',
                'email'    => 'tu@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role'     => 'TU',
                'status'   => 'Aktif',
            ],
            [
                'nama'     => 'Kepala Sekolah',
                'username' => 'kepsek',
                'email'    => 'kepsek@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role'     => 'Kepala Sekolah',
                'status'   => 'Aktif',
            ],
            [
                'nama'     => 'Sekretaris XII IPA 1',
                'username' => 'sekretaris1',
                'email'    => 'sekretaris1@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role'     => 'Sekretaris',
                'status'   => 'Aktif',
            ],
            [
                'nama'     => 'Budi Santoso, S.Pd',
                'username' => 'guru_budi',
                'email'    => 'budi@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role'     => 'Guru',
                'status'   => 'Aktif',
            ],
        ];

        foreach ($users as $user) {
            $exists = DB::table('users')->where('username', $user['username'])->exists();

            if (!$exists) {
                DB::table('users')->insert(array_merge($user, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }
}