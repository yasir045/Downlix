<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'view dashboard',
            'view customers',
            'view publishers',
            'add category',
            'add subcategory',
            'view categories',
            'view uploads',
            'view roles',
            'view permissions',
            'view purchases',
            'view wallet',
            'view messages',
            'view profile',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }
    }
}
