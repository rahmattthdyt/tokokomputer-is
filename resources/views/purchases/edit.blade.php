<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-xs text-[#6E6E73]">{{ $purchase->no_faktur }}</p>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Edit Faktur Pembelian</h1>
        </div>
    </x-slot>

    <div class="max-w-5xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('purchases.update', $purchase) }}">
            @csrf
            @method('PUT')
            @include('purchases._form', ['initialItems' => $initialItems])
        </form>
    </div>
</x-app-layout>
