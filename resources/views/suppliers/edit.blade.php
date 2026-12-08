<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F]">Edit Supplier</h1>
    </x-slot>

    <div class="max-w-xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="nama" value="Nama Perusahaan / Distributor" />
                <x-text-input id="nama" name="nama" type="text" class="mt-1.5 block w-full" :value="old('nama', $supplier->nama)" required />
                <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="telepon" value="Nomor Telepon" />
                    <x-text-input id="telepon" name="telepon" type="text" class="mt-1.5 block w-full" :value="old('telepon', $supplier->telepon)" required />
                    <x-input-error :messages="$errors->get('telepon')" class="mt-1.5" />
                </div>
                <div>
                    <x-input-label for="email" value="Email (Opsional)" />
                    <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $supplier->email)" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>
            </div>

            <div>
                <x-input-label for="alamat" value="Alamat Lengkap" />
                <textarea id="alamat" name="alamat" rows="3" class="mt-1.5 block w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">{{ old('alamat', $supplier->alamat) }}</textarea>
                <x-input-error :messages="$errors->get('alamat')" class="mt-1.5" />
            </div>

            <div class="pt-4 border-t border-[#E5E5EA] flex justify-end gap-3">
                <a href="{{ route('suppliers.index') }}" class="px-5 py-2.5 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Batal</a>
                <x-primary-button>Simpan Perubahan</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
