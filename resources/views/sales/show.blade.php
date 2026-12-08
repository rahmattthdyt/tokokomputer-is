@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-mono text-xs text-[#6E6E73]">{{ $sale->no_invoice }}</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Detail Invoice Penjualan</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('sales.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] bg-white text-xs font-medium text-[#515154] hover:bg-[#F5F5F7]">
                    &larr; Riwayat
                </a>
                @can('penjualan.update')
                    <a href="{{ route('sales.edit', $sale) }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] bg-white text-xs font-medium text-[#1D1D1F] hover:bg-[#F5F5F7]">
                        Ubah Status
                    </a>
                @endcan
                <a href="{{ route('sales.invoice', $sale) }}" target="_blank" class="px-5 py-2 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium">
                    Cetak Invoice PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-10">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6 pb-8 border-b border-[#E5E5EA]">
            <div>
                <p class="font-display text-xl font-semibold text-[#1D1D1F]">RahmatKomputer</p>
                <p class="text-xs text-[#6E6E73] mt-1">Sistem Informasi &amp; Perangkat Keras Resmi</p>
                <p class="font-mono text-sm font-semibold text-[#0066CC] mt-4">{{ $sale->no_invoice }}</p>
            </div>

            <div class="text-sm sm:text-right space-y-1">
                <p class="text-[#515154]">Tanggal: <strong class="text-[#1D1D1F]">{{ $sale->tanggal->format('d M Y, H:i') }}</strong></p>
                <p class="text-[#515154]">Kasir: <strong class="text-[#1D1D1F]">{{ $sale->user?->name ?? '-' }}</strong></p>
                <p class="text-[#515154]">Pelanggan: <strong class="text-[#1D1D1F]">{{ $sale->customer?->nama ?? 'Pelanggan Umum' }}</strong></p>
                <p class="pt-1">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $sale->status === 'selesai' ? 'bg-[#F5F5F7] text-[#1D1D1F]' : 'bg-[#FEF3C7] text-[#92400E]' }}">
                        Status: {{ ucfirst($sale->status) }}
                    </span>
                </p>
            </div>
        </div>

        <div class="overflow-x-auto my-6">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3">SKU</th>
                        <th class="py-3">Produk</th>
                        <th class="py-3 text-right">Harga Satuan</th>
                        <th class="py-3 text-center">Qty</th>
                        <th class="py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @foreach ($sale->details as $detail)
                        <tr>
                            <td class="py-3.5 font-mono text-xs text-[#6E6E73]">{{ $detail->product?->kode_sku }}</td>
                            <td class="py-3.5 font-medium text-[#1D1D1F]">{{ $detail->product?->nama }}</td>
                            <td class="py-3.5 text-right tabular-nums text-[#515154]">{{ Currency::rupiah($detail->harga) }}</td>
                            <td class="py-3.5 text-center tabular-nums">{{ $detail->qty }}</td>
                            <td class="py-3.5 text-right font-semibold tabular-nums text-[#1D1D1F]">{{ Currency::rupiah($detail->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pt-6 border-t border-[#D2D2D7] flex justify-end">
            <dl class="w-full sm:w-72 space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-[#515154]">Total Tagihan</dt>
                    <dd class="font-display font-semibold text-lg text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($sale->total) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-[#515154]">Dibayar</dt>
                    <dd class="font-medium text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($sale->bayar) }}</dd>
                </div>
                <div class="flex justify-between pt-2 border-t border-[#E5E5EA]">
                    <dt class="text-[#515154]">Kembalian</dt>
                    <dd class="font-semibold text-[#0066CC] tabular-nums">{{ Currency::rupiah($sale->kembalian) }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-app-layout>
