<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ======================================================
        // 1. LIST PERMISSION VALID (TANPA WILDCARD)
        // ======================================================
        $permissions = [

            // Akses backend
            'access_backend',

            // RBAC
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'role.view', 'role.create', 'role.edit', 'role.delete',
            'permission.view', 'permission.create', 'permission.edit', 'permission.delete',

            //BERITA
            //Kategori Berita
            // di array $permissions tambahkan:
            'kategori_berita.view','kategori_berita.create',
            'kategori_berita.edit','kategori_berita.delete',

            'berita.view', 'berita.create', 'berita.edit', 'berita.delete',

            // CRUD Data Spasial
            'data.view', 'data.create', 'data.edit', 'data.delete',

            // CRUD Metadata
            'metadata.view', 'metadata.create', 'metadata.edit', 'metadata.delete',

            // Verifikasi
            'data.verify', 'metadata.verify',

            // Validasi
            'data.validate', 'metadata.validate',

            // Monitoring
            'data.monitor', 'metadata.monitor',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        // ======================================================
        // 2. ROLES
        // ======================================================
        $admin               = Role::firstOrCreate(['name' => 'admin']);
        $produsen            = Role::firstOrCreate(['name' => 'produsen-data']);
        $walidataPendukung   = Role::firstOrCreate(['name' => 'walidata-pendukung']);
        $walidata            = Role::firstOrCreate(['name' => 'walidata']);
        $pimpinan            = Role::firstOrCreate(['name' => 'pimpinan']);
        $pembina             = Role::firstOrCreate(['name' => 'pembina-data']);

        // ======================================================
        // 3. ASSIGN PERMISSIONS
        // ======================================================

        // ADMIN → semua permissions
        $admin->syncPermissions(Permission::all());

        // PRODUSEN → CRUD Data & Metadata
        $produsen->syncPermissions([
            'access_backend',
            'data.view','data.create','data.edit','data.delete',
            'metadata.view','metadata.create','metadata.edit','metadata.delete'
        ]);

        // WALIDATA PENDUKUNG → VERIFIKASI
        $walidataPendukung->syncPermissions([
            'access_backend',
            'data.view','metadata.view',
            'data.verify','metadata.verify'
        ]);

        // WALIDATA → VALIDASI
        $walidata->syncPermissions([
            'access_backend',
            'data.view','metadata.view',
            'data.validate','metadata.validate'
        ]);

        // PIMPINAN → MONITORING
        $pimpinan->syncPermissions([
            'access_backend',
            'data.monitor','metadata.monitor'
        ]);

        // PEMBINA DATA → MONITORING
        $pembina->syncPermissions([
            'access_backend',
            'data.monitor','metadata.monitor'
        ]);

        // ======================================================
        // 4. DEFAULT USERS
        // ======================================================
        User::firstOrCreate(['email' => 'admin@app.com'], [
            'name' => 'Admin',
            'password' => Hash::make('password')
        ])->assignRole('admin');

        User::firstOrCreate(['email' => 'produsen@app.com'], [
            'name' => 'Produsen Data',
            'password' => Hash::make('password')
        ])->assignRole('produsen-data');

        User::firstOrCreate(['email' => 'pendukung@app.com'], [
            'name' => 'Walidata Pendukung',
            'password' => Hash::make('password')
        ])->assignRole('walidata-pendukung');

        User::firstOrCreate(['email' => 'walidata@app.com'], [
            'name' => 'Walidata',
            'password' => Hash::make('password')
        ])->assignRole('walidata');

        User::firstOrCreate(['email' => 'pimpinan@app.com'], [
            'name' => 'Pimpinan',
            'password' => Hash::make('password')
        ])->assignRole('pimpinan');

        User::firstOrCreate(['email' => 'pembina@app.com'], [
            'name' => 'Pembina Data',
            'password' => Hash::make('password')
        ])->assignRole('pembina-data');
    }
}
