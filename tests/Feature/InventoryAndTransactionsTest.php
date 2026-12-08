<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryAndTransactionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_gudang_can_crud_product_category_and_supplier(): void
    {
        $gudang = User::where('email', 'gudang@tokokomputer.test')->firstOrFail();

        $this->actingAs($gudang)->post(route('categories.store'), [
            'nama' => 'Motherboard',
            'deskripsi' => 'Papan induk soket AM5 dan LGA1700',
        ])->assertRedirect(route('categories.index'));

        $category = Category::where('nama', 'Motherboard')->firstOrFail();

        $this->actingAs($gudang)->post(route('products.store'), [
            'category_id' => $category->id,
            'kode_sku' => 'MB-ASUS-B650',
            'nama' => 'ASUS TUF Gaming B650-PLUS WIFI',
            'merk' => 'ASUS',
            'deskripsi' => 'Motherboard ATX AM5 DDR5 PCIe 5.0',
            'harga_beli' => 3200000,
            'harga_jual' => 3650000,
            'stok' => 10,
            'stok_minimum' => 3,
        ])->assertRedirect(route('products.index'));

        $product = Product::where('kode_sku', 'MB-ASUS-B650')->firstOrFail();
        $this->assertSame(10, $product->stok);

        $this->actingAs($gudang)->put(route('products.update', $product), [
            'category_id' => $category->id,
            'kode_sku' => 'MB-ASUS-B650',
            'nama' => 'ASUS TUF Gaming B650-PLUS WIFI',
            'merk' => 'ASUS',
            'deskripsi' => 'Updated spec',
            'harga_beli' => 3250000,
            'harga_jual' => 3750000,
            'stok' => 12,
            'stok_minimum' => 3,
        ])->assertRedirect(route('products.index'));

        $this->assertSame(12, $product->fresh()->stok);

        $this->actingAs($gudang)->post(route('suppliers.store'), [
            'nama' => 'PT Sumber Hardware Baru',
            'telepon' => '021-8899-7766',
            'email' => 'cs@sumberhardware.test',
            'alamat' => 'Jakarta Pusat',
        ])->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseHas('suppliers', ['nama' => 'PT Sumber Hardware Baru']);
    }

    public function test_sale_creation_deducts_stock_generates_pdf_and_cancellation_restores_stock(): void
    {
        $admin = User::where('email', 'admin@tokokomputer.test')->firstOrFail();
        $kasir = User::where('email', 'kasir@tokokomputer.test')->firstOrFail();
        $product = Product::where('kode_sku', 'CPU-AMD-7800X3D')->firstOrFail();
        $customer = Customer::firstOrFail();
        $initialStock = $product->stok;

        $storeRes = $this->actingAs($kasir)->post(route('sales.store'), [
            'customer_id' => $customer->id,
            'tanggal' => now()->format('Y-m-d H:i'),
            'status' => 'selesai',
            'bayar' => $product->harga_jual * 2,
            'items' => [
                ['product_id' => $product->id, 'qty' => 2],
            ],
        ]);

        $sale = Sale::latest('id')->firstOrFail();
        $storeRes->assertRedirect(route('sales.show', $sale));
        $this->assertSame($initialStock - 2, $product->fresh()->stok);

        // Cetak invoice PDF
        $pdfResponse = $this->actingAs($kasir)->get(route('sales.invoice', $sale));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // Edit status menjadi dibatalkan -> stok otomatis kembali
        $this->actingAs($admin)->put(route('sales.update', $sale), [
            'customer_id' => $customer->id,
            'status' => 'dibatalkan',
            'bayar' => $sale->bayar,
        ])->assertRedirect(route('sales.show', $sale));

        $this->assertSame($initialStock, $product->fresh()->stok);
    }

    public function test_sale_rejects_excessive_qty_without_mutating_stock(): void
    {
        $kasir = User::where('email', 'kasir@tokokomputer.test')->firstOrFail();
        $product = Product::where('kode_sku', 'GPU-AMD-7800XT')->firstOrFail();
        $initialStock = $product->stok;

        $response = $this->actingAs($kasir)->post(route('sales.store'), [
            'tanggal' => now()->format('Y-m-d H:i'),
            'status' => 'selesai',
            'bayar' => 999999999,
            'items' => [
                ['product_id' => $product->id, 'qty' => $initialStock + 5],
            ],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertSame($initialStock, $product->fresh()->stok);
    }

    public function test_purchase_increments_stock_and_reports_stream_pdf(): void
    {
        $gudang = User::where('email', 'gudang@tokokomputer.test')->firstOrFail();
        $owner = User::where('email', 'owner@tokokomputer.test')->firstOrFail();
        $supplier = Supplier::firstOrFail();
        $product = Product::where('kode_sku', 'RAM-CRS-VEN64G')->firstOrFail();
        $initialStock = $product->stok;

        $response = $this->actingAs($gudang)->post(route('purchases.store'), [
            'supplier_id' => $supplier->id,
            'tanggal' => now()->toDateString(),
            'catatan' => 'Restok pengaman RAM DDR5',
            'items' => [
                [
                    'product_id' => $product->id,
                    'qty' => 5,
                    'harga_beli' => 3050000,
                ],
            ],
        ]);

        $purchase = Purchase::latest('id')->firstOrFail();
        $response->assertRedirect(route('purchases.show', $purchase));
        $this->assertSame($initialStock + 5, $product->fresh()->stok);
        $this->assertEquals(3050000.0, $product->fresh()->harga_beli);

        // Laporan PDF Penjualan & Stok untuk Owner
        $salesPdf = $this->actingAs($owner)->get(route('reports.sales.pdf'));
        $salesPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $salesPdf->headers->get('content-type'));

        $stockPdf = $this->actingAs($owner)->get(route('reports.stock.pdf'));
        $stockPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $stockPdf->headers->get('content-type'));
    }
}
