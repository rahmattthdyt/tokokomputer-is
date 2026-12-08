<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $supplierId = $request->integer('supplier_id');
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $purchases = Purchase::query()
            ->with(['supplier', 'user'])
            ->withCount('details')
            ->when($search, fn ($q) => $q->where('no_faktur', 'like', "%{$search}%"))
            ->when($supplierId, fn ($q) => $q->where('supplier_id', $supplierId))
            ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $suppliers = Supplier::orderBy('nama')->get();

        return view('purchases.index', compact('purchases', 'suppliers', 'search', 'supplierId', 'dari', 'sampai'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('nama')->get();
        $products = Product::with('category')
            ->orderBy('nama')
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'kode_sku' => $p->kode_sku,
                'nama' => $p->nama,
                'harga_beli' => (float) $p->harga_beli,
                'stok' => (int) $p->stok,
            ]);

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_faktur' => ['nullable', 'string', 'max:50', 'unique:purchases,no_faktur'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Tambahkan minimal satu produk pada faktur pembelian.',
            'items.min' => 'Tambahkan minimal satu produk pada faktur pembelian.',
        ]);

        $purchase = DB::transaction(function () use ($validated, $request): Purchase {
            $productIds = collect($validated['items'])->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            foreach ($validated['items'] as $item) {
                $total += ((int) $item['qty']) * ((float) $item['harga_beli']);
            }

            $tanggal = Carbon::parse($validated['tanggal']);
            $noFaktur = ! empty($validated['no_faktur'])
                ? trim($validated['no_faktur'])
                : $this->generateFakturNumber($tanggal);

            $purchase = Purchase::create([
                'no_faktur' => $noFaktur,
                'supplier_id' => $validated['supplier_id'],
                'user_id' => $request->user()->id,
                'tanggal' => $tanggal->toDateString(),
                'total' => $total,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['qty'];
                $hargaBeli = (float) $item['harga_beli'];
                $product = $products->get((int) $item['product_id']);

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $qty * $hargaBeli,
                ]);

                $product->increment('stok', $qty);
                $product->update(['harga_beli' => $hargaBeli]);
            }

            return $purchase;
        });

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', "Faktur pembelian {$purchase->no_faktur} berhasil dicatat dan stok diperbarui.");
    }

    public function show(Purchase $purchase): View
    {
        $purchase->load(['supplier', 'user', 'details.product.category']);

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase): View
    {
        $purchase->load('details.product');
        $suppliers = Supplier::orderBy('nama')->get();
        $products = Product::orderBy('nama')
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'kode_sku' => $p->kode_sku,
                'nama' => $p->nama,
                'harga_beli' => (float) $p->harga_beli,
                'stok' => (int) $p->stok,
            ]);

        $initialItems = $purchase->details->map(fn (PurchaseDetail $d) => [
            'product_id' => (string) $d->product_id,
            'qty' => (int) $d->qty,
            'harga_beli' => (float) $d->harga_beli,
        ])->values();

        return view('purchases.edit', compact('purchase', 'suppliers', 'products', 'initialItems'));
    }

    public function update(Request $request, Purchase $purchase): RedirectResponse
    {
        $validated = $request->validate([
            'no_faktur' => ['required', 'string', 'max:50', Rule::unique('purchases', 'no_faktur')->ignore($purchase->id)],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $purchase): void {
            $purchase->load('details');

            $allProductIds = $purchase->details->pluck('product_id')
                ->merge(collect($validated['items'])->pluck('product_id'))
                ->unique()
                ->values()
                ->all();

            $products = Product::whereIn('id', $allProductIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $newByProduct = collect($validated['items'])->keyBy('product_id');

            foreach ($purchase->details as $oldDetail) {
                $product = $products->get($oldDetail->product_id);
                $newQty = (int) ($newByProduct->get($oldDetail->product_id)['qty'] ?? 0);
                $projectedStock = ($product?->stok ?? 0) - $oldDetail->qty + $newQty;

                if ($projectedStock < 0) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product?->nama} tidak dapat dikurangi karena sebagian unit sudah terjual.",
                    ]);
                }
            }

            foreach ($purchase->details as $oldDetail) {
                $products->get($oldDetail->product_id)?->decrement('stok', $oldDetail->qty);
            }
            $purchase->details()->delete();

            $total = 0;
            foreach ($validated['items'] as $item) {
                $qty = (int) $item['qty'];
                $hargaBeli = (float) $item['harga_beli'];
                $subtotal = $qty * $hargaBeli;
                $total += $subtotal;

                $product = $products->get((int) $item['product_id']);

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $subtotal,
                ]);

                $product->increment('stok', $qty);
                $product->update(['harga_beli' => $hargaBeli]);
            }

            $purchase->update([
                'no_faktur' => trim($validated['no_faktur']),
                'supplier_id' => $validated['supplier_id'],
                'tanggal' => $validated['tanggal'],
                'total' => $total,
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', "Faktur pembelian {$purchase->no_faktur} berhasil diperbarui.");
    }

    public function destroy(Purchase $purchase): RedirectResponse
    {
        $faktur = $purchase->no_faktur;

        DB::transaction(function () use ($purchase): void {
            $purchase->load('details');
            $productIds = $purchase->details->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($purchase->details as $detail) {
                $product = $products->get($detail->product_id);
                if (! $product || $product->stok < $detail->qty) {
                    throw ValidationException::withMessages([
                        'purchase' => "Faktur {$purchase->no_faktur} tidak dapat dihapus karena stok {$product?->nama} sudah terpakai untuk penjualan.",
                    ]);
                }
            }

            foreach ($purchase->details as $detail) {
                $products->get($detail->product_id)?->decrement('stok', $detail->qty);
            }

            $purchase->delete();
        });

        return redirect()
            ->route('purchases.index')
            ->with('success', "Faktur pembelian {$faktur} berhasil dihapus dan stok dikembalikan.");
    }

    private function generateFakturNumber(Carbon $date): string
    {
        $prefix = 'PO-' . $date->format('Ymd') . '-';
        $latest = Purchase::where('no_faktur', 'like', $prefix . '%')
            ->orderByDesc('no_faktur')
            ->value('no_faktur');

        $nextSequence = $latest ? ((int) substr($latest, -4)) + 1 : 1;

        return $prefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
