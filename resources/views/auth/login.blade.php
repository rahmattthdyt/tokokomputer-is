<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F]">Masuk ke Sistem</h1>
        <p class="text-sm text-[#6E6E73] mt-1">Silahkan masukkan user dan password anda</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{
        fill(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
        }
    }">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@tokokomputer.test" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-[#D2D2D7] text-[#0066CC] shadow-none focus:ring-[#0066CC]" name="remember">
                <span class="ms-2 text-sm text-[#515154]">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-[#0066CC] hover:text-[#0052A3]" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full">
                Masuk
            </x-primary-button>
        </div>

        <!-- <div class="mt-6 pt-5 border-t border-[#E5E5EA]">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73] mb-3">Akses Cepat Akun Demo (password123)</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" @click="fill('admin@tokokomputer.test')" class="px-3 py-2 text-left rounded-xl border border-[#D2D2D7] bg-[#F5F5F7] hover:border-[#0066CC] transition">
                    <span class="block text-xs font-semibold text-[#1D1D1F]">Admin</span>
                    <span class="block text-[11px] font-mono text-[#6E6E73] truncate">admin@tokokomputer.test</span>
                </button>
                <button type="button" @click="fill('kasir@tokokomputer.test')" class="px-3 py-2 text-left rounded-xl border border-[#D2D2D7] bg-[#F5F5F7] hover:border-[#0066CC] transition">
                    <span class="block text-xs font-semibold text-[#1D1D1F]">Kasir</span>
                    <span class="block text-[11px] font-mono text-[#6E6E73] truncate">kasir@tokokomputer.test</span>
                </button>
                <button type="button" @click="fill('gudang@tokokomputer.test')" class="px-3 py-2 text-left rounded-xl border border-[#D2D2D7] bg-[#F5F5F7] hover:border-[#0066CC] transition">
                    <span class="block text-xs font-semibold text-[#1D1D1F]">Gudang</span>
                    <span class="block text-[11px] font-mono text-[#6E6E73] truncate">gudang@tokokomputer.test</span>
                </button>
                <button type="button" @click="fill('owner@tokokomputer.test')" class="px-3 py-2 text-left rounded-xl border border-[#D2D2D7] bg-[#F5F5F7] hover:border-[#0066CC] transition">
                    <span class="block text-xs font-semibold text-[#1D1D1F]">Owner</span>
                    <span class="block text-[11px] font-mono text-[#6E6E73] truncate">owner@tokokomputer.test</span>
                </button>
            </div>
        </div> -->
    </form>
</x-guest-layout>
