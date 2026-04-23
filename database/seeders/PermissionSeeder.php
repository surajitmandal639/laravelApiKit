<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view-users',
            'create-user',
            'edit-user',
            'delete-user',
            'assign-role',
            'remove-role',
            'assign-permission',
            'assign-permission-to-role'
        ];

        foreach ($permissions as $perm) {
            Permission::updateOrCreate(
                ['slug' => $perm], // 🔥 check unique
                [
                    'name' => ucfirst(str_replace('-', ' ', $perm)),
                    'slug' => $perm
                ]
            );
        }
    }
}
