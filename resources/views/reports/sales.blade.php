@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Periode {{ $dari }} s/d {{ $sampai }}</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Laporan Penjualan</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('reports.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] bg-white text-xs font-medium text-[#515154]">
                    &larr; Pusat Laporan
                </a>
                <a href="{{ route('reports.sales.pdf', ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]) }}" target="_blank"
                    class="px-5 py-2 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium">
                    Cetak / Unduh PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#6E6E73]">Jumlah Transaksi</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-1">{{ $totalTransaksi }}</p>
        </div>
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#6E6E73]">Total Unit Terjual</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-1">{{ $totalUnit }}</p>
        </div>
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#6E6E73]">Total Omzet</p>
            <p class="font-display text-2xl font-semibold text-[#0066CC] tabular-nums mt-1">{{ Currency::rupiah($totalOmzet) }}</p>
        </div>
        <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
            <p class="text-xs text-[#6E6E73]">Estimasi Laba Kotor</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-1">{{ Currency::rupiah($estimasiLaba) }}</p>
        </div>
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
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold text-[#0066CC]">
                                <a href="{{ route('sales.show', $sale) }}" class="hover:underline">{{ $sale->no_invoice }}</a>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-[#515154]">{{ $sale->tanggal->format('d M Y H:i') }}</td>
                            <td class="py-3.5 px-4 text-[#1D1D1F]">{{ $sale->customer?->nama ?? 'Pelanggan Umum' }}</td>
                            <td class="py-3.5 px-4 text-xs text-[#515154]">{{ $sale->user?->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 text-center text-xs font-medium">{{ ucfirst($sale->status) }}</td>
                            <td class="py-3.5 px-5 text-right font-semibold tabular-nums">{{ Currency::rupiah($sale->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-[#6E6E73]">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
