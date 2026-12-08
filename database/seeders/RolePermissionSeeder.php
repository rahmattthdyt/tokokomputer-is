<?php

namespace Database\Seeders;

use App\Support\PermissionCatalog;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = PermissionCatalog::allNames();

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $kasir = Role::firstOrCreate(['name' => 'Kasir', 'guard_name' => 'web']);
        $gudang = Role::firstOrCreate(['name' => 'Gudang', 'guard_name' => 'web']);
        $owner = Role::firstOrCreate(['name' => 'Owner', 'guard_name' => 'web']);

        $admin->syncPermissions($permissions);

        $kasir->syncPermissions([
            'produk.view',
            'kategori.view',
            'penjualan.view',
            'penjualan.create',
        ]);

        $gudang->syncPermissions([
            'produk.view',
            'produk.create',
            'produk.update',
            'produk.delete',
            'kategori.view',
            'kategori.create',
            'kategori.update',
            'kategori.delete',
            'supplier.view',
            'supplier.create',
            'supplier.update',
            'supplier.delete',
            'penjualan.view',
            'pembelian.view',
            'pembelian.create',
            'pembelian.update',
            'pembelian.delete',
            'laporan.stok',
        ]);

        $owner->syncPermissions([
            'produk.view',
            'kategori.view',
            'supplier.view',
            'penjualan.view',
            'pembelian.view',
            'laporan.penjualan',
            'laporan.stok',
        ]);
    }
}
