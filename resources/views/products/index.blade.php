@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Inventori Perangkat</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Manajemen Produk</h1>
            </div>

            @can('produk.create')
                <a href="{{ route('products.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                    + Tambah Produk
                </a>
            @endcan
        </div>
    </x-slot>

    {{-- Filter & Pencarian --}}
    <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5 mb-6">
        <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-5">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama produk, SKU, atau merek..."
                    class="w-full rounded-xl border-[#D2D2D7] text-sm text-[#1D1D1F] placeholder-[#6E6E73] focus:border-[#0066CC] focus:ring-[#0066CC]">
            </div>

            <div class="md:col-span-3">
                <select name="category_id" class="w-full rounded-xl border-[#D2D2D7] text-sm text-[#1D1D1F] focus:border-[#0066CC] focus:ring-[#0066CC]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-[#515154] cursor-pointer">
                    <input type="checkbox" name="stok_menipis" value="1" @checked($lowStockOnly) class="rounded border-[#D2D2D7] text-[#B45309] focus:ring-[#B45309]">
                    <span>Stok menipis ({{ $lowStockCount }})</span>
                </label>
            </div>

            <div class="md:col-span-2 flex items-center justify-end gap-2">
                <button type="submit" class="px-4 py-2 rounded-full bg-[#1D1D1F] hover:bg-[#3A3A3C] text-white text-xs font-medium transition">
                    Filter
                </button>
                @if ($search || $categoryId || $lowStockOnly)
                    <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154] hover:bg-[#F5F5F7]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Produk --}}
    <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3.5 px-5">Produk</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Harga Beli</th>
                        <th class="py-3.5 px-4 text-right">Harga Jual</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @forelse ($products as $product)
                        <tr class="hover:bg-[#F5F5F7]/50 transition">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3.5">
                                    <div class="h-12 w-12 rounded-xl bg-[#F5F5F7] border border-[#E5E5EA] flex items-center justify-center shrink-0 overflow-hidden p-1">
                                        @if ($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->nama }}" class="h-full w-full object-contain">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('products.show', $product) }}" class="font-medium text-[#1D1D1F] hover:text-[#0066CC] transition block truncate">
                                            {{ $product->nama }}
                                        </a>
                                        <p class="font-mono text-xs text-[#6E6E73]">{{ $product->kode_sku }} · {{ $product->merk }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-[#515154]">{{ $product->category?->nama ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-right font-mono text-xs text-[#515154] tabular-nums">
                                {{ Currency::rupiah($product->harga_beli) }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold text-[#1D1D1F] tabular-nums">
                                {{ Currency::rupiah($product->harga_jual) }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold tabular-nums {{ $product->isLowStock() ? 'bg-[#FEF3C7] text-[#92400E]' : 'bg-[#F5F5F7] text-[#1D1D1F]' }}">
                                    {{ $product->stok }} unit
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('products.show', $product) }}" class="text-xs font-medium text-[#515154] hover:text-[#1D1D1F]">Detail</a>
                                @can('produk.update')
                                    <a href="{{ route('products.edit', $product) }}" class="text-xs font-medium text-[#0066CC] hover:underline">Edit</a>
                                @endcan
                                @can('produk.delete')
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk {{ $product->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-[#6E6E73]">
                                Belum ada produk sesuai kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="px-5 py-4 border-t border-[#E5E5EA]">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
