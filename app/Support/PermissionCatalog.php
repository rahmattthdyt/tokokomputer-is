<?php

namespace App\Support;

class PermissionCatalog
{
    /**
     * Daftar modul dan izin berpola modul.aksi sesuai matriks RBAC.
     *
     * @return array<string, array{label: string, permissions: array<string, string>}>
     */
    public static function modules(): array
    {
        return [
            'produk' => [
                'label' => 'Manajemen Produk',
                'permissions' => [
                    'produk.view' => 'Lihat Produk',
                    'produk.create' => 'Tambah Produk',
                    'produk.update' => 'Edit Produk',
                    'produk.delete' => 'Hapus Produk',
                ],
            ],
            'kategori' => [
                'label' => 'Kategori Produk',
                'permissions' => [
                    'kategori.view' => 'Lihat Kategori',
                    'kategori.create' => 'Tambah Kategori',
                    'kategori.update' => 'Edit Kategori',
                    'kategori.delete' => 'Hapus Kategori',
                ],
            ],
            'supplier' => [
                'label' => 'Supplier',
                'permissions' => [
                    'supplier.view' => 'Lihat Supplier',
                    'supplier.create' => 'Tambah Supplier',
                    'supplier.update' => 'Edit Supplier',
                    'supplier.delete' => 'Hapus Supplier',
                ],
            ],
            'penjualan' => [
                'label' => 'Transaksi Penjualan',
                'permissions' => [
                    'penjualan.view' => 'Lihat Penjualan & Invoice',
                    'penjualan.create' => 'Buat Transaksi Penjualan',
                    'penjualan.update' => 'Ubah Status Penjualan',
                    'penjualan.delete' => 'Hapus Transaksi Penjualan',
                ],
            ],
            'pembelian' => [
                'label' => 'Pembelian (Barang Masuk)',
                'permissions' => [
                    'pembelian.view' => 'Lihat Pembelian',
                    'pembelian.create' => 'Input Pembelian',
                    'pembelian.update' => 'Edit Pembelian',
                    'pembelian.delete' => 'Hapus Pembelian',
                ],
            ],
            'user' => [
                'label' => 'Manajemen User',
                'permissions' => [
                    'user.view' => 'Lihat User',
                    'user.create' => 'Tambah User',
                    'user.update' => 'Edit & Ganti Role User',
                    'user.delete' => 'Hapus User',
                ],
            ],
            'role' => [
                'label' => 'Manajemen Role & Permission',
                'permissions' => [
                    'role.view' => 'Lihat Role & Permission',
                    'role.create' => 'Buat Role',
                    'role.update' => 'Atur Permission Role',
                    'role.delete' => 'Hapus Role',
                ],
            ],
            'laporan' => [
                'label' => 'Laporan & Analitik',
                'permissions' => [
                    'laporan.penjualan' => 'Laporan Penjualan & PDF',
                    'laporan.stok' => 'Laporan Stok & PDF',
                ],
            ],
        ];
    }

    /**
     * Daftar datar seluruh nama permission.
     *
     * @return list<string>
     */
    public static function allNames(): array
    {
        $names = [];
        foreach (self::modules() as $module) {
            foreach (array_keys($module['permissions']) as $name) {
                $names[] = $name;
            }
        }

        return $names;
    }
}
