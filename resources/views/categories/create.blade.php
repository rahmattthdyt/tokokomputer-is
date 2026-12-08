<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F]">Tambah Kategori Produk</h1>
    </x-slot>

    <div class="max-w-xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="nama" value="Nama Kategori" />
                <x-text-input id="nama" name="nama" type="text" class="mt-1.5 block w-full" :value="old('nama')" required placeholder="Contoh: Motherboard" />
                <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="deskripsi" value="Deskripsi" />
                <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1.5 block w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">{{ old('deskripsi') }}</textarea>
                <x-input-error :messages="$errors->get('deskripsi')" class="mt-1.5" />
            </div>

            <div class="pt-4 border-t border-[#E5E5EA] flex justify-end gap-3">
                <a href="{{ route('categories.index') }}" class="px-5 py-2.5 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Batal</a>
                <x-primary-button>Simpan Kategori</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
