@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs text-[#6E6E73]">{{ $purchase->no_faktur }}</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Detail Pembelian Barang Masuk</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('purchases.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] bg-white text-xs font-medium text-[#515154]">
                    &larr; Riwayat
                </a>
                @can('pembelian.update')
                    <a href="{{ route('purchases.edit', $purchase) }}" class="px-5 py-2 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium">
                        Edit Faktur
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-[#E5E5EA] text-sm">
            <div>
                <p class="text-xs text-[#6E6E73]">Supplier</p>
                <p class="font-display text-lg font-semibold text-[#1D1D1F] mt-0.5">{{ $purchase->supplier?->nama ?? '-' }}</p>
                <p class="text-xs text-[#515154] mt-1">{{ $purchase->supplier?->telepon }} · {{ $purchase->supplier?->alamat }}</p>
            </div>
            <div class="sm:text-right space-y-1">
                <p class="text-[#515154]">No. Faktur: <strong class="font-mono text-[#1D1D1F]">{{ $purchase->no_faktur }}</strong></p>
                <p class="text-[#515154]">Tanggal: <strong class="text-[#1D1D1F]">{{ $purchase->tanggal->format('d M Y') }}</strong></p>
                <p class="text-[#515154]">Petugas: <strong class="text-[#1D1D1F]">{{ $purchase->user?->name ?? '-' }}</strong></p>
            </div>
        </div>

        @if ($purchase->catatan)
            <div class="my-4 px-4 py-3 rounded-2xl bg-[#F5F5F7] text-xs text-[#515154]">
                Catatan: {{ $purchase->catatan }}
            </div>
        @endif

        <div class="overflow-x-auto my-6">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3">SKU</th>
                        <th class="py-3">Produk</th>
                        <th class="py-3 text-right">Harga Beli</th>
                        <th class="py-3 text-center">Qty Masuk</th>
                        <th class="py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @foreach ($purchase->details as $detail)
                        <tr>
                            <td class="py-3.5 font-mono text-xs text-[#6E6E73]">{{ $detail->product?->kode_sku }}</td>
                            <td class="py-3.5 font-medium text-[#1D1D1F]">{{ $detail->product?->nama }}</td>
                            <td class="py-3.5 text-right tabular-nums text-[#515154]">{{ Currency::rupiah($detail->harga_beli) }}</td>
                            <td class="py-3.5 text-center tabular-nums font-medium text-[#0066CC]">+{{ $detail->qty }}</td>
                            <td class="py-3.5 text-right font-semibold tabular-nums text-[#1D1D1F]">{{ Currency::rupiah($detail->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pt-6 border-t border-[#D2D2D7] flex justify-end">
            <div class="text-right">
                <p class="text-xs text-[#6E6E73]">Total Pembelian</p>
                <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums mt-0.5">{{ Currency::rupiah($purchase->total) }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
