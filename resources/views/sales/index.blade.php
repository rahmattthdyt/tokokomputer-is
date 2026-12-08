@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Transaksi Keluar</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Riwayat Penjualan</h1>
            </div>

            @can('penjualan.create')
                <a href="{{ route('sales.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                    + Transaksi Kasir Baru
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5 mb-6">
        <form method="GET" action="{{ route('sales.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-4">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari no. invoice atau pelanggan..."
                    class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
            </div>
            <div class="md:col-span-2">
                <select name="status" class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    <option value="">Semua Status</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    <option value="pending" @selected($status === 'pending')>Pending</option>
                    <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <input type="date" name="dari" value="{{ $dari }}" class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]" title="Dari tanggal">
            </div>
            <div class="md:col-span-2">
                <input type="date" name="sampai" value="{{ $sampai }}" class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]" title="Sampai tanggal">
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <button type="submit" class="px-5 py-2 rounded-full bg-[#1D1D1F] text-white text-xs font-medium">Filter</button>
                @if ($search || $status || $dari || $sampai)
                    <a href="{{ route('sales.index') }}" class="px-3.5 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3.5 px-5">No. Invoice</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Kasir</th>
                        <th class="py-3.5 px-4 text-right">Total</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-[#F5F5F7]/50">
                            <td class="py-4 px-5 font-mono text-xs font-semibold">
                                <a href="{{ route('sales.show', $sale) }}" class="text-[#0066CC] hover:underline">{{ $sale->no_invoice }}</a>
                            </td>
                            <td class="py-4 px-4 text-xs text-[#515154] whitespace-nowrap">{{ $sale->tanggal->format('d M Y H:i') }}</td>
                            <td class="py-4 px-4 text-[#1D1D1F]">{{ $sale->customer?->nama ?? 'Pelanggan Umum' }}</td>
                            <td class="py-4 px-4 text-xs text-[#515154]">{{ $sale->user?->name ?? '-' }}</td>
                            <td class="py-4 px-4 text-right font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($sale->total) }}</td>
                            <td class="py-4 px-4 text-center">
                                @if ($sale->status === 'selesai')
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#F5F5F7] text-[#1D1D1F] text-xs font-semibold">Selesai</span>
                                @elseif ($sale->status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#92400E] text-xs font-semibold">Pending</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full border border-[#D2D2D7] text-[#6E6E73] text-xs font-semibold">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap space-x-2.5">
                                <a href="{{ route('sales.show', $sale) }}" class="text-xs font-medium text-[#1D1D1F] hover:text-[#0066CC]">Invoice</a>
                                <a href="{{ route('sales.invoice', $sale) }}" target="_blank" class="text-xs font-medium text-[#0066CC] hover:underline">PDF</a>
                                @can('penjualan.update')
                                    <a href="{{ route('sales.edit', $sale) }}" class="text-xs font-medium text-[#515154] hover:text-[#1D1D1F]">Status</a>
                                @endcan
                                @can('penjualan.delete')
                                    <form method="POST" action="{{ route('sales.destroy', $sale) }}" class="inline" onsubmit="return confirm('Batalkan dan hapus transaksi {{ $sale->no_invoice }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-sm text-[#6E6E73]">Belum ada transaksi penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sales->hasPages())
            <div class="px-5 py-4 border-t border-[#E5E5EA]">{{ $sales->links() }}</div>
        @endif
    </div>
</x-app-layout>
