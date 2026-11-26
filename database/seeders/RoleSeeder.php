<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Superadmin',
            'Vendor',
            'Pengguna',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'nama_role' => $role,
            ]);
        }
    }
}
