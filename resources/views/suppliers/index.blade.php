<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Mitra Pengadaan</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Manajemen Supplier</h1>
            </div>

            @can('supplier.create')
                <a href="{{ route('suppliers.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                    + Tambah Supplier
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5 mb-6">
        <form method="GET" action="{{ route('suppliers.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama supplier, telepon, atau email..."
                class="flex-1 min-w-[220px] rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
            <button type="submit" class="px-5 py-2 rounded-full bg-[#1D1D1F] text-white text-xs font-medium">Cari</button>
            @if ($search)
                <a href="{{ route('suppliers.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3.5 px-6">Nama Supplier</th>
                        <th class="py-3.5 px-6">Kontak</th>
                        <th class="py-3.5 px-6">Alamat</th>
                        <th class="py-3.5 px-6 text-center">Faktur</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @forelse ($suppliers as $supplier)
                        <tr class="hover:bg-[#F5F5F7]/50">
                            <td class="py-4 px-6 font-medium text-[#1D1D1F]">{{ $supplier->nama }}</td>
                            <td class="py-4 px-6">
                                <p class="font-mono text-xs text-[#1D1D1F]">{{ $supplier->telepon }}</p>
                                <p class="text-xs text-[#6E6E73]">{{ $supplier->email ?: '-' }}</p>
                            </td>
                            <td class="py-4 px-6 text-[#515154] max-w-xs">{{ $supplier->alamat ?: '-' }}</td>
                            <td class="py-4 px-6 text-center tabular-nums">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#F5F5F7] text-xs font-semibold">{{ $supplier->purchases_count }}</span>
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap space-x-3">
                                @can('supplier.update')
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="text-xs font-medium text-[#0066CC] hover:underline">Edit</a>
                                @endcan
                                @can('supplier.delete')
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline" onsubmit="return confirm('Hapus supplier {{ $supplier->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-[#6E6E73]">Belum ada supplier terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($suppliers->hasPages())
            <div class="px-6 py-4 border-t border-[#E5E5EA]">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
