@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Pengadaan Gudang</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Pembelian (Barang Masuk)</h1>
            </div>

            @can('pembelian.create')
                <a href="{{ route('purchases.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                    + Input Pembelian
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5 mb-6">
        <form method="GET" action="{{ route('purchases.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-3">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari no. faktur..."
                    class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
            </div>
            <div class="md:col-span-3">
                <select name="supplier_id" class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    <option value="">Semua Supplier</option>
                    @foreach ($suppliers as $sup)
                        <option value="{{ $sup->id }}" @selected($supplierId === $sup->id)>{{ $sup->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <input type="date" name="dari" value="{{ $dari }}" class="w-full rounded-xl border-[#D2D2D7] text-sm">
            </div>
            <div class="md:col-span-2">
                <input type="date" name="sampai" value="{{ $sampai }}" class="w-full rounded-xl border-[#D2D2D7] text-sm">
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <button type="submit" class="px-5 py-2 rounded-full bg-[#1D1D1F] text-white text-xs font-medium">Filter</button>
                @if ($search || $supplierId || $dari || $sampai)
                    <a href="{{ route('purchases.index') }}" class="px-3.5 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3.5 px-5">No. Faktur</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Supplier</th>
                        <th class="py-3.5 px-4">Dicatat Oleh</th>
                        <th class="py-3.5 px-4 text-center">Jenis Item</th>
                        <th class="py-3.5 px-4 text-right">Total</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @forelse ($purchases as $purchase)
                        <tr class="hover:bg-[#F5F5F7]/50">
                            <td class="py-4 px-5 font-mono text-xs font-semibold">
                                <a href="{{ route('purchases.show', $purchase) }}" class="text-[#0066CC] hover:underline">{{ $purchase->no_faktur }}</a>
                            </td>
                            <td class="py-4 px-4 text-xs text-[#515154]">{{ $purchase->tanggal->format('d M Y') }}</td>
                            <td class="py-4 px-4 font-medium text-[#1D1D1F]">{{ $purchase->supplier?->nama ?? '-' }}</td>
                            <td class="py-4 px-4 text-xs text-[#515154]">{{ $purchase->user?->name ?? '-' }}</td>
                            <td class="py-4 px-4 text-center tabular-nums">{{ $purchase->details_count }}</td>
                            <td class="py-4 px-4 text-right font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($purchase->total) }}</td>
                            <td class="py-4 px-5 text-right whitespace-nowrap space-x-2.5">
                                <a href="{{ route('purchases.show', $purchase) }}" class="text-xs font-medium text-[#1D1D1F] hover:text-[#0066CC]">Detail</a>
                                @can('pembelian.update')
                                    <a href="{{ route('purchases.edit', $purchase) }}" class="text-xs font-medium text-[#0066CC] hover:underline">Edit</a>
                                @endcan
                                @can('pembelian.delete')
                                    <form method="POST" action="{{ route('purchases.destroy', $purchase) }}" class="inline" onsubmit="return confirm('Hapus faktur {{ $purchase->no_faktur }}? Stok akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-sm text-[#6E6E73]">Belum ada riwayat pembelian barang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($purchases->hasPages())
            <div class="px-5 py-4 border-t border-[#E5E5EA]">{{ $purchases->links() }}</div>
        @endif
    </div>
</x-app-layout>
