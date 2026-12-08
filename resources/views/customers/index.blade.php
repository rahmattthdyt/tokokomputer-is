<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Relasi Penjualan</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Data Pelanggan</h1>
            </div>
            @can('penjualan.create')
                <a href="{{ route('sales.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium">
                    Kembali ke Kasir
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @can('penjualan.create')
            <div class="lg:col-span-4 bg-white border border-[#D2D2D7] rounded-3xl p-6 h-fit">
                <h2 class="font-display text-lg font-semibold text-[#1D1D1F] mb-4">Tambah Pelanggan</h2>
                <form method="POST" action="{{ route('customers.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="nama" value="Nama Pelanggan / Instansi" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="telepon" value="Telepon" />
                        <x-text-input id="telepon" name="telepon" type="text" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <x-input-label for="alamat" value="Alamat" />
                        <textarea id="alamat" name="alamat" rows="2" class="mt-1 block w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]"></textarea>
                    </div>
                    <x-primary-button class="w-full">Simpan Pelanggan</x-primary-button>
                </form>
            </div>
        @endcan

        <div class="@can('penjualan.create') lg:col-span-8 @else lg:col-span-12 @endcan bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
            <div class="p-5 border-b border-[#E5E5EA]">
                <form method="GET" action="{{ route('customers.index') }}" class="flex gap-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari pelanggan atau telepon..."
                        class="flex-1 rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    <button type="submit" class="px-5 py-2 rounded-full bg-[#1D1D1F] text-white text-xs font-medium">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                            <th class="py-3 px-5">Nama</th>
                            <th class="py-3 px-5">Telepon &amp; Alamat</th>
                            <th class="py-3 px-5 text-center">Transaksi</th>
                            <th class="py-3 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E5EA]">
                        @forelse ($customers as $customer)
                            <tr>
                                <td class="py-3.5 px-5 font-medium text-[#1D1D1F]">{{ $customer->nama }}</td>
                                <td class="py-3.5 px-5 text-xs text-[#515154]">
                                    <p class="font-mono">{{ $customer->telepon ?: '-' }}</p>
                                    <p>{{ $customer->alamat ?: '-' }}</p>
                                </td>
                                <td class="py-3.5 px-5 text-center tabular-nums">{{ $customer->sales_count }}</td>
                                <td class="py-3.5 px-5 text-right">
                                    @can('penjualan.delete')
                                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus pelanggan {{ $customer->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-[#6E6E73]">Belum ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="px-5 py-4 border-t border-[#E5E5EA]">{{ $customers->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
