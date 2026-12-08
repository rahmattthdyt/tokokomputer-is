@php
    use App\Support\Currency;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RahmatKomputer — Sistem Informasi & Katalog Perangkat Keras</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-[#1D1D1F]">
    {{-- Navigasi Minimalis --}}
    <header class="sticky top-0 z-40 bg-white/95 border-b border-[#D2D2D7]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 shrink-0">
                <x-application-logo class="h-7 w-7" />
                <span class="font-display font-semibold text-sm sm:text-base tracking-tight text-[#1D1D1F]">RahmatKomputer</span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-xs font-medium text-[#515154]">
                <a href="#sorotan" class="hover:text-[#1D1D1F] transition">Sorotan Perangkat</a>
                <a href="#katalog" class="hover:text-[#1D1D1F] transition">Katalog Stok</a>
                <a href="#arsitektur" class="hover:text-[#1D1D1F] transition">Alur Kerja</a>
                <a href="#hak-akses" class="hover:text-[#1D1D1F] transition">Peran &amp; RBAC</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                        Masuk Sistem
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Section 1: Centered Editorial Hero + Telemetry Data Nyata --}}
    <section class="bg-white pt-16 pb-20 sm:pt-24 sm:pb-28 border-b border-[#E5E5EA]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#6E6E73] mb-4">
                Sistem Informasi Toko Komputer
            </p>
            <h1 class="font-display text-4xl sm:text-5xl lg:text-[56px] font-semibold tracking-[-0.03em] leading-[1.08] text-[#1D1D1F] max-w-4xl mx-auto">
                Kendali stok, transaksi kasir, dan pengadaan perangkat keras dalam satu sistem.
            </h1>
            <p class="mt-6 text-base sm:text-lg text-[#515154] max-w-2xl mx-auto leading-relaxed">
                Catat SKU komponen PC, proses penjualan dengan invoice PDF otomatis, pantau pembelian supplier, dan batasi akses empat peran pengguna secara tepat.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-7 py-3 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-sm font-medium transition">
                        Masuk ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center px-7 py-3 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-sm font-medium transition">
                        Masuk ke Sistem
                    </a>
                @endauth
                <a href="#katalog" class="inline-flex items-center gap-1.5 px-5 py-3 text-sm font-medium text-[#0066CC] hover:text-[#0052A3] transition">
                    <span>Jelajahi Katalog Stok</span>
                    <span aria-hidden="true">&rsaquo;</span>
                </a>
            </div>

            {{-- Telemetry Bar Berbasis Data Nyata Database --}}
            <div class="mt-14 bg-[#F5F5F7] border border-[#D2D2D7] rounded-3xl p-6 sm:p-8 text-left">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-6 border-b border-[#D2D2D7]">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Ringkasan Inventori Langsung</span>
                        <h2 class="font-display text-lg font-semibold text-[#1D1D1F] mt-0.5">Rincian Stok Tersedia</h2>
                    </div>
                    <span class="inline-flex items-center gap-2 text-xs font-mono text-[#515154]">
                        <span class="h-2 w-2 rounded-full bg-[#0066CC]"></span>
                        Laravel 11 · Spatie RBAC · DomPDF
                    </span>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 pt-6">
                    <div>
                        <p class="text-xs font-medium text-[#6E6E73]">SKU Terdaftar</p>
                        <p class="font-display text-3xl font-semibold tracking-tight text-[#1D1D1F] tabular-nums mt-1">{{ $stats['sku'] }}</p>
                        <p class="text-xs text-[#515154] mt-1">Komponen &amp; perangkat aktif</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-[#6E6E73]">Total Unit Stok</p>
                        <p class="font-display text-3xl font-semibold tracking-tight text-[#1D1D1F] tabular-nums mt-1">{{ number_format($stats['stok'], 0, ',', '.') }}</p>
                        <p class="text-xs text-[#515154] mt-1">Tersedia di rak gudang</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-[#6E6E73]">Transaksi Penjualan</p>
                        <p class="font-display text-3xl font-semibold tracking-tight text-[#1D1D1F] tabular-nums mt-1">{{ $stats['transaksi'] }}</p>
                        <p class="text-xs text-[#515154] mt-1">Invoice tercatat aktif</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-[#6E6E73]">Supplier Terverifikasi</p>
                        <p class="font-display text-3xl font-semibold tracking-tight text-[#1D1D1F] tabular-nums mt-1">{{ $stats['supplier'] }}</p>
                        <p class="text-xs text-[#515154] mt-1">Mitra pengadaan resmi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Dark Asymmetric Hardware Spotlight (5:7 Split) --}}
    @if ($featuredProducts->isNotEmpty())
        <section id="sorotan" class="bg-[#111111] text-[#F5F5F7] py-20 sm:py-24" x-data="{ activeIndex: 0 }">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-12">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#A1A1A6]">Sorotan Perangkat Keras</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-[-0.025em] text-white mt-2">
                        Spesifikasi jelas, harga pasti, stok terpantau.
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    <div class="lg:col-span-5 flex flex-col gap-3">
                        @foreach ($featuredProducts as $idx => $item)
                            <button
                                type="button"
                                @click="activeIndex = {{ $idx }}"
                                :class="activeIndex === {{ $idx }} ? 'bg-[#1D1D1F] border-white/40 text-white' : 'bg-transparent border-white/10 text-[#A1A1A6] hover:border-white/25 hover:text-white'"
                                class="w-full text-left p-5 rounded-2xl border transition"
                            >
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-xs font-mono text-[#A1A1A6]">{{ $item->kode_sku }}</span>
                                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $item->isLowStock() ? 'bg-[#B45309] text-white' : 'bg-white/10 text-[#F5F5F7]' }}">
                                        Stok {{ $item->stok }}
                                    </span>
                                </div>
                                <p class="font-display font-semibold text-base mt-2 text-inherit">{{ $item->nama }}</p>
                                <p class="text-xs text-[#A1A1A6] mt-1">{{ $item->category?->nama }} · {{ $item->merk }}</p>
                            </button>
                        @endforeach
                    </div>

                    <div class="lg:col-span-7">
                        @foreach ($featuredProducts as $idx => $item)
                            <div
                                x-show="activeIndex === {{ $idx }}"
                                class="h-full bg-[#1D1D1F] border border-white/15 rounded-3xl p-6 sm:p-10 flex flex-col justify-between"
                                @if ($idx > 0) style="display: none;" @endif
                            >
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-[#A1A1A6]">
                                            {{ $item->category?->nama ?? 'Perangkat Keras' }}
                                        </span>
                                        <span class="text-xs font-mono text-[#A1A1A6]">{{ $item->kode_sku }}</span>
                                    </div>

                                    <div class="bg-[#F5F5F7] rounded-2xl p-6 flex items-center justify-center mb-8">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->nama }}" class="h-44 w-auto object-contain">
                                        @endif
                                    </div>

                                    <h3 class="font-display text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                                        {{ $item->nama }}
                                    </h3>
                                    <p class="mt-3 text-sm sm:text-base text-[#A1A1A6] leading-relaxed">
                                        {{ $item->deskripsi ?: 'Komponen perangkat keras resmi bergaransi distributor Indonesia.' }}
                                    </p>
                                </div>

                                <div class="mt-8 pt-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
                                    <div>
                                        <p class="text-xs text-[#A1A1A6]">Harga Jual Resmi</p>
                                        <p class="font-display text-2xl font-semibold text-white tabular-nums mt-0.5">
                                            {{ Currency::rupiah($item->harga_jual) }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs text-[#A1A1A6]">
                                            Tersedia <strong class="text-white tabular-nums">{{ $item->stok }}</strong> unit
                                        </span>
                                        @auth
                                            @can('penjualan.create')
                                                <a href="{{ route('sales.create') }}" class="px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                                                    Proses di Kasir
                                                </a>
                                            @else
                                                <a href="{{ route('products.show', $item) }}" class="px-5 py-2.5 rounded-full bg-white text-[#1D1D1F] hover:bg-[#E5E5EA] text-xs font-medium transition">
                                                    Lihat Detail
                                                </a>
                                            @endcan
                                        @else
                                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                                                Masuk untuk Transaksi
                                            </a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Section 3: Interactive Store Catalog --}}
    <section
        id="katalog"
        class="bg-[#F5F5F7] py-20 sm:py-24 border-b border-[#E5E5EA]"
        x-data="{
            products: @js($catalogJson),
            query: '',
            selectedCategory: 'all',
            lowStockOnly: false,
            selectedProduct: null,
            formatRupiah(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(value || 0));
            },
            get filteredProducts() {
                const q = this.query.trim().toLowerCase();
                return this.products.filter((item) => {
                    const matchCat = this.selectedCategory === 'all' || String(item.category_id) === String(this.selectedCategory);
                    const matchLow = !this.lowStockOnly || item.low_stock;
                    const matchQuery = !q ||
                        item.nama.toLowerCase().includes(q) ||
                        item.kode_sku.toLowerCase().includes(q) ||
                        item.merk.toLowerCase().includes(q);
                    return matchCat && matchLow && matchQuery;
                });
            }
        }"
    >
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#6E6E73]">Katalog Langsung</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-[-0.025em] text-[#1D1D1F] mt-2">
                        Telusuri ketersediaan stok toko.
                    </h2>
                </div>

                <div class="w-full lg:w-80">
                    <label for="catalog-search" class="sr-only">Cari produk</label>
                    <input
                        id="catalog-search"
                        type="search"
                        x-model="query"
                        placeholder="Cari nama, SKU, atau merek..."
                        class="w-full rounded-full border border-[#D2D2D7] bg-white px-5 py-2.5 text-sm text-[#1D1D1F] placeholder-[#6E6E73] focus:border-[#0066CC] focus:ring-[#0066CC]"
                    >
                </div>
            </div>

            {{-- Filter Kategori --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-8">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        @click="selectedCategory = 'all'"
                        :class="selectedCategory === 'all' ? 'bg-[#1D1D1F] text-white border-[#1D1D1F]' : 'bg-white text-[#515154] border-[#D2D2D7] hover:border-[#1D1D1F]'"
                        class="px-4 py-1.5 rounded-full border text-xs font-medium transition"
                    >
                        Semua (<span x-text="products.length"></span>)
                    </button>
                    @foreach ($categories as $category)
                        <button
                            type="button"
                            @click="selectedCategory = '{{ $category->id }}'"
                            :class="selectedCategory === '{{ $category->id }}' ? 'bg-[#1D1D1F] text-white border-[#1D1D1F]' : 'bg-white text-[#515154] border-[#D2D2D7] hover:border-[#1D1D1F]'"
                            class="px-4 py-1.5 rounded-full border text-xs font-medium transition"
                        >
                            {{ $category->nama }} ({{ $category->products_count }})
                        </button>
                    @endforeach
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-medium text-[#515154] cursor-pointer select-none">
                    <input type="checkbox" x-model="lowStockOnly" class="rounded border-[#D2D2D7] text-[#B45309] focus:ring-[#B45309]">
                    <span>Hanya stok menipis</span>
                </label>
            </div>

            {{-- Grid Produk --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" x-show="filteredProducts.length > 0">
                <template x-for="item in filteredProducts" :key="item.id">
                    <article class="bg-white border border-[#D2D2D7] rounded-3xl p-6 flex flex-col justify-between hover:border-[#1D1D1F]/40 transition">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#6E6E73]" x-text="item.category_nama"></span>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-medium tabular-nums"
                                    :class="item.low_stock ? 'bg-[#FEF3C7] text-[#92400E]' : 'bg-[#F5F5F7] text-[#1D1D1F]'"
                                    x-text="item.low_stock ? 'Menipis: ' + item.stok + ' unit' : 'Stok ' + item.stok + ' unit'"
                                ></span>
                            </div>

                            <div class="bg-[#F5F5F7] rounded-2xl p-4 h-40 flex items-center justify-center mb-5">
                                <img :src="item.image_url" :alt="item.nama" class="max-h-32 w-auto object-contain" x-show="item.image_url">
                            </div>

                            <p class="font-mono text-[11px] text-[#6E6E73]" x-text="item.kode_sku"></p>
                            <h3 class="font-display font-semibold text-base text-[#1D1D1F] mt-1 leading-snug" x-text="item.nama"></h3>
                            <p class="text-xs text-[#515154] mt-2 line-clamp-2" x-text="item.deskripsi || item.merk"></p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#E5E5EA] flex items-center justify-between gap-3">
                            <span class="font-display font-semibold text-lg text-[#1D1D1F] tabular-nums" x-text="formatRupiah(item.harga_jual)"></span>
                            <button
                                type="button"
                                @click="selectedProduct = item"
                                class="text-xs font-medium text-[#0066CC] hover:text-[#0052A3] transition"
                            >
                                Spesifikasi &rsaquo;
                            </button>
                        </div>
                    </article>
                </template>
            </div>

            <div x-show="filteredProducts.length === 0" class="bg-white border border-[#D2D2D7] rounded-3xl p-12 text-center" style="display: none;">
                <p class="font-display font-semibold text-base text-[#1D1D1F]">Perangkat tidak ditemukan</p>
                <p class="text-sm text-[#6E6E73] mt-1">Ubah kata kunci pencarian atau pilih kategori lain.</p>
                <button type="button" @click="query = ''; selectedCategory = 'all'; lowStockOnly = false" class="mt-4 px-5 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#1D1D1F] hover:bg-[#F5F5F7]">
                    Reset Filter
                </button>
            </div>
        </div>

        {{-- Modal Detail Produk --}}
        <div
            x-show="selectedProduct !== null"
            @keydown.escape.window="selectedProduct = null"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1D1D1F]/50"
            style="display: none;"
        >
            <div @click.away="selectedProduct = null" class="bg-white border border-[#D2D2D7] rounded-3xl max-w-lg w-full p-6 sm:p-8">
                <template x-if="selectedProduct">
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-mono text-xs text-[#6E6E73]" x-text="selectedProduct.kode_sku"></p>
                                <h3 class="font-display text-xl font-semibold text-[#1D1D1F] mt-1" x-text="selectedProduct.nama"></h3>
                            </div>
                            <button type="button" @click="selectedProduct = null" class="px-2.5 py-1 rounded-full bg-[#F5F5F7] text-xs font-medium text-[#515154] hover:text-[#1D1D1F]">
                                Tutup
                            </button>
                        </div>

                        <div class="bg-[#F5F5F7] rounded-2xl p-6 my-5 flex items-center justify-center">
                            <img :src="selectedProduct.image_url" :alt="selectedProduct.nama" class="max-h-40 w-auto object-contain" x-show="selectedProduct.image_url">
                        </div>

                        <p class="text-sm text-[#515154] leading-relaxed" x-text="selectedProduct.deskripsi || '-'"></p>

                        <dl class="grid grid-cols-2 gap-4 mt-6 pt-5 border-t border-[#E5E5EA] text-sm">
                            <div>
                                <dt class="text-xs text-[#6E6E73]">Merek / Kategori</dt>
                                <dd class="font-medium text-[#1D1D1F] mt-0.5" x-text="selectedProduct.merk + ' · ' + selectedProduct.category_nama"></dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#6E6E73]">Stok Gudang</dt>
                                <dd class="font-medium text-[#1D1D1F] tabular-nums mt-0.5" x-text="selectedProduct.stok + ' unit (min. ' + selectedProduct.stok_minimum + ')'"></dd>
                            </div>
                        </dl>

                        <div class="mt-6 pt-5 border-t border-[#E5E5EA] flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs text-[#6E6E73]">Harga Jual</p>
                                <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums" x-text="formatRupiah(selectedProduct.harga_jual)"></p>
                            </div>
                            @auth
                                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                                    Kelola di Sistem
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                                    Masuk untuk Transaksi
                                </a>
                            @endauth
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- Section 4: Asymmetric Bento Operations Architecture --}}
    <section id="arsitektur" class="bg-white py-20 sm:py-24 border-b border-[#E5E5EA]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#6E6E73]">Arsitektur Operasional</p>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-[-0.025em] text-[#1D1D1F] mt-2">
                    Setiap modul terikat langsung pada pergerakan stok.
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- 7 Columns: Kasir & Invoice --}}
                <div class="lg:col-span-7 bg-[#F5F5F7] border border-[#D2D2D7] rounded-3xl p-7 sm:p-9 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#0066CC]">Penjualan &amp; Kasir</span>
                        <h3 class="font-display text-2xl font-semibold text-[#1D1D1F] mt-2">
                            Transaksi multi-item dengan pemotongan stok atomik dan cetak invoice PDF.
                        </h3>
                        <p class="text-sm text-[#515154] mt-3 leading-relaxed">
                            Kasir memilih perangkat dengan pencarian cepat, menghitung pembayaran serta kembalian otomatis, dan mencetak faktur A4 melalui DomPDF. Jika transaksi dibatalkan, stok langsung kembali ke gudang.
                        </p>
                    </div>

                    <div class="mt-8 bg-white border border-[#D2D2D7] rounded-2xl p-5 font-mono text-xs">
                        <div class="flex items-center justify-between pb-3 border-b border-[#E5E5EA]">
                            <span class="font-semibold text-[#1D1D1F]">INV-20261208-0006</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#F5F5F7] text-[#1D1D1F] font-sans font-medium">Selesai</span>
                        </div>
                        <div class="py-3 space-y-1.5 text-[#515154]">
                            <div class="flex justify-between">
                                <span>Intel Core i7-14700K &times; 1</span>
                                <span class="tabular-nums text-[#1D1D1F]">Rp 6.690.000</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Kingston Fury 32GB DDR5 &times; 1</span>
                                <span class="tabular-nums text-[#1D1D1F]">Rp 1.950.000</span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-[#E5E5EA] flex justify-between font-semibold text-[#1D1D1F]">
                            <span>TOTAL TAGIHAN</span>
                            <span class="tabular-nums text-[#0066CC]">Rp 8.640.000</span>
                        </div>
                    </div>
                </div>

                {{-- 5 Columns: Pembelian & Supplier --}}
                <div class="lg:col-span-5 bg-[#1D1D1F] text-white rounded-3xl p-7 sm:p-9 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#A1A1A6]">Gudang &amp; Pengadaan</span>
                        <h3 class="font-display text-2xl font-semibold text-white mt-2">
                            Faktur barang masuk memperbarui stok dan harga beli.
                        </h3>
                        <p class="text-sm text-[#A1A1A6] mt-3 leading-relaxed">
                            Staf gudang mencatat penerimaan barang dari supplier resmi. Jumlah stok bertambah seketika dan harga modal terbaru tercatat untuk perhitungan margin laporan.
                        </p>
                    </div>

                    <div class="mt-8 border-t border-white/15 pt-5 space-y-3 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[#A1A1A6]">Nomor Faktur</span>
                            <span class="font-mono text-white">PO-YYYYMMDD-XXXX</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#A1A1A6]">Validasi Edit/Hapus</span>
                            <span class="text-white">Anti stok negatif</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#A1A1A6]">Sinkronisasi Harga</span>
                            <span class="text-white">Update HPP otomatis</span>
                        </div>
                    </div>
                </div>

                {{-- 5 Columns: Peringatan Stok Minimum --}}
                <div class="lg:col-span-5 bg-[#F5F5F7] border border-[#D2D2D7] rounded-3xl p-7 sm:p-9 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#B45309]">Kontrol Inventori</span>
                        <h3 class="font-display text-2xl font-semibold text-[#1D1D1F] mt-2">
                            Deteksi dini saat stok menyentuh batas minimum.
                        </h3>
                        <p class="text-sm text-[#515154] mt-3 leading-relaxed">
                            Setiap SKU memiliki ambang batas stok minimum. Dashboard dan Laporan Stok langsung menandai perangkat kritis agar pengadaan tidak terlambat.
                        </p>
                    </div>

                    <div class="mt-8 bg-white border border-[#D2D2D7] rounded-2xl p-4 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-mono text-[#6E6E73]">stok &le; stok_minimum</p>
                            <p class="text-sm font-semibold text-[#1D1D1F] mt-0.5">Filter Instan Stok Menipis</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#FEF3C7] text-[#92400E] text-xs font-semibold">
                            Perlu Restok
                        </span>
                    </div>
                </div>

                {{-- 7 Columns: Laporan Owner & PDF --}}
                <div class="lg:col-span-7 bg-[#F5F5F7] border border-[#D2D2D7] rounded-3xl p-7 sm:p-9 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#0066CC]">Pengawasan Pemilik</span>
                        <h3 class="font-display text-2xl font-semibold text-[#1D1D1F] mt-2">
                            Grafik penjualan 14 hari serta laporan omzet dan valuasi stok siap cetak PDF.
                        </h3>
                        <p class="text-sm text-[#515154] mt-3 leading-relaxed">
                            Pemilik toko mendapat tampilan read-only menyeluruh mencakup omzet harian, estimasi laba kotor berdasarkan harga beli, dan ekspor laporan berkala ke format PDF lanskap.
                        </p>
                    </div>

                    <div class="mt-8 grid grid-cols-3 gap-4">
                        <div class="bg-white border border-[#D2D2D7] rounded-2xl p-4">
                            <p class="text-[11px] text-[#6E6E73]">Laporan Penjualan</p>
                            <p class="font-display font-semibold text-sm text-[#1D1D1F] mt-1">Filter Tanggal &amp; Status</p>
                        </div>
                        <div class="bg-white border border-[#D2D2D7] rounded-2xl p-4">
                            <p class="text-[11px] text-[#6E6E73]">Laporan Stok</p>
                            <p class="font-display font-semibold text-sm text-[#1D1D1F] mt-1">Valuasi Modal &amp; Jual</p>
                        </div>
                        <div class="bg-white border border-[#D2D2D7] rounded-2xl p-4">
                            <p class="text-[11px] text-[#6E6E73]">Ekspor Dokumen</p>
                            <p class="font-display font-semibold text-sm text-[#0066CC] mt-1">DomPDF A4 Siap Cetak</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 5: Matriks Peran RBAC & Demo Credentials --}}
    <section id="hak-akses" class="bg-[#F5F5F7] py-20 sm:py-24 border-b border-[#E5E5EA]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#6E6E73]">Pembagian Hak Akses</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-[-0.025em] text-[#1D1D1F] mt-2">
                        Matriks izin empat peran berbasis Spatie RBAC.
                    </h2>
                </div>
                @guest
                    <a href="{{ route('login') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition shrink-0">
                        Uji Masuk Akun Demo
                    </a>
                @endguest
            </div>

            <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7]/70 text-xs font-semibold uppercase tracking-wider text-[#515154]">
                                <th class="py-4 px-6">Modul</th>
                                <th class="py-4 px-6">Admin</th>
                                <th class="py-4 px-6">Kasir</th>
                                <th class="py-4 px-6">Gudang</th>
                                <th class="py-4 px-6">Owner</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E5EA]">
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#1D1D1F]">Produk</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#1D1D1F]">Kategori</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#1D1D1F]">Supplier</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#6E6E73]">&ndash;</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#1D1D1F]">Penjualan &amp; Invoice</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">Create, Read</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#1D1D1F]">Pembelian (Barang Masuk)</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#6E6E73]">&ndash;</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#515154]">Read</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#1D1D1F]">User &amp; Role Permission</td>
                                <td class="py-3.5 px-6 font-mono text-xs text-[#0066CC]">CRUD</td>
                                <td class="py-3.5 px-6 text-[#6E6E73]">&ndash;</td>
                                <td class="py-3.5 px-6 text-[#6E6E73]">&ndash;</td>
                                <td class="py-3.5 px-6 text-[#6E6E73]">&ndash;</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-medium text-[#1D1D1F]">Laporan PDF</td>
                                <td class="py-3.5 px-6 text-[#515154]">Penjualan &amp; Stok</td>
                                <td class="py-3.5 px-6 text-[#6E6E73]">&ndash;</td>
                                <td class="py-3.5 px-6 text-[#515154]">Stok saja</td>
                                <td class="py-3.5 px-6 text-[#515154]">Penjualan &amp; Stok</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-[#D2D2D7] rounded-2xl p-4">
                    <p class="text-xs font-semibold text-[#1D1D1F]">Admin</p>
                    <p class="font-mono text-xs text-[#515154] mt-1">admin@tokokomputer.test</p>
                    <p class="text-[11px] text-[#6E6E73] mt-1">Sandi: <span class="font-mono">password123</span></p>
                </div>
                <div class="bg-white border border-[#D2D2D7] rounded-2xl p-4">
                    <p class="text-xs font-semibold text-[#1D1D1F]">Kasir</p>
                    <p class="font-mono text-xs text-[#515154] mt-1">kasir@tokokomputer.test</p>
                    <p class="text-[11px] text-[#6E6E73] mt-1">Sandi: <span class="font-mono">password123</span></p>
                </div>
                <div class="bg-white border border-[#D2D2D7] rounded-2xl p-4">
                    <p class="text-xs font-semibold text-[#1D1D1F]">Gudang</p>
                    <p class="font-mono text-xs text-[#515154] mt-1">gudang@tokokomputer.test</p>
                    <p class="text-[11px] text-[#6E6E73] mt-1">Sandi: <span class="font-mono">password123</span></p>
                </div>
                <div class="bg-white border border-[#D2D2D7] rounded-2xl p-4">
                    <p class="text-xs font-semibold text-[#1D1D1F]">Owner</p>
                    <p class="font-mono text-xs text-[#515154] mt-1">owner@tokokomputer.test</p>
                    <p class="text-[11px] text-[#6E6E73] mt-1">Sandi: <span class="font-mono">password123</span></p>
                </div>
            </div>
        </div> -->
    </section>

    {{-- Footer --}}
    <footer class="bg-white py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <x-application-logo class="h-7 w-7" />
                <div>
                    <p class="font-display font-semibold text-sm text-[#1D1D1F]">RahmatKomputer</p>
                    <p class="text-xs text-[#6E6E73]">Sistem Informasi Inventori, Kasir &amp; Pengadaan Toko Komputer</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-xs text-[#515154]">
                <a href="#sorotan" class="hover:text-[#1D1D1F]">Sorotan</a>
                <a href="#katalog" class="hover:text-[#1D1D1F]">Katalog</a>
                <a href="#arsitektur" class="hover:text-[#1D1D1F]">Alur Kerja</a>
                <a href="{{ route('login') }}" class="text-[#0066CC] font-medium hover:text-[#0052A3]">Masuk Sistem</a>
            </div>
        </div>
    </footer>
</body>
</html>
