<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $categoryId = $request->integer('category_id');
        $lowStockOnly = $request->boolean('stok_menipis');

        $products = Product::query()
            ->with('category')
            ->search($search)
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($lowStockOnly, fn ($q) => $q->lowStock())
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();
        $totalSku = Product::count();
        $lowStockCount = Product::lowStock()->count();

        return view('products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'lowStockOnly',
            'totalSku',
            'lowStockCount'
        ));
    }

    public function create(): View
    {
        $categories = Category::orderBy('nama')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        } else {
            $validated['gambar'] = $this->defaultIllustrationForCategory((int) $validated['category_id']);
        }

        $product = Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', "Produk {$product->nama} ({$product->kode_sku}) berhasil ditambahkan.");
    }

    public function show(Product $product): View
    {
        $product->load('category');

        $recentSales = $product->saleDetails()
            ->with('sale.customer')
            ->latest()
            ->limit(6)
            ->get();

        $recentPurchases = $product->purchaseDetails()
            ->with('purchase.supplier')
            ->latest()
            ->limit(6)
            ->get();

        return view('products.show', compact('product', 'recentSales', 'recentPurchases'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('nama')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product->id);

        if ($request->hasFile('gambar')) {
            $this->deleteUploadedImage($product->gambar);
            $validated['gambar'] = $request->file('gambar')->store('products', 'public');
        } else {
            unset($validated['gambar']);
        }

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', "Produk {$product->nama} berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->saleDetails()->exists() || $product->purchaseDetails()->exists()) {
            return back()->with('error', 'Produk sudah tercatat pada transaksi penjualan atau pembelian sehingga tidak dapat dihapus.');
        }

        $this->deleteUploadedImage($product->gambar);
        $name = $product->nama;
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', "Produk {$name} berhasil dihapus.");
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'kode_sku' => ['required', 'string', 'max:60', Rule::unique('products', 'kode_sku')->ignore($ignoreId)],
            'nama' => ['required', 'string', 'max:180'],
            'merk' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['images/', 'http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }

    private function defaultIllustrationForCategory(int $categoryId): string
    {
        $name = Str::lower((string) Category::whereKey($categoryId)->value('nama'));

        return match (true) {
            str_contains($name, 'prosesor') || str_contains($name, 'cpu') => 'images/products/cpu.svg',
            str_contains($name, 'grafis') || str_contains($name, 'gpu') => 'images/products/gpu.svg',
            str_contains($name, 'laptop') => 'images/products/laptop.svg',
            str_contains($name, 'ssd') || str_contains($name, 'penyimpanan') => 'images/products/ssd.svg',
            str_contains($name, 'ram') || str_contains($name, 'memori') => 'images/products/ram.svg',
            default => 'images/products/monitor.svg',
        };
    }
}
