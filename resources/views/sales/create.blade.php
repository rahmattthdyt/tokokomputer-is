<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Point of Sale</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Kasir Penjualan</h1>
            </div>
            <a href="{{ route('sales.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] bg-white text-xs font-medium text-[#515154] hover:bg-[#F5F5F7]">
                Riwayat Transaksi
            </a>
        </div>
    </x-slot>

    <div
        x-data="{
            catalog: @js($products),
            customers: @js($customers),
            search: '',
            categoryId: 'all',
            cart: [],
            customerId: '{{ $customers->first()?->id ?? '' }}',
            tanggal: '{{ now()->format('Y-m-d\TH:i') }}',
            status: 'selesai',
            bayar: 0,
            showCustomerModal: false,
            newCustomer: { nama: '', telepon: '', alamat: '' },
            customerError: '',
            savingCustomer: false,
            formatRupiah(val) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val || 0));
            },
            get filteredCatalog() {
                const q = this.search.trim().toLowerCase();
                return this.catalog.filter(p => {
                    const matchCat = this.categoryId === 'all' || String(p.category_id) === String(this.categoryId);
                    const matchSearch = !q || p.nama.toLowerCase().includes(q) || p.kode_sku.toLowerCase().includes(q) || p.merk.toLowerCase().includes(q);
                    return matchCat && matchSearch;
                });
            },
            addToCart(product) {
                const existing = this.cart.find(item => item.product_id === product.id);
                if (existing) {
                    if (existing.qty < product.stok) {
                        existing.qty += 1;
                    }
                } else {
                    this.cart.push({
                        product_id: product.id,
                        kode_sku: product.kode_sku,
                        nama: product.nama,
                        harga: product.harga_jual,
                        max_stok: product.stok,
                        qty: 1
                    });
                }
                if (this.bayar < this.total && this.status === 'selesai') {
                    this.bayar = this.total;
                }
            },
            updateQty(index, delta) {
                const item = this.cart[index];
                const next = item.qty + delta;
                if (next <= 0) {
                    this.cart.splice(index, 1);
                } else if (next <= item.max_stok) {
                    item.qty = next;
                }
                if (this.bayar < this.total && this.status === 'selesai') {
                    this.bayar = this.total;
                }
            },
            removeItem(index) {
                this.cart.splice(index, 1);
            },
            get total() {
                return this.cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            },
            get kembalian() {
                return this.bayar >= this.total ? (this.bayar - this.total) : 0;
            },
            async saveQuickCustomer() {
                this.customerError = '';
                if (!this.newCustomer.nama.trim()) {
                    this.customerError = 'Nama pelanggan wajib diisi.';
                    return;
                }
                this.savingCustomer = true;
                try {
                    const res = await fetch('{{ route('customers.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        },
                        body: JSON.stringify(this.newCustomer)
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.customerError = data.message || 'Gagal menambah pelanggan.';
                    } else {
                        this.customers.push(data.customer);
                        this.customerId = String(data.customer.id);
                        this.newCustomer = { nama: '', telepon: '', alamat: '' };
                        this.showCustomerModal = false;
                    }
                } catch (e) {
                    this.customerError = 'Terjadi kesalahan jaringan.';
                } finally {
                    this.savingCustomer = false;
                }
            }
        }"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6"
    >
        {{-- Katalog Pilihan Produk --}}
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-7">
                        <input type="search" x-model="search" placeholder="Cari SKU, nama produk, atau merek..."
                            class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    </div>
                    <div class="sm:col-span-5">
                        <select x-model="categoryId" class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                            <option value="all">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <template x-for="product in filteredCatalog" :key="product.id">
                    <button type="button" @click="addToCart(product)"
                        class="text-left bg-white border border-[#D2D2D7] hover:border-[#0066CC] rounded-2xl p-4 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] text-[#6E6E73]" x-text="product.kode_sku"></span>
                                <span class="px-2 py-0.5 rounded-full bg-[#F5F5F7] text-[11px] font-medium text-[#1D1D1F] tabular-nums" x-text="'Stok ' + product.stok"></span>
                            </div>
                            <p class="font-medium text-sm text-[#1D1D1F] mt-1.5 leading-snug" x-text="product.nama"></p>
                            <p class="text-xs text-[#6E6E73] mt-0.5" x-text="product.category_nama"></p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-[#E5E5EA] flex items-center justify-between">
                            <span class="font-display font-semibold text-sm text-[#0066CC] tabular-nums" x-text="formatRupiah(product.harga_jual)"></span>
                            <span class="text-xs font-medium text-[#1D1D1F]">+ Tambah</span>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        {{-- Keranjang & Pembayaran --}}
        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('sales.store') }}" class="bg-white border border-[#D2D2D7] rounded-3xl p-6 sticky top-20 space-y-5">
                @csrf

                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold text-[#1D1D1F]">Ringkasan Transaksi</h2>
                    <span class="text-xs font-mono text-[#6E6E73]" x-text="cart.length + ' item'"></span>
                </div>

                <div class="space-y-3">
                    <div>
                        <div class="flex items-center justify-between">
                            <x-input-label for="customer_id" value="Pelanggan" />
                            <button type="button" @click="showCustomerModal = true" class="text-xs font-medium text-[#0066CC] hover:underline">+ Pelanggan Baru</button>
                        </div>
                        <select id="customer_id" name="customer_id" x-model="customerId" class="mt-1 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                            <option value="">Pelanggan Umum (Tanpa Data)</option>
                            <template x-for="cust in customers" :key="cust.id">
                                <option :value="cust.id" x-text="cust.nama"></option>
                            </template>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <x-input-label for="tanggal" value="Waktu Transaksi" />
                            <input id="tanggal" type="datetime-local" name="tanggal" x-model="tanggal" required
                                class="mt-1 block w-full rounded-xl border-[#D2D2D7] text-xs focus:border-[#0066CC] focus:ring-[#0066CC]">
                        </div>
                        <div>
                            <x-input-label for="status" value="Status" />
                            <select id="status" name="status" x-model="status" class="mt-1 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                                <option value="selesai">Selesai (Lunas)</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Daftar Item Keranjang --}}
                <div class="border-t border-b border-[#E5E5EA] py-3 max-h-64 overflow-y-auto space-y-3">
                    <template x-if="cart.length === 0">
                        <p class="py-6 text-center text-xs text-[#6E6E73]">Klik produk di sebelah kiri untuk memasukkan ke keranjang kasir.</p>
                    </template>

                    <template x-for="(item, index) in cart" :key="item.product_id">
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id">
                            <input type="hidden" :name="`items[${index}][qty]`" :value="item.qty">

                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-[#1D1D1F] truncate text-xs" x-text="item.nama"></p>
                                <p class="font-mono text-[11px] text-[#6E6E73]" x-text="formatRupiah(item.harga)"></p>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" @click="updateQty(index, -1)" class="h-6 w-6 rounded-full border border-[#D2D2D7] text-xs font-semibold hover:bg-[#F5F5F7]">-</button>
                                <span class="w-6 text-center font-mono text-xs tabular-nums" x-text="item.qty"></span>
                                <button type="button" @click="updateQty(index, 1)" class="h-6 w-6 rounded-full border border-[#D2D2D7] text-xs font-semibold hover:bg-[#F5F5F7]">+</button>
                            </div>

                            <div class="text-right shrink-0 w-24">
                                <p class="font-semibold text-xs text-[#1D1D1F] tabular-nums" x-text="formatRupiah(item.harga * item.qty)"></p>
                                <button type="button" @click="removeItem(index)" class="text-[11px] text-[#B45309] hover:underline">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Total & Bayar --}}
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-[#515154]">Total Tagihan</span>
                        <span class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums" x-text="formatRupiah(total)"></span>
                    </div>

                    <div>
                        <x-input-label for="bayar" value="Nominal Dibayar (Rp)" />
                        <input id="bayar" type="number" name="bayar" min="0" step="100" x-model.number="bayar" required
                            class="mt-1 block w-full rounded-xl border-[#D2D2D7] text-sm font-mono tabular-nums focus:border-[#0066CC] focus:ring-[#0066CC]">
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <button type="button" @click="bayar = total" class="px-2.5 py-1 rounded-full bg-[#F5F5F7] text-[11px] font-medium text-[#1D1D1F] hover:bg-[#E5E5EA]">Uang Pas</button>
                            <button type="button" @click="bayar = Math.ceil(total / 100000) * 100000" class="px-2.5 py-1 rounded-full bg-[#F5F5F7] text-[11px] font-medium text-[#1D1D1F] hover:bg-[#E5E5EA]">Bulatkan 100rb</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm pt-1">
                        <span class="text-[#515154]">Kembalian</span>
                        <span class="font-semibold text-[#0066CC] tabular-nums" x-text="formatRupiah(kembalian)"></span>
                    </div>
                </div>

                <button type="submit" :disabled="cart.length === 0"
                    class="w-full py-3 rounded-full bg-[#0066CC] hover:bg-[#0052A3] disabled:opacity-40 text-white text-sm font-medium transition">
                    Simpan Transaksi &amp; Buat Invoice
                </button>
            </form>
        </div>

        {{-- Modal Tambah Pelanggan Cepat --}}
        <div x-show="showCustomerModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1D1D1F]/50" style="display: none;">
            <div @click.away="showCustomerModal = false" class="bg-white border border-[#D2D2D7] rounded-3xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-lg font-semibold text-[#1D1D1F]">Tambah Pelanggan Cepat</h3>
                    <button type="button" @click="showCustomerModal = false" class="text-xs text-[#6E6E73]">Tutup</button>
                </div>

                <p x-show="customerError" x-text="customerError" class="text-xs text-[#B45309]"></p>

                <div>
                    <x-input-label value="Nama Pelanggan" />
                    <input type="text" x-model="newCustomer.nama" class="mt-1 block w-full rounded-xl border-[#D2D2D7] text-sm">
                </div>
                <div>
                    <x-input-label value="Telepon" />
                    <input type="text" x-model="newCustomer.telepon" class="mt-1 block w-full rounded-xl border-[#D2D2D7] text-sm">
                </div>
                <div>
                    <x-input-label value="Alamat" />
                    <textarea rows="2" x-model="newCustomer.alamat" class="mt-1 block w-full rounded-xl border-[#D2D2D7] text-sm"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCustomerModal = false" class="px-4 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Batal</button>
                    <button type="button" @click="saveQuickCustomer()" :disabled="savingCustomer" class="px-5 py-2 rounded-full bg-[#0066CC] text-white text-xs font-medium">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
