<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RbacPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_access_all_modules_and_manage_role_permissions(): void
    {
        $admin = User::where('email', 'admin@tokokomputer.test')->firstOrFail();

        $this->actingAs($admin)->get(route('products.index'))->assertOk();
        $this->actingAs($admin)->get(route('categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('suppliers.index'))->assertOk();
        $this->actingAs($admin)->get(route('sales.index'))->assertOk();
        $this->actingAs($admin)->get(route('purchases.index'))->assertOk();
        $this->actingAs($admin)->get(route('users.index'))->assertOk();
        $this->actingAs($admin)->get(route('roles.index'))->assertOk();
        $this->actingAs($admin)->get(route('reports.sales'))->assertOk();
        $this->actingAs($admin)->get(route('reports.stock'))->assertOk();

        $response = $this->actingAs($admin)->post(route('roles.store'), [
            'name' => 'Supervisor',
            'permissions' => ['produk.view', 'laporan.penjualan'],
        ]);
        $response->assertRedirect(route('roles.index'));

        $supervisor = Role::findByName('Supervisor');
        $this->assertTrue($supervisor->hasPermissionTo('produk.view'));
        $this->assertTrue($supervisor->hasPermissionTo('laporan.penjualan'));
        $this->assertFalse($supervisor->hasPermissionTo('user.delete'));
    }

    public function test_kasir_only_accesses_products_categories_and_sales_create_read(): void
    {
        $kasir = User::where('email', 'kasir@tokokomputer.test')->firstOrFail();
        $product = Product::firstOrFail();

        $this->actingAs($kasir)->get(route('products.index'))->assertOk();
        $this->actingAs($kasir)->get(route('categories.index'))->assertOk();
        $this->actingAs($kasir)->get(route('sales.index'))->assertOk();
        $this->actingAs($kasir)->get(route('sales.create'))->assertOk();

        $this->actingAs($kasir)->get(route('products.create'))->assertForbidden();
        $this->actingAs($kasir)->get(route('suppliers.index'))->assertForbidden();
        $this->actingAs($kasir)->get(route('purchases.index'))->assertForbidden();
        $this->actingAs($kasir)->get(route('users.index'))->assertForbidden();
        $this->actingAs($kasir)->get(route('roles.index'))->assertForbidden();
        $this->actingAs($kasir)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($kasir)->delete(route('products.destroy', $product))->assertForbidden();
    }

    public function test_gudang_manages_inventory_suppliers_purchases_and_stock_report_only(): void
    {
        $gudang = User::where('email', 'gudang@tokokomputer.test')->firstOrFail();

        $this->actingAs($gudang)->get(route('products.create'))->assertOk();
        $this->actingAs($gudang)->get(route('categories.create'))->assertOk();
        $this->actingAs($gudang)->get(route('suppliers.create'))->assertOk();
        $this->actingAs($gudang)->get(route('purchases.create'))->assertOk();
        $this->actingAs($gudang)->get(route('sales.index'))->assertOk();
        $this->actingAs($gudang)->get(route('reports.stock'))->assertOk();

        $this->actingAs($gudang)->get(route('sales.create'))->assertForbidden();
        $this->actingAs($gudang)->get(route('reports.sales'))->assertForbidden();
        $this->actingAs($gudang)->get(route('users.index'))->assertForbidden();
        $this->actingAs($gudang)->get(route('roles.index'))->assertForbidden();
    }

    public function test_owner_has_strict_read_only_access_across_operations_and_reports(): void
    {
        $owner = User::where('email', 'owner@tokokomputer.test')->firstOrFail();
        $sale = Sale::firstOrFail();

        $this->actingAs($owner)->get(route('dashboard'))->assertOk();
        $this->actingAs($owner)->get(route('products.index'))->assertOk();
        $this->actingAs($owner)->get(route('categories.index'))->assertOk();
        $this->actingAs($owner)->get(route('suppliers.index'))->assertOk();
        $this->actingAs($owner)->get(route('sales.index'))->assertOk();
        $this->actingAs($owner)->get(route('purchases.index'))->assertOk();
        $this->actingAs($owner)->get(route('reports.sales'))->assertOk();
        $this->actingAs($owner)->get(route('reports.stock'))->assertOk();

        $this->actingAs($owner)->get(route('products.create'))->assertForbidden();
        $this->actingAs($owner)->get(route('sales.create'))->assertForbidden();
        $this->actingAs($owner)->get(route('sales.edit', $sale))->assertForbidden();
        $this->actingAs($owner)->get(route('purchases.create'))->assertForbidden();
        $this->actingAs($owner)->get(route('users.index'))->assertForbidden();
        $this->actingAs($owner)->get(route('roles.index'))->assertForbidden();
    }
}
