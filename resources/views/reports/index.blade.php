<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Pelaporan &amp; Ekspor PDF</p>
            <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Pusat Laporan RahmatKomputer</h1>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @can('laporan.penjualan')
            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#0066CC]">Laporan Keuangan</p>
                    <h2 class="font-display text-xl font-semibold text-[#1D1D1F] mt-1">Laporan Penjualan &amp; Margin</h2>
                    <p class="text-sm text-[#515154] mt-2 mb-6">
                        Tampilkan ringkasan transaksi penjualan berdasarkan rentang tanggal, status transaksi, estimasi HPP, dan laba kotor.
                    </p>

                    <form method="GET" action="{{ route('reports.sales') }}" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <x-input-label for="dari" value="Dari Tanggal" />
                                <x-text-input id="dari" name="dari" type="date" class="mt-1 block w-full" :value="$defaultStart" required />
                            </div>
                            <div>
                                <x-input-label for="sampai" value="Sampai Tanggal" />
                                <x-text-input id="sampai" name="sampai" type="date" class="mt-1 block w-full" :value="$defaultEnd" required />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="status" value="Status Transaksi" />
                            <select id="status" name="status" class="mt-1 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                                <option value="selesai">Selesai</option>
                                <option value="pending">Pending</option>
                                <option value="semua">Semua Status</option>
                            </select>
                        </div>

                        <div class="pt-3 flex flex-wrap gap-3">
                            <x-primary-button>Lihat Laporan</x-primary-button>
                            <button type="submit" formaction="{{ route('reports.sales.pdf') }}" formtarget="_blank"
                                class="px-5 py-2.5 rounded-full border border-[#D2D2D7] bg-white hover:bg-[#F5F5F7] text-xs font-medium text-[#1D1D1F]">
                                Unduh PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endcan

        @can('laporan.stok')
            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#B45309]">Laporan Inventori</p>
                    <h2 class="font-display text-xl font-semibold text-[#1D1D1F] mt-1">Laporan Stok &amp; Valuasi Gudang</h2>
                    <p class="text-sm text-[#515154] mt-2 mb-6">
                        Pantau jumlah stok seluruh SKU, nilai modal persediaan, potensi nilai jual, serta filter barang dengan stok menipis.
                    </p>

                    <form method="GET" action="{{ route('reports.stock') }}" class="space-y-4">
                        <div>
                            <x-input-label for="category_id" value="Filter Kategori" />
                            <select id="category_id" name="category_id" class="mt-1 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <label class="inline-flex items-center gap-2 text-sm text-[#515154] cursor-pointer">
                            <input type="checkbox" name="only_low" value="1" class="rounded border-[#D2D2D7] text-[#B45309] focus:ring-[#B45309]">
                            <span>Hanya tampilkan stok menipis (&le; stok minimum)</span>
                        </label>

                        <div class="pt-3 flex flex-wrap gap-3">
                            <x-primary-button>Lihat Laporan Stok</x-primary-button>
                            <button type="submit" formaction="{{ route('reports.stock.pdf') }}" formtarget="_blank"
                                class="px-5 py-2.5 rounded-full border border-[#D2D2D7] bg-white hover:bg-[#F5F5F7] text-xs font-medium text-[#1D1D1F]">
                                Unduh PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endcan
    </div>
</x-app-layout>
