<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $defaultStart = Carbon::now()->startOfMonth()->toDateString();
        $defaultEnd = Carbon::now()->toDateString();
        $categories = Category::orderBy('nama')->get();

        return view('reports.index', compact('defaultStart', 'defaultEnd', 'categories'));
    }

    public function sales(Request $request): View
    {
        $data = $this->buildSalesReportData($request);

        return view('reports.sales', $data);
    }

    public function salesPdf(Request $request): Response
    {
        $data = $this->buildSalesReportData($request);

        $pdf = Pdf::loadView('pdf.sales-report', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-penjualan.pdf');
    }

    public function stock(Request $request): View
    {
        $data = $this->buildStockReportData($request);

        return view('reports.stock', $data);
    }

    public function stockPdf(Request $request): Response
    {
        $data = $this->buildStockReportData($request);

        $pdf = Pdf::loadView('pdf.stock-report', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-stok.pdf');
    }

    private function buildSalesReportData(Request $request): array
    {
        $dari = $request->string('dari')->toString() ?: Carbon::now()->startOfMonth()->toDateString();
        $sampai = $request->string('sampai')->toString() ?: Carbon::now()->toDateString();
        $status = $request->string('status')->toString() ?: 'selesai';

        $sales = Sale::query()
            ->with(['user', 'customer', 'details.product'])
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->latest('tanggal')
            ->get();

        $totalOmzet = $sales->sum('total');
        $totalTransaksi = $sales->count();
        $totalUnit = $sales->sum(fn (Sale $s) => $s->details->sum('qty'));

        $estimasiHpp = $sales->sum(function (Sale $s) {
            return $s->details->sum(fn ($d) => ($d->product?->harga_beli ?? 0) * $d->qty);
        });
        $estimasiLaba = $totalOmzet - $estimasiHpp;

        return compact(
            'sales',
            'dari',
            'sampai',
            'status',
            'totalOmzet',
            'totalTransaksi',
            'totalUnit',
            'estimasiHpp',
            'estimasiLaba'
        );
    }

    private function buildStockReportData(Request $request): array
    {
        $categoryId = $request->integer('category_id');
        $onlyLow = $request->boolean('only_low');

        $products = Product::query()
            ->with('category')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($onlyLow, fn ($q) => $q->lowStock())
            ->orderBy('stok')
            ->orderBy('nama')
            ->get();

        $categories = Category::orderBy('nama')->get();
        $totalSku = $products->count();
        $totalUnit = $products->sum('stok');
        $nilaiModal = $products->sum(fn (Product $p) => $p->stok * $p->harga_beli);
        $nilaiJual = $products->sum(fn (Product $p) => $p->stok * $p->harga_jual);
        $lowStockCount = $products->filter(fn (Product $p) => $p->isLowStock())->count();

        return compact(
            'products',
            'categories',
            'categoryId',
            'onlyLow',
            'totalSku',
            'totalUnit',
            'nilaiModal',
            'nilaiJual',
            'lowStockCount'
        );
    }
}
