<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            [
                'name' => 'Superadmin Rona Busana',
                'email' => 'superadmin@ronabusana.com',
                'role' => 'Superadmin',
            ],
            [
                'name' => 'Vendor Rona Busana',
                'email' => 'vendor@ronabusana.com',
                'role' => 'Vendor',
            ],
            [
                'name' => 'Pengguna Rona Busana',
                'email' => 'pengguna@ronabusana.com',
                'role' => 'Pengguna',
            ],
        ];

        foreach ($akun as $data) {
            $role = Role::where('nama_role', $data['role'])->firstOrFail();

            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => 'Rona123!',
                    'role_id' => $role->id,
                ]
            );
        }
    }
}
