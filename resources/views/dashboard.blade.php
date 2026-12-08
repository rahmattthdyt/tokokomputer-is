@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Ringkasan Operasional</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">
                    Dashboard RahmatKomputer
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @can('penjualan.create')
                    <a href="{{ route('sales.create') }}" class="inline-flex items-center px-4 py-2 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                        + Transaksi Kasir
                    </a>
                @endcan
                @can('pembelian.create')
                    <a href="{{ route('purchases.create') }}" class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-[#D2D2D7] hover:bg-[#F5F5F7] text-[#1D1D1F] text-xs font-medium transition">
                        + Barang Masuk
                    </a>
                @endcan
                @canany(['laporan.penjualan', 'laporan.stok'])
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-[#D2D2D7] hover:bg-[#F5F5F7] text-[#1D1D1F] text-xs font-medium transition">
                        Laporan PDF
                    </a>
                @endcanany
            </div>
        </div>
    </x-slot>

    @if (Auth::user()->roles->isEmpty())
        <div class="mb-6 rounded-3xl border border-[#B45309]/40 bg-[#FEF3C7] p-6 text-sm text-[#92400E]">
            <p class="font-semibold">Akun Anda belum memiliki role aktif.</p>
            <p class="mt-1">Hubungi Administrator untuk menetapkan role (Admin, Kasir, Gudang, atau Owner) melalui menu Manajemen User.</p>
        </div>
    @endif

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6">
            <p class="text-xs font-medium text-[#6E6E73]">Penjualan Hari Ini</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-2">
                {{ Currency::rupiah($todayRevenue) }}
            </p>
            <p class="text-xs text-[#515154] mt-2 tabular-nums">
                {{ $todayTransactions }} transaksi hari ini
            </p>
        </div>

        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6">
            <p class="text-xs font-medium text-[#6E6E73]">Omzet Bulan Ini</p>
            <p class="font-display text-2xl font-semibold text-[#0066CC] tabular-nums mt-2">
                {{ Currency::rupiah($monthRevenue) }}
            </p>
            <p class="text-xs text-[#515154] mt-2 tabular-nums">
                {{ $monthTransactions }} invoice selesai/pending
            </p>
        </div>

        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6">
            <p class="text-xs font-medium text-[#6E6E73]">Total Inventori Aktif</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-2">
                {{ number_format($totalStockUnits, 0, ',', '.') }} Unit
            </p>
            <p class="text-xs text-[#515154] mt-2 tabular-nums">
                {{ $totalProducts }} SKU di {{ $totalCategories }} kategori
            </p>
        </div>

        <div class="bg-white border {{ $lowStockCount > 0 ? 'border-[#B45309]/50' : 'border-[#D2D2D7]' }} rounded-3xl p-6">
            <p class="text-xs font-medium {{ $lowStockCount > 0 ? 'text-[#B45309]' : 'text-[#6E6E73]' }}">Peringatan Stok Menipis</p>
            <p class="font-display text-2xl font-semibold {{ $lowStockCount > 0 ? 'text-[#B45309]' : 'text-[#1D1D1F]' }} tabular-nums mt-2">
                {{ $lowStockCount }} SKU
            </p>
            <p class="text-xs text-[#515154] mt-2">
                @can('produk.view')
                    <a href="{{ route('products.index', ['stok_menipis' => 1]) }}" class="text-[#0066CC] hover:underline font-medium">
                        Lihat daftar stok kritis &rsaquo;
                    </a>
                @else
                    Di bawah atau sama dengan batas minimum
                @endcan
            </p>
        </div>
    </div>

    {{-- Chart 14 Hari + Daftar Stok Menipis --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <div class="lg:col-span-7 bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-7" x-data="{ hovered: null }">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                <div>
                    <h2 class="font-display text-lg font-semibold text-[#1D1D1F]">Grafik Penjualan &amp; Pembelian (14 Hari)</h2>
                    <p class="text-xs text-[#6E6E73] mt-0.5">Perbandingan nilai transaksi penjualan keluar dan pengadaan masuk.</p>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="inline-flex items-center gap-1.5 text-[#1D1D1F]">
                        <span class="h-2.5 w-2.5 rounded-sm bg-[#0066CC]"></span>
                        Penjualan
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[#515154]">
                        <span class="h-2.5 w-2.5 rounded-sm bg-[#1D1D1F]"></span>
                        Pembelian
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-14 gap-1.5 sm:gap-2 items-end h-56 pt-6 pb-2 border-b border-[#E5E5EA]" style="grid-template-columns: repeat(14, minmax(0, 1fr));">
                @foreach ($chartSeries as $index => $point)
                    @php
                        $saleHeight = $point['sales'] > 0 ? max(8, round(($point['sales'] / $chartMax) * 100)) : 2;
                        $purchaseHeight = $point['purchases'] > 0 ? max(8, round(($point['purchases'] / $chartMax) * 100)) : 2;
                    @endphp
                    <div
                        class="relative h-full flex flex-col justify-end items-center group cursor-pointer"
                        @mouseenter="hovered = {{ $index }}"
                        @mouseleave="hovered = null"
                    >
                        <div class="w-full flex items-end justify-center gap-0.5 h-full">
                            <div
                                class="w-1/2 rounded-t transition-all {{ $point['sales'] > 0 ? 'bg-[#0066CC]' : 'bg-[#E5E5EA]' }}"
                                style="height: {{ $saleHeight }}%;"
                                title="Penjualan {{ $point['label'] }}: {{ Currency::rupiah($point['sales']) }}"
                            ></div>
                            <div
                                class="w-1/2 rounded-t transition-all {{ $point['purchases'] > 0 ? 'bg-[#1D1D1F]' : 'bg-[#F5F5F7]' }}"
                                style="height: {{ $purchaseHeight }}%;"
                                title="Pembelian {{ $point['label'] }}: {{ Currency::rupiah($point['purchases']) }}"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-between text-[10px] font-mono text-[#6E6E73] mt-2">
                <span>{{ $chartSeries->first()['label'] ?? '' }}</span>
                <span>{{ $chartSeries->get(6)['label'] ?? '' }}</span>
                <span>{{ $chartSeries->last()['label'] ?? '' }}</span>
            </div>

            <div class="mt-5 pt-4 border-t border-[#E5E5EA] grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[#6E6E73]">Total Pembelian Bulan Ini</span>
                    <span class="font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($monthPurchases) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#6E6E73]">Valuasi Stok Gudang (Modal)</span>
                    <span class="font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($inventoryValuation) }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-7 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-[#1D1D1F]">Daftar Stok Menipis</h2>
                        <p class="text-xs text-[#6E6E73] mt-0.5">Produk dengan stok &le; batas minimum</p>
                    </div>
                    @can('produk.view')
                        <a href="{{ route('products.index', ['stok_menipis' => 1]) }}" class="text-xs font-medium text-[#0066CC] hover:underline">
                            Semua
                        </a>
                    @endcan
                </div>

                @if ($lowStockProducts->isEmpty())
                    <div class="rounded-2xl bg-[#F5F5F7] p-6 text-center text-sm text-[#515154]">
                        Seluruh stok produk masih berada di atas batas minimum.
                    </div>
                @else
                    <div class="divide-y divide-[#E5E5EA]">
                        @foreach ($lowStockProducts as $item)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-[#1D1D1F] truncate">{{ $item->nama }}</p>
                                    <p class="text-xs font-mono text-[#6E6E73]">{{ $item->kode_sku }} · {{ $item->category?->nama }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-xs font-semibold tabular-nums">
                                        {{ $item->stok }} / min {{ $item->stok_minimum }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @can('pembelian.create')
                <div class="mt-5 pt-4 border-t border-[#E5E5EA]">
                    <a href="{{ route('purchases.create') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 rounded-full bg-[#F5F5F7] hover:bg-[#E5E5EA] text-xs font-medium text-[#1D1D1F] transition">
                        Buat Faktur Restok ke Supplier
                    </a>
                </div>
            @endcan
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @can('penjualan.view')
            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-7">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-display text-lg font-semibold text-[#1D1D1F]">Penjualan Terbaru</h2>
                    <a href="{{ route('sales.index') }}" class="text-xs font-medium text-[#0066CC] hover:underline">Lihat Riwayat</a>
                </div>

                @if ($recentSales->isEmpty())
                    <p class="text-sm text-[#6E6E73]">Belum ada transaksi penjualan.</p>
                @else
                    <div class="divide-y divide-[#E5E5EA]">
                        @foreach ($recentSales as $sale)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <a href="{{ route('sales.show', $sale) }}" class="font-mono text-xs font-semibold text-[#0066CC] hover:underline">
                                        {{ $sale->no_invoice }}
                                    </a>
                                    <p class="text-xs text-[#515154] truncate mt-0.5">
                                        {{ $sale->customer?->nama ?? 'Pelanggan Umum' }} · {{ $sale->tanggal->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-sm font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($sale->total) }}</p>
                                    <span class="text-[11px] font-medium {{ $sale->status === 'dibatalkan' ? 'text-[#B45309]' : 'text-[#515154]' }}">
                                        {{ ucfirst($sale->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endcan

        @can('pembelian.view')
            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-7">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-display text-lg font-semibold text-[#1D1D1F]">Pembelian Terbaru</h2>
                    <a href="{{ route('purchases.index') }}" class="text-xs font-medium text-[#0066CC] hover:underline">Lihat Riwayat</a>
                </div>

                @if ($recentPurchases->isEmpty())
                    <p class="text-sm text-[#6E6E73]">Belum ada catatan pembelian supplier.</p>
                @else
                    <div class="divide-y divide-[#E5E5EA]">
                        @foreach ($recentPurchases as $purchase)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <a href="{{ route('purchases.show', $purchase) }}" class="font-mono text-xs font-semibold text-[#0066CC] hover:underline">
                                        {{ $purchase->no_faktur }}
                                    </a>
                                    <p class="text-xs text-[#515154] truncate mt-0.5">
                                        {{ $purchase->supplier?->nama ?? '-' }} · {{ $purchase->tanggal->format('d M Y') }}
                                    </p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-sm font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($purchase->total) }}</p>
                                    <span class="text-[11px] text-[#6E6E73]">{{ $purchase->user?->name }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endcan
    </div>
</x-app-layout>
