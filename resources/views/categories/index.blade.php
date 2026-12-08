<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Master Data</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Kategori Produk</h1>
            </div>

            @can('kategori.create')
                <a href="{{ route('categories.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                    + Tambah Kategori
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5 mb-6">
        <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari kategori..."
                class="flex-1 min-w-[220px] rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
            <button type="submit" class="px-5 py-2 rounded-full bg-[#1D1D1F] text-white text-xs font-medium">Cari</button>
            @if ($search)
                <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                    <th class="py-3.5 px-6">Nama Kategori</th>
                    <th class="py-3.5 px-6">Deskripsi</th>
                    <th class="py-3.5 px-6 text-center">Jumlah SKU</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E5EA]">
                @forelse ($categories as $category)
                    <tr class="hover:bg-[#F5F5F7]/50">
                        <td class="py-4 px-6 font-medium text-[#1D1D1F]">{{ $category->nama }}</td>
                        <td class="py-4 px-6 text-[#515154]">{{ $category->deskripsi ?: '-' }}</td>
                        <td class="py-4 px-6 text-center tabular-nums">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#F5F5F7] text-xs font-semibold">{{ $category->products_count }}</span>
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap space-x-3">
                            @can('kategori.update')
                                <a href="{{ route('categories.edit', $category) }}" class="text-xs font-medium text-[#0066CC] hover:underline">Edit</a>
                            @endcan
                            @can('kategori.delete')
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Hapus kategori {{ $category->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-sm text-[#6E6E73]">Belum ada kategori terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($categories->hasPages())
            <div class="px-6 py-4 border-t border-[#E5E5EA]">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
