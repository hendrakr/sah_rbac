<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $perms = [
            'user.view','user.create','user.edit','user.delete',
            'role.view','role.create','role.edit','role.delete',
            'permission.view','permission.create','permission.edit','permission.delete'
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }
    }
}
