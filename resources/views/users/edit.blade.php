<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F]">Edit User &amp; Ganti Role</h1>
    </x-slot>

    <div class="max-w-xl bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8">
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nama Lengkap" />
                <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $user->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="email" value="Alamat Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $user->email)" required />
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="role" value="Role Akses" />
                <select id="role" name="role" required class="mt-1.5 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" @selected(old('role', $currentRole) === $role->name)>{{ $role->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="password" value="Kata Sandi Baru (Kosongkan jika tidak diubah)" />
                <x-text-input id="password" name="password" type="password" class="mt-1.5 block w-full" />
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi Baru" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1.5 block w-full" />
            </div>

            <div class="pt-4 border-t border-[#E5E5EA] flex justify-end gap-3">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Batal</a>
                <x-primary-button>Simpan Perubahan</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
