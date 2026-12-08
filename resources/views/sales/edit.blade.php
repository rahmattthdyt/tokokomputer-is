@php
    use App\Support\Currency;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-xs text-[#6E6E73]">{{ $sale->no_invoice }}</p>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Ubah Status Transaksi</h1>
        </div>
    </x-slot>

    <div class="max-w-xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8">
        <div class="mb-6 pb-5 border-b border-[#E5E5EA] flex justify-between items-center text-sm">
            <span class="text-[#515154]">Total Invoice</span>
            <span class="font-display text-xl font-semibold text-[#1D1D1F] tabular-nums">{{ Currency::rupiah($sale->total) }}</span>
        </div>

        <form method="POST" action="{{ route('sales.update', $sale) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="customer_id" value="Pelanggan" />
                <select id="customer_id" name="customer_id" class="mt-1.5 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    <option value="">Pelanggan Umum</option>
                    @foreach ($customers as $cust)
                        <option value="{{ $cust->id }}" @selected((int) old('customer_id', $sale->customer_id) === $cust->id)>{{ $cust->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="status" value="Status Transaksi" />
                <select id="status" name="status" required class="mt-1.5 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    <option value="selesai" @selected(old('status', $sale->status) === 'selesai')>Selesai</option>
                    <option value="pending" @selected(old('status', $sale->status) === 'pending')>Pending</option>
                    <option value="dibatalkan" @selected(old('status', $sale->status) === 'dibatalkan')>Dibatalkan (Kembalikan Stok)</option>
                </select>
                <p class="text-xs text-[#6E6E73] mt-1">Mengubah status menjadi Dibatalkan otomatis mengembalikan stok produk ke gudang.</p>
            </div>

            <div>
                <x-input-label for="bayar" value="Nominal Dibayar (Rp)" />
                <x-text-input id="bayar" name="bayar" type="number" min="0" step="100" class="mt-1.5 block w-full font-mono tabular-nums" :value="old('bayar', (int) $sale->bayar)" required />
            </div>

            <div class="pt-4 border-t border-[#E5E5EA] flex justify-end gap-3">
                <a href="{{ route('sales.show', $sale) }}" class="px-5 py-2.5 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Batal</a>
                <x-primary-button>Simpan Status</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
