<nav x-data="{ open: false }" class="bg-white/95 border-b border-[#D2D2D7] sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <a href="{{ route('dashboard') }}" class="shrink-0 flex items-center gap-2.5 whitespace-nowrap">
                    <x-application-logo class="block h-8 w-8 shrink-0" />
                    <span class="font-display font-semibold tracking-tight text-[#1D1D1F] text-sm sm:text-base whitespace-nowrap">RahmatKomputer</span>
                </a>

                <div class="hidden xl:flex items-center gap-1">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @can('produk.view')
                        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                            Produk
                        </x-nav-link>
                    @endcan

                    @can('kategori.view')
                        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                            Kategori
                        </x-nav-link>
                    @endcan

                    @can('supplier.view')
                        <x-nav-link :href="route('suppliers.index')" :active="request()->routeIs('suppliers.*')">
                            Supplier
                        </x-nav-link>
                    @endcan

                    @can('penjualan.view')
                        <x-nav-link :href="route('sales.index')" :active="request()->routeIs('sales.index', 'sales.show', 'sales.edit')">
                            Penjualan
                        </x-nav-link>
                    @endcan

                    @can('penjualan.create')
                        <x-nav-link :href="route('sales.create')" :active="request()->routeIs('sales.create')">
                            Kasir
                        </x-nav-link>
                    @endcan

                    @can('pembelian.view')
                        <x-nav-link :href="route('purchases.index')" :active="request()->routeIs('purchases.*')">
                            Pembelian
                        </x-nav-link>
                    @endcan

                    @canany(['laporan.penjualan', 'laporan.stok'])
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                            Laporan
                        </x-nav-link>
                    @endcanany

                    @canany(['user.view', 'role.view'])
                        <div class="relative shrink-0" x-data="{ adminOpen: false }">
                            <button @click="adminOpen = !adminOpen" @click.away="adminOpen = false" type="button"
                                class="inline-flex items-center gap-1 whitespace-nowrap px-2.5 py-1.5 rounded-full text-[13px] font-medium transition duration-150 {{ request()->routeIs('users.*', 'roles.*') ? 'bg-[#1D1D1F] text-white' : 'text-[#515154] hover:text-[#1D1D1F] hover:bg-[#F5F5F7]' }}">
                                <span>Akses</span>
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="adminOpen" x-transition class="absolute left-0 mt-2 w-48 rounded-2xl bg-white border border-[#D2D2D7] py-1.5 z-50" style="display: none;">
                                @can('user.view')
                                    <a href="{{ route('users.index') }}" class="block px-4 py-2 text-sm text-[#1D1D1F] hover:bg-[#F5F5F7]">Manajemen User</a>
                                @endcan
                                @can('role.view')
                                    <a href="{{ route('roles.index') }}" class="block px-4 py-2 text-sm text-[#1D1D1F] hover:bg-[#F5F5F7]">Role &amp; Permission</a>
                                @endcan
                            </div>
                        </div>
                    @endcanany
                </div>
            </div>

            <div class="hidden xl:flex xl:items-center xl:gap-2.5 shrink-0">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 whitespace-nowrap px-3 py-1.5 border border-[#D2D2D7] rounded-full text-xs font-medium text-[#1D1D1F] bg-white hover:bg-[#F5F5F7] focus:outline-none transition duration-150">
                            <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            @if (Auth::user()->roles->isNotEmpty())
                                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-[#F5F5F7] text-[#0066CC] border border-[#E5E5EA] shrink-0">
                                    {{ Auth::user()->roles->first()->name }}
                                </span>
                            @endif
                            <svg class="h-3.5 w-3.5 text-[#6E6E73] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-[#E5E5EA]">
                            <p class="text-xs font-medium text-[#1D1D1F] truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-[#6E6E73] truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('home')">
                            Landing Page &amp; Katalog
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>
                        @can('penjualan.view')
                            <x-dropdown-link :href="route('customers.index')">
                                Data Pelanggan
                            </x-dropdown-link>
                        @endcan
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center xl:hidden shrink-0">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-[#515154] hover:text-[#1D1D1F] hover:bg-[#F5F5F7] focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden xl:hidden border-t border-[#E5E5EA] bg-white">
        <div class="p-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
            @can('produk.view')
                <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">Produk</x-responsive-nav-link>
            @endcan
            @can('kategori.view')
                <x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">Kategori</x-responsive-nav-link>
            @endcan
            @can('supplier.view')
                <x-responsive-nav-link :href="route('suppliers.index')" :active="request()->routeIs('suppliers.*')">Supplier</x-responsive-nav-link>
            @endcan
            @can('penjualan.view')
                <x-responsive-nav-link :href="route('sales.index')" :active="request()->routeIs('sales.index', 'sales.show', 'sales.edit')">Penjualan</x-responsive-nav-link>
            @endcan
            @can('penjualan.create')
                <x-responsive-nav-link :href="route('sales.create')" :active="request()->routeIs('sales.create')">Kasir</x-responsive-nav-link>
            @endcan
            @can('pembelian.view')
                <x-responsive-nav-link :href="route('purchases.index')" :active="request()->routeIs('purchases.*')">Pembelian</x-responsive-nav-link>
            @endcan
            @canany(['laporan.penjualan', 'laporan.stok'])
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">Laporan</x-responsive-nav-link>
            @endcanany
            @can('user.view')
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">Manajemen User</x-responsive-nav-link>
            @endcan
            @can('role.view')
                <x-responsive-nav-link :href="route('roles.index')" :active="request()->routeIs('roles.*')">Role &amp; Permission</x-responsive-nav-link>
            @endcan
        </div>

        <div class="pt-3 pb-3 px-4 border-t border-[#E5E5EA]">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <div class="font-medium text-sm text-[#1D1D1F]">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-[#6E6E73]">{{ Auth::user()->email }}</div>
                </div>
                @if (Auth::user()->roles->isNotEmpty())
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-[#F5F5F7] text-[#0066CC]">
                        {{ Auth::user()->roles->first()->name }}
                    </span>
                @endif
            </div>
            <div class="space-y-1">
                <x-responsive-nav-link :href="route('home')">Landing Page &amp; Katalog</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('profile.edit')">Profil Akun</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
