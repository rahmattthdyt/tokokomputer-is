@php
    use App\Support\Currency;
    $margin = $product->harga_jual - $product->harga_beli;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs text-[#6E6E73]">{{ $product->kode_sku }}</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">{{ $product->nama }}</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] bg-white text-xs font-medium text-[#515154] hover:bg-[#F5F5F7]">
                    &larr; Kembali
                </a>
                @can('produk.update')
                    <a href="{{ route('products.edit', $product) }}" class="px-5 py-2 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium">
                        Edit Produk
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-7">
            <div class="bg-[#F5F5F7] rounded-2xl p-8 flex items-center justify-center mb-6">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->nama }}" class="max-h-56 w-auto object-contain">
                @endif
            </div>

            <dl class="space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-[#E5E5EA]">
                    <dt class="text-[#6E6E73]">Kategori</dt>
                    <dd class="font-medium text-[#1D1D1F]">{{ $product->category?->nama ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-[#E5E5EA]">
                    <dt class="text-[#6E6E73]">Merek</dt>
                    <dd class="font-medium text-[#1D1D1F]">{{ $product->merk }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-[#E5E5EA]">
                    <dt class="text-[#6E6E73]">Harga Beli</dt>
                    <dd class="font-mono text-[#515154] tabular-nums">{{ Currency::rupiah($product->harga_beli) }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-[#E5E5EA]">
                    <dt class="text-[#6E6E73]">Harga Jual</dt>
                    <dd class="font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($product->harga_jual) }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-[#E5E5EA]">
                    <dt class="text-[#6E6E73]">Margin / Unit</dt>
                    <dd class="font-medium text-[#0066CC] tabular-nums">{{ Currency::rupiah($margin) }}</dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-[#6E6E73]">Stok / Minimum</dt>
                    <dd class="font-semibold tabular-nums {{ $product->isLowStock() ? 'text-[#B45309]' : 'text-[#1D1D1F]' }}">
                        {{ $product->stok }} / {{ $product->stok_minimum }} unit
                    </dd>
                </div>
            </dl>

            @if ($product->deskripsi)
                <div class="mt-5 pt-4 border-t border-[#E5E5EA]">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73] mb-1.5">Spesifikasi</p>
                    <p class="text-sm text-[#515154] leading-relaxed">{{ $product->deskripsi }}</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6">
                <h2 class="font-display text-lg font-semibold text-[#1D1D1F] mb-4">Riwayat Penjualan Terakhir</h2>
                @if ($recentSales->isEmpty())
                    <p class="text-sm text-[#6E6E73]">Belum ada riwayat penjualan untuk produk ini.</p>
                @else
                    <div class="divide-y divide-[#E5E5EA] text-sm">
                        @foreach ($recentSales as $detail)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-mono text-xs font-semibold text-[#0066CC]">{{ $detail->sale?->no_invoice }}</p>
                                    <p class="text-xs text-[#6E6E73]">{{ $detail->sale?->customer?->nama ?? 'Pelanggan Umum' }}</p>
                                </div>
                                <div class="text-right tabular-nums">
                                    <p class="font-medium text-[#1D1D1F]">{{ $detail->qty }} unit</p>
                                    <p class="text-xs text-[#515154]">{{ Currency::rupiah($detail->subtotal) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6">
                <h2 class="font-display text-lg font-semibold text-[#1D1D1F] mb-4">Riwayat Barang Masuk (Pembelian)</h2>
                @if ($recentPurchases->isEmpty())
                    <p class="text-sm text-[#6E6E73]">Belum ada riwayat pembelian untuk produk ini.</p>
                @else
                    <div class="divide-y divide-[#E5E5EA] text-sm">
                        @foreach ($recentPurchases as $detail)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-mono text-xs font-semibold text-[#1D1D1F]">{{ $detail->purchase?->no_faktur }}</p>
                                    <p class="text-xs text-[#6E6E73]">{{ $detail->purchase?->supplier?->nama }}</p>
                                </div>
                                <div class="text-right tabular-nums">
                                    <p class="font-medium text-[#1D1D1F]">+{{ $detail->qty }} unit</p>
                                    <p class="text-xs text-[#515154]">{{ Currency::rupiah($detail->harga_beli) }} / unit</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
