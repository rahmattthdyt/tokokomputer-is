<div
    x-data="{
        products: @js($products),
        items: @js($initialItems ?? [['product_id' => '', 'qty' => 1, 'harga_beli' => 0]]),
        formatRupiah(val) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val || 0));
        },
        addRow() {
            this.items.push({ product_id: '', qty: 1, harga_beli: 0 });
        },
        removeRow(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },
        onSelectProduct(index) {
            const pid = this.items[index].product_id;
            const found = this.products.find(p => String(p.id) === String(pid));
            if (found) {
                this.items[index].harga_beli = found.harga_beli;
            }
        },
        get grandTotal() {
            return this.items.reduce((sum, r) => sum + ((Number(r.qty) || 0) * (Number(r.harga_beli) || 0)), 0);
        }
    }"
    class="space-y-6"
>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <x-input-label for="no_faktur" value="No. Faktur (Kosongkan untuk otomatis)" />
            <x-text-input id="no_faktur" name="no_faktur" type="text" class="mt-1.5 block w-full font-mono"
                :value="old('no_faktur', $purchase->no_faktur ?? '')" placeholder="Otomatis: PO-YYYYMMDD-XXXX" />
            <x-input-error :messages="$errors->get('no_faktur')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="supplier_id" value="Supplier" />
            <select id="supplier_id" name="supplier_id" required class="mt-1.5 w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                <option value="">-- Pilih Supplier --</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected((int) old('supplier_id', $purchase->supplier_id ?? 0) === $supplier->id)>
                        {{ $supplier->nama }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('supplier_id')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="tanggal" value="Tanggal Pembelian" />
            <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1.5 block w-full"
                :value="old('tanggal', isset($purchase) ? $purchase->tanggal->toDateString() : now()->toDateString())" required />
            <x-input-error :messages="$errors->get('tanggal')" class="mt-1.5" />
        </div>
    </div>

    <div>
        <x-input-label for="catatan" value="Catatan Pengadaan (Opsional)" />
        <input id="catatan" name="catatan" type="text" value="{{ old('catatan', $purchase->catatan ?? '') }}"
            class="mt-1.5 block w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]"
            placeholder="Nomor surat jalan atau keterangan batch...">
    </div>

    <div class="border-t border-[#E5E5EA] pt-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-display text-base font-semibold text-[#1D1D1F]">Daftar Barang Masuk</h2>
            <button type="button" @click="addRow()" class="px-4 py-1.5 rounded-full bg-[#F5F5F7] hover:bg-[#E5E5EA] text-xs font-medium text-[#0066CC]">
                + Tambah Baris Produk
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(row, index) in items" :key="index">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center bg-[#F5F5F7]/70 border border-[#E5E5EA] rounded-2xl p-3.5">
                    <div class="md:col-span-5">
                        <label class="block text-[11px] font-medium text-[#6E6E73] mb-1">Produk</label>
                        <select :name="`items[${index}][product_id]`" x-model="row.product_id" @change="onSelectProduct(index)" required
                            class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                            <option value="">-- Pilih Produk --</option>
                            <template x-for="prod in products" :key="prod.id">
                                <option :value="String(prod.id)" x-text="`${prod.kode_sku} — ${prod.nama} (Stok: ${prod.stok})`"></option>
                            </template>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-medium text-[#6E6E73] mb-1">Qty Masuk</label>
                        <input type="number" :name="`items[${index}][qty]`" x-model.number="row.qty" min="1" required
                            class="w-full rounded-xl border-[#D2D2D7] text-sm tabular-nums">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-medium text-[#6E6E73] mb-1">Harga Beli / Unit (Rp)</label>
                        <input type="number" :name="`items[${index}][harga_beli]`" x-model.number="row.harga_beli" min="0" step="100" required
                            class="w-full rounded-xl border-[#D2D2D7] text-sm font-mono tabular-nums">
                    </div>

                    <div class="md:col-span-2 flex items-center justify-between md:justify-end gap-3 pt-4 md:pt-5">
                        <span class="font-semibold text-xs text-[#1D1D1F] tabular-nums" x-text="formatRupiah((row.qty || 0) * (row.harga_beli || 0))"></span>
                        <button type="button" @click="removeRow(index)" x-show="items.length > 1" class="text-xs font-medium text-[#B45309] hover:underline">
                            Hapus
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="pt-5 border-t border-[#E5E5EA] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs text-[#6E6E73]">Total Nilai Pembelian</p>
            <p class="font-display text-2xl font-semibold text-[#1D1D1F] tabular-nums" x-text="formatRupiah(grandTotal)"></p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('purchases.index') }}" class="px-5 py-2.5 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Batal</a>
            <x-primary-button>
                {{ isset($purchase) ? 'Simpan Perubahan Faktur' : 'Simpan & Tambah Stok' }}
            </x-primary-button>
        </div>
    </div>
</div>
