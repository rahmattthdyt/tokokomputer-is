@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Inventori RahmatKomputer</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Laporan Stok Produk</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('reports.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] bg-white text-xs font-medium text-[#515154]">
                    &larr; Pusat Laporan
                </a>
                <a href="{{ route('reports.stock.pdf', ['category_id' => $categoryId, 'only_low' => $onlyLow ? 1 : 0]) }}" target="_blank"
                    class="px-5 py-2 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium">
                    Cetak / Unduh PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#6E6E73]">Total SKU</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-1">{{ $totalSku }}</p>
        </div>
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#6E6E73]">Total Unit Tersedia</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-1">{{ number_format($totalUnit, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#6E6E73]">Valuasi Modal Gudang</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-1">{{ Currency::rupiah($nilaiModal) }}</p>
        </div>
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#B45309]">Stok Menipis</p>
            <p class="font-display text-2xl font-semibold text-[#B45309] tabular-nums mt-1">{{ $lowStockCount }} SKU</p>
        </div>
    </div>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3.5 px-5">SKU</th>
                        <th class="py-3.5 px-4">Nama Produk</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Harga Beli</th>
                        <th class="py-3.5 px-4 text-right">Harga Jual</th>
                        <th class="py-3.5 px-4 text-center">Stok / Min</th>
                        <th class="py-3.5 px-5 text-right">Nilai Modal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @forelse ($products as $product)
                        <tr>
                            <td class="py-3.5 px-5 font-mono text-xs text-[#6E6E73]">{{ $product->kode_sku }}</td>
                            <td class="py-3.5 px-4 font-medium text-[#1D1D1F]">{{ $product->nama }}</td>
                            <td class="py-3.5 px-4 text-xs text-[#515154]">{{ $product->category?->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-right font-mono text-xs tabular-nums">{{ Currency::rupiah($product->harga_beli) }}</td>
                            <td class="py-3.5 px-4 text-right font-mono text-xs tabular-nums">{{ Currency::rupiah($product->harga_jual) }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold tabular-nums {{ $product->isLowStock() ? 'bg-[#FEF3C7] text-[#92400E]' : 'bg-[#F5F5F7] text-[#1D1D1F]' }}">
                                    {{ $product->stok }} / {{ $product->stok_minimum }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right font-semibold tabular-nums">{{ Currency::rupiah($product->stok * $product->harga_beli) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-sm text-[#6E6E73]">Tidak ada produk sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
