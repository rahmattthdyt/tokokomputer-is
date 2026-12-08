<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $status = $request->string('status')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $sales = Sale::query()
            ->with(['user', 'customer'])
            ->withCount('details')
            ->when($search, function ($q) use ($search) {
                $q->where('no_invoice', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$search}%"));
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('sales.index', compact('sales', 'search', 'status', 'dari', 'sampai'));
    }

    public function create(): View
    {
        $products = Product::with('category')
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'kode_sku' => $p->kode_sku,
                'nama' => $p->nama,
                'merk' => $p->merk,
                'category_id' => $p->category_id,
                'category_nama' => $p->category?->nama ?? '-',
                'harga_jual' => (float) $p->harga_jual,
                'stok' => (int) $p->stok,
                'image_url' => $p->image_url,
            ]);

        $categories = Category::orderBy('nama')->get();
        $customers = Customer::orderBy('nama')->get();

        return view('sales.create', compact('products', 'categories', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', Rule::in(['selesai', 'pending', 'dibatalkan'])],
            'bayar' => ['required', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Pilih minimal satu produk untuk transaksi penjualan.',
            'items.min' => 'Pilih minimal satu produk untuk transaksi penjualan.',
        ]);

        $sale = DB::transaction(function () use ($validated, $request): Sale {
            $productIds = collect($validated['items'])->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $index => $item) {
                /** @var Product|null $product */
                $product = $products->get((int) $item['product_id']);
                $qty = (int) $item['qty'];

                if (! $product) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_id" => 'Produk tidak ditemukan.',
                    ]);
                }

                if ($validated['status'] !== 'dibatalkan' && $product->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama} tersisa {$product->stok} unit, tidak mencukupi untuk {$qty} unit.",
                    ]);
                }

                $harga = (float) $product->harga_jual;
                $subtotal = $harga * $qty;
                $total += $subtotal;

                $preparedItems[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ];
            }

            $bayar = (float) $validated['bayar'];
            if ($validated['status'] === 'selesai' && $bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Nominal pembayaran kurang dari total belanja.',
                ]);
            }

            $kembalian = $bayar >= $total ? ($bayar - $total) : 0;
            $tanggal = Carbon::parse($validated['tanggal']);

            $sale = Sale::create([
                'no_invoice' => $this->generateInvoiceNumber($tanggal),
                'user_id' => $request->user()->id,
                'customer_id' => $validated['customer_id'] ?: null,
                'tanggal' => $tanggal,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'status' => $validated['status'],
            ]);

            foreach ($preparedItems as $row) {
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $row['product']->id,
                    'qty' => $row['qty'],
                    'harga' => $row['harga'],
                    'subtotal' => $row['subtotal'],
                ]);

                if ($validated['status'] !== 'dibatalkan') {
                    $row['product']->decrement('stok', $row['qty']);
                }
            }

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Transaksi {$sale->no_invoice} berhasil disimpan.");
    }

    public function show(Sale $sale): View
    {
        $sale->load(['user', 'customer', 'details.product.category']);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale): View
    {
        $sale->load(['user', 'customer', 'details.product']);
        $customers = Customer::orderBy('nama')->get();

        return view('sales.edit', compact('sale', 'customers'));
    }

    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'status' => ['required', Rule::in(['selesai', 'pending', 'dibatalkan'])],
            'bayar' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $sale): void {
            $sale->load('details');
            $oldStatus = $sale->status;
            $newStatus = $validated['status'];

            $productIds = $sale->details->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($oldStatus !== 'dibatalkan' && $newStatus === 'dibatalkan') {
                foreach ($sale->details as $detail) {
                    $products->get($detail->product_id)?->increment('stok', $detail->qty);
                }
            } elseif ($oldStatus === 'dibatalkan' && $newStatus !== 'dibatalkan') {
                foreach ($sale->details as $detail) {
                    $product = $products->get($detail->product_id);
                    if (! $product || $product->stok < $detail->qty) {
                        throw ValidationException::withMessages([
                            'status' => "Stok {$product?->nama} tidak mencukupi untuk mengaktifkan kembali transaksi ini.",
                        ]);
                    }
                }
                foreach ($sale->details as $detail) {
                    $products->get($detail->product_id)?->decrement('stok', $detail->qty);
                }
            }

            $bayar = (float) $validated['bayar'];
            if ($newStatus === 'selesai' && $bayar < (float) $sale->total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Nominal pembayaran harus minimal sama dengan total tagihan untuk status Selesai.',
                ]);
            }

            $sale->update([
                'customer_id' => $validated['customer_id'] ?: null,
                'status' => $newStatus,
                'bayar' => $bayar,
                'kembalian' => $bayar >= (float) $sale->total ? ($bayar - (float) $sale->total) : 0,
            ]);
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Status transaksi {$sale->no_invoice} berhasil diperbarui.");
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        $invoice = $sale->no_invoice;

        DB::transaction(function () use ($sale): void {
            $sale->load('details');

            if ($sale->status !== 'dibatalkan') {
                $productIds = $sale->details->pluck('product_id')->all();
                $products = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($sale->details as $detail) {
                    $products->get($detail->product_id)?->increment('stok', $detail->qty);
                }
            }

            $sale->delete();
        });

        return redirect()
            ->route('sales.index')
            ->with('success', "Transaksi {$invoice} berhasil dibatalkan dan dihapus.");
    }

    public function invoicePdf(Sale $sale): Response
    {
        $sale->load(['user', 'customer', 'details.product']);

        $pdf = Pdf::loadView('pdf.invoice', compact('sale'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("invoice-{$sale->no_invoice}.pdf");
    }

    private function generateInvoiceNumber(Carbon $date): string
    {
        $prefix = 'INV-' . $date->format('Ymd') . '-';
        $latest = Sale::where('no_invoice', 'like', $prefix . '%')
            ->orderByDesc('no_invoice')
            ->value('no_invoice');

        $nextSequence = $latest ? ((int) substr($latest, -4)) + 1 : 1;

        return $prefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
