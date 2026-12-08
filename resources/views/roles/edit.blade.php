<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F]">Atur Permission Role: {{ $role->name }}</h1>
    </x-slot>

    <div class="max-w-4xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8" x-data="{
        setAll(state) {
            document.querySelectorAll('.perm-checkbox').forEach(el => el.checked = state);
        },
        toggleModule(mod) {
            const boxes = Array.from(document.querySelectorAll(`.perm-checkbox[data-module='${mod}']`));
            const allChecked = boxes.every(el => el.checked);
            boxes.forEach(el => el.checked = !allChecked);
        }
    }">
        <form method="POST" action="{{ route('roles.update', $role) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="max-w-md">
                <x-input-label for="name" value="Nama Role" />
                <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $role->name)" :readonly="$role->name === 'Admin'" required />
                @if ($role->name === 'Admin')
                    <p class="text-xs text-[#6E6E73] mt-1">Role inti Admin mempertahankan akses manajemen user dan role.</p>
                @endif
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            @include('roles._permissions', ['assigned' => $assigned])

            <div class="pt-5 border-t border-[#E5E5EA] flex justify-end gap-3">
                <a href="{{ route('roles.index') }}" class="px-5 py-2.5 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Batal</a>
                <x-primary-button>Simpan Permission</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
