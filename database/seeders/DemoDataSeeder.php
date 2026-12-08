<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $admin = User::firstOrCreate(
            ['email' => 'admin@tokokomputer.test'],
            ['name' => 'Raka Wijaya (Admin)', 'password' => $password, 'email_verified_at' => now()]
        );
        $admin->syncRoles(['Admin']);

        $kasir = User::firstOrCreate(
            ['email' => 'kasir@tokokomputer.test'],
            ['name' => 'Dina Permata (Kasir)', 'password' => $password, 'email_verified_at' => now()]
        );
        $kasir->syncRoles(['Kasir']);

        $gudang = User::firstOrCreate(
            ['email' => 'gudang@tokokomputer.test'],
            ['name' => 'Bagus Santoso (Gudang)', 'password' => $password, 'email_verified_at' => now()]
        );
        $gudang->syncRoles(['Gudang']);

        $owner = User::firstOrCreate(
            ['email' => 'owner@tokokomputer.test'],
            ['name' => 'Hendra Kusuma (Owner)', 'password' => $password, 'email_verified_at' => now()]
        );
        $owner->syncRoles(['Owner']);

        $categoriesData = [
            ['nama' => 'Prosesor', 'deskripsi' => 'Unit pemrosesan pusat (CPU) desktop dan workstation dari Intel dan AMD.'],
            ['nama' => 'Kartu Grafis', 'deskripsi' => 'GPU diskret untuk rendering 3D, komputasi AI, dan gaming resolusi tinggi.'],
            ['nama' => 'Laptop & Workstation', 'deskripsi' => 'Perangkat portabel profesional untuk pengembang, desainer, dan bisnis.'],
            ['nama' => 'Penyimpanan SSD', 'deskripsi' => 'Solid State Drive NVMe PCIe Gen4/Gen5 berkecepatan baca tulis tinggi.'],
            ['nama' => 'Memori RAM', 'deskripsi' => 'Modul memori DDR5 dan DDR4 dual-channel berlatensi rendah.'],
            ['nama' => 'Monitor', 'deskripsi' => 'Layar IPS dan OLED terkalibrasi warna untuk produktivitas studio.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['nama']] = Category::firstOrCreate(['nama' => $cat['nama']], $cat);
        }

        $productsData = [
            [
                'category_id' => $categories['Prosesor']->id,
                'kode_sku' => 'CPU-AMD-7800X3D',
                'nama' => 'AMD Ryzen 7 7800X3D 8-Core AM5',
                'merk' => 'AMD',
                'deskripsi' => '8 core 16 thread dengan 96MB 3D V-Cache, boost hingga 5.0 GHz, TDP 120W.',
                'harga_beli' => 5650000,
                'harga_jual' => 6390000,
                'stok' => 14,
                'stok_minimum' => 5,
                'gambar' => 'images/products/cpu.svg',
            ],
            [
                'category_id' => $categories['Prosesor']->id,
                'kode_sku' => 'CPU-INT-14700K',
                'nama' => 'Intel Core i7-14700K LGA1700',
                'merk' => 'Intel',
                'deskripsi' => '20 core (8P + 12E) hingga 5.6 GHz untuk workstation multitasking dan kompilasi.',
                'harga_beli' => 5950000,
                'harga_jual' => 6690000,
                'stok' => 9,
                'stok_minimum' => 4,
                'gambar' => 'images/products/cpu.svg',
            ],
            [
                'category_id' => $categories['Kartu Grafis']->id,
                'kode_sku' => 'GPU-NV-4070S',
                'nama' => 'ASUS Dual GeForce RTX 4070 SUPER 12GB',
                'merk' => 'ASUS',
                'deskripsi' => '12GB GDDR6X, arsitektur Ada Lovelace, dua kipas Axial-tech dengan dual BIOS.',
                'harga_beli' => 9450000,
                'harga_jual' => 10490000,
                'stok' => 6,
                'stok_minimum' => 3,
                'gambar' => 'images/products/gpu.svg',
            ],
            [
                'category_id' => $categories['Kartu Grafis']->id,
                'kode_sku' => 'GPU-AMD-7800XT',
                'nama' => 'Sapphire Pulse Radeon RX 7800 XT 16GB',
                'merk' => 'Sapphire',
                'deskripsi' => '16GB GDDR6 256-bit untuk beban kerja kreatif 1440p dan akselerasi media.',
                'harga_beli' => 7650000,
                'harga_jual' => 8490000,
                'stok' => 3,
                'stok_minimum' => 4,
                'gambar' => 'images/products/gpu.svg',
            ],
            [
                'category_id' => $categories['Laptop & Workstation']->id,
                'kode_sku' => 'LPT-APP-MBP14M4',
                'nama' => 'MacBook Pro 14 M4 16GB / 512GB Space Black',
                'merk' => 'Apple',
                'deskripsi' => 'Layar Liquid Retina XDR 14.2 inci, chip Apple M4 10-core, baterai hingga 24 jam.',
                'harga_beli' => 23800000,
                'harga_jual' => 25999000,
                'stok' => 5,
                'stok_minimum' => 2,
                'gambar' => 'images/products/laptop.svg',
            ],
            [
                'category_id' => $categories['Laptop & Workstation']->id,
                'kode_sku' => 'LPT-LEN-TP14G5',
                'nama' => 'Lenovo ThinkPad T14 Gen 5 Ultra 7 32GB',
                'merk' => 'Lenovo',
                'deskripsi' => 'Laptop bisnis Intel Core Ultra 7, RAM 32GB DDR5, SSD 1TB NVMe, garansi resmi 3 tahun.',
                'harga_beli' => 18900000,
                'harga_jual' => 20950000,
                'stok' => 4,
                'stok_minimum' => 3,
                'gambar' => 'images/products/laptop.svg',
            ],
            [
                'category_id' => $categories['Penyimpanan SSD']->id,
                'kode_sku' => 'SSD-SAM-990PRO2T',
                'nama' => 'Samsung 990 PRO NVMe M.2 2TB PCIe 4.0',
                'merk' => 'Samsung',
                'deskripsi' => 'Kecepatan baca sekuensial hingga 7.450 MB/s dengan kontrol termal nikel.',
                'harga_beli' => 2450000,
                'harga_jual' => 2890000,
                'stok' => 22,
                'stok_minimum' => 6,
                'gambar' => 'images/products/ssd.svg',
            ],
            [
                'category_id' => $categories['Penyimpanan SSD']->id,
                'kode_sku' => 'SSD-WD-SN850X1T',
                'nama' => 'WD Black SN850X 1TB NVMe M.2 Gen4',
                'merk' => 'Western Digital',
                'deskripsi' => 'Kecepatan baca hingga 7.300 MB/s, ideal untuk sistem operasi dan proyek video.',
                'harga_beli' => 1320000,
                'harga_jual' => 1590000,
                'stok' => 4,
                'stok_minimum' => 5,
                'gambar' => 'images/products/ssd.svg',
            ],
            [
                'category_id' => $categories['Memori RAM']->id,
                'kode_sku' => 'RAM-KNG-FURY32G',
                'nama' => 'Kingston Fury Beast 32GB (2x16GB) DDR5-6000',
                'merk' => 'Kingston',
                'deskripsi' => 'Kit dual-channel CL30 DDR5 6000MT/s dengan dukungan Intel XMP 3.0 & AMD EXPO.',
                'harga_beli' => 1680000,
                'harga_jual' => 1950000,
                'stok' => 18,
                'stok_minimum' => 6,
                'gambar' => 'images/products/ram.svg',
            ],
            [
                'category_id' => $categories['Memori RAM']->id,
                'kode_sku' => 'RAM-CRS-VEN64G',
                'nama' => 'Corsair Vengeance 64GB (2x32GB) DDR5-5600',
                'merk' => 'Corsair',
                'deskripsi' => 'Kapasitas besar 64GB untuk virtualisasi, kompilasi kontainer, dan rendering 4K.',
                'harga_beli' => 3100000,
                'harga_jual' => 3550000,
                'stok' => 2,
                'stok_minimum' => 3,
                'gambar' => 'images/products/ram.svg',
            ],
            [
                'category_id' => $categories['Monitor']->id,
                'kode_sku' => 'MON-DEL-U2723QE',
                'nama' => 'Dell UltraSharp 27 4K USB-C Hub U2723QE',
                'merk' => 'Dell',
                'deskripsi' => 'Panel IPS Black 4K 3840x2160, 98% DCI-P3, USB-C Power Delivery 90W.',
                'harga_beli' => 7850000,
                'harga_jual' => 8790000,
                'stok' => 7,
                'stok_minimum' => 3,
                'gambar' => 'images/products/monitor.svg',
            ],
            [
                'category_id' => $categories['Monitor']->id,
                'kode_sku' => 'MON-LG-27GR75Q',
                'nama' => 'LG UltraGear 27 QHD 165Hz IPS 1ms',
                'merk' => 'LG',
                'deskripsi' => 'Resolusi 2560x1440 IPS 165Hz dengan cakupan warna sRGB 99% dan stand ergonomis.',
                'harga_beli' => 3650000,
                'harga_jual' => 4190000,
                'stok' => 11,
                'stok_minimum' => 4,
                'gambar' => 'images/products/monitor.svg',
            ],
        ];

        $products = [];
        foreach ($productsData as $item) {
            $products[$item['kode_sku']] = Product::firstOrCreate(['kode_sku' => $item['kode_sku']], $item);
        }

        $suppliersData = [
            [
                'nama' => 'PT Distribusi Komponen Nusantara',
                'telepon' => '021-555-0142',
                'email' => 'order@dkn-hardware.co.id',
                'alamat' => 'Jl. Mangga Dua Raya No. 48, Jakarta Utara',
            ],
            [
                'nama' => 'CV Mitra Perangkat Digital',
                'telepon' => '022-420-8819',
                'email' => 'procurement@mitradigital.id',
                'alamat' => 'Jl. Purnawarman No. 19, Bandung',
            ],
            [
                'nama' => 'PT Global Teknologi Prima',
                'telepon' => '031-534-2190',
                'email' => 'sales@globalteknoprima.co.id',
                'alamat' => 'Jl. Basuki Rahmat No. 102, Surabaya',
            ],
        ];

        $suppliers = [];
        foreach ($suppliersData as $sup) {
            $suppliers[] = Supplier::firstOrCreate(['nama' => $sup['nama']], $sup);
        }

        $customersData = [
            ['nama' => 'Pelanggan Umum (Tunai)', 'telepon' => '-', 'alamat' => 'Transaksi gerai langsung'],
            ['nama' => 'Studio Arsitek Ruang', 'telepon' => '0812-3456-7890', 'alamat' => 'Jl. Dago Pakar No. 12, Bandung'],
            ['nama' => 'PT Kreatif Media Nusantara', 'telepon' => '021-799-4410', 'alamat' => 'Jl. Kemang Selatan No. 88, Jakarta Selatan'],
            ['nama' => 'Andi Pratama', 'telepon' => '0813-9988-1122', 'alamat' => 'Jl. Setiabudi No. 54, Bandung'],
        ];

        $customers = [];
        foreach ($customersData as $cust) {
            $customers[] = Customer::firstOrCreate(['nama' => $cust['nama']], $cust);
        }

        if (Purchase::count() === 0) {
            $purchase1 = Purchase::create([
                'no_faktur' => 'PO-' . Carbon::now()->subDays(12)->format('Ymd') . '-0001',
                'supplier_id' => $suppliers[0]->id,
                'user_id' => $gudang->id,
                'tanggal' => Carbon::now()->subDays(12)->toDateString(),
                'total' => 60650000,
                'catatan' => 'Restok awal prosesor AM5 dan SSD NVMe Gen4.',
            ]);

            $p1Items = [
                [$products['CPU-AMD-7800X3D'], 5, 5650000],
                [$products['SSD-SAM-990PRO2T'], 10, 2450000],
                [$products['RAM-KNG-FURY32G'], 5, 1680000],
            ];
            foreach ($p1Items as [$prod, $qty, $price]) {
                PurchaseDetail::create([
                    'purchase_id' => $purchase1->id,
                    'product_id' => $prod->id,
                    'qty' => $qty,
                    'harga_beli' => $price,
                    'subtotal' => $qty * $price,
                ]);
            }

            $purchase2 = Purchase::create([
                'no_faktur' => 'PO-' . Carbon::now()->subDays(5)->format('Ymd') . '-0002',
                'supplier_id' => $suppliers[1]->id,
                'user_id' => $gudang->id,
                'tanggal' => Carbon::now()->subDays(5)->toDateString(),
                'total' => 54950000,
                'catatan' => 'Pengadaan GPU RTX 4070 SUPER dan Monitor 4K.',
            ]);

            $p2Items = [
                [$products['GPU-NV-4070S'], 3, 9450000],
                [$products['MON-DEL-U2723QE'], 3, 7850000],
                [$products['RAM-CRS-VEN64G'], 1, 3100000],
            ];
            foreach ($p2Items as [$prod, $qty, $price]) {
                PurchaseDetail::create([
                    'purchase_id' => $purchase2->id,
                    'product_id' => $prod->id,
                    'qty' => $qty,
                    'harga_beli' => $price,
                    'subtotal' => $qty * $price,
                ]);
            }
        }

        if (Sale::count() === 0) {
            $sampleSales = [
                [
                    'days_ago' => 6,
                    'customer' => $customers[1],
                    'user' => $kasir,
                    'items' => [
                        [$products['CPU-AMD-7800X3D'], 1],
                        [$products['RAM-KNG-FURY32G'], 2],
                    ],
                ],
                [
                    'days_ago' => 5,
                    'customer' => $customers[2],
                    'user' => $kasir,
                    'items' => [
                        [$products['LPT-APP-MBP14M4'], 1],
                        [$products['MON-DEL-U2723QE'], 1],
                    ],
                ],
                [
                    'days_ago' => 3,
                    'customer' => $customers[3],
                    'user' => $kasir,
                    'items' => [
                        [$products['GPU-NV-4070S'], 1],
                        [$products['SSD-SAM-990PRO2T'], 1],
                    ],
                ],
                [
                    'days_ago' => 2,
                    'customer' => $customers[0],
                    'user' => $admin,
                    'items' => [
                        [$products['MON-LG-27GR75Q'], 2],
                        [$products['SSD-WD-SN850X1T'], 1],
                    ],
                ],
                [
                    'days_ago' => 1,
                    'customer' => $customers[2],
                    'user' => $kasir,
                    'items' => [
                        [$products['LPT-LEN-TP14G5'], 1],
                    ],
                ],
                [
                    'days_ago' => 0,
                    'customer' => $customers[3],
                    'user' => $kasir,
                    'items' => [
                        [$products['CPU-INT-14700K'], 1],
                        [$products['RAM-KNG-FURY32G'], 1],
                    ],
                ],
            ];

            foreach ($sampleSales as $index => $row) {
                $date = Carbon::now()->subDays($row['days_ago'])->setTime(10 + $index, 15);
                $total = 0;
                foreach ($row['items'] as [$prod, $qty]) {
                    $total += $prod->harga_jual * $qty;
                }
                $bayar = ceil($total / 100000) * 100000;

                $sale = Sale::create([
                    'no_invoice' => 'INV-' . $date->format('Ymd') . '-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'user_id' => $row['user']->id,
                    'customer_id' => $row['customer']->id,
                    'tanggal' => $date,
                    'total' => $total,
                    'bayar' => $bayar,
                    'kembalian' => $bayar - $total,
                    'status' => 'selesai',
                ]);

                foreach ($row['items'] as [$prod, $qty]) {
                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $prod->id,
                        'qty' => $qty,
                        'harga' => $prod->harga_jual,
                        'subtotal' => $prod->harga_jual * $qty,
                    ]);
                }
            }
        }
    }
}
