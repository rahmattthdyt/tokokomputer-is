<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $categories = Category::withCount('products')
            ->orderBy('nama')
            ->get();

        $products = Product::with('category')
            ->orderBy('nama')
            ->get();

        $featuredProducts = $products
            ->filter(fn (Product $p) => $p->stok > 0)
            ->take(4)
            ->values();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = $products->take(4)->values();
        }

        $stats = [
            'sku' => $products->count(),
            'stok' => (int) $products->sum('stok'),
            'transaksi' => Sale::where('status', '!=', 'dibatalkan')->count(),
            'supplier' => Supplier::count(),
        ];

        $catalogJson = $products->map(fn (Product $p) => [
            'id' => $p->id,
            'kode_sku' => $p->kode_sku,
            'nama' => $p->nama,
            'merk' => $p->merk,
            'deskripsi' => $p->deskripsi,
            'category_id' => $p->category_id,
            'category_nama' => $p->category?->nama ?? 'Perangkat Keras',
            'harga_jual' => (float) $p->harga_jual,
            'stok' => (int) $p->stok,
            'stok_minimum' => (int) $p->stok_minimum,
            'low_stock' => $p->isLowStock(),
            'image_url' => $p->image_url,
        ])->values();

        return view('welcome', compact('categories', 'featuredProducts', 'stats', 'catalogJson'));
    }
}
