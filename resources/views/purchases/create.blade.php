<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Pengadaan Gudang</p>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Input Pembelian (Barang Masuk)</h1>
        </div>
    </x-slot>

    <div class="max-w-5xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('purchases.store') }}">
            @csrf
            @include('purchases._form')
        </form>
    </div>
</x-app-layout>
