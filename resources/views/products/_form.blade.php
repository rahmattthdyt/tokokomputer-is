@php
    $editing = isset($product);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <x-input-label for="kode_sku" value="Kode SKU" />
        <x-text-input id="kode_sku" name="kode_sku" type="text" class="mt-1.5 block w-full font-mono"
            :value="old('kode_sku', $product->kode_sku ?? '')" required placeholder="Contoh: CPU-AMD-7800X3D" />
        <x-input-error :messages="$errors->get('kode_sku')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="category_id" value="Kategori Produk" />
        <select id="category_id" name="category_id" required
            class="mt-1.5 w-full rounded-xl border-[#D2D2D7] text-sm text-[#1D1D1F] focus:border-[#0066CC] focus:ring-[#0066CC]">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $category->id)>
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="nama" value="Nama Produk" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1.5 block w-full"
            :value="old('nama', $product->nama ?? '')" required placeholder="Contoh: AMD Ryzen 7 7800X3D" />
        <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="merk" value="Merek" />
        <x-text-input id="merk" name="merk" type="text" class="mt-1.5 block w-full"
            :value="old('merk', $product->merk ?? '')" required placeholder="Contoh: AMD / ASUS / Samsung" />
        <x-input-error :messages="$errors->get('merk')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="harga_beli" value="Harga Beli (Modal / HPP)" />
        <x-text-input id="harga_beli" name="harga_beli" type="number" step="100" min="0" class="mt-1.5 block w-full tabular-nums"
            :value="old('harga_beli', isset($product) ? (int) $product->harga_beli : 0)" required />
        <x-input-error :messages="$errors->get('harga_beli')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="harga_jual" value="Harga Jual" />
        <x-text-input id="harga_jual" name="harga_jual" type="number" step="100" min="0" class="mt-1.5 block w-full tabular-nums"
            :value="old('harga_jual', isset($product) ? (int) $product->harga_jual : 0)" required />
        <x-input-error :messages="$errors->get('harga_jual')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="stok" value="Stok Saat Ini" />
        <x-text-input id="stok" name="stok" type="number" min="0" class="mt-1.5 block w-full tabular-nums"
            :value="old('stok', $product->stok ?? 0)" required />
        <x-input-error :messages="$errors->get('stok')" class="mt-1.5" />
    </div>

    <div>
        <x-input-label for="stok_minimum" value="Batas Stok Minimum" />
        <x-text-input id="stok_minimum" name="stok_minimum" type="number" min="0" class="mt-1.5 block w-full tabular-nums"
            :value="old('stok_minimum', $product->stok_minimum ?? 5)" required />
        <x-input-error :messages="$errors->get('stok_minimum')" class="mt-1.5" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="deskripsi" value="Spesifikasi &amp; Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="3"
            class="mt-1.5 block w-full rounded-xl border-[#D2D2D7] text-sm text-[#1D1D1F] focus:border-[#0066CC] focus:ring-[#0066CC]"
            placeholder="Spesifikasi singkat perangkat...">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-1.5" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="gambar" value="Foto Produk (Opsional, JPG/PNG/WebP maks. 2MB)" />
        <input id="gambar" name="gambar" type="file" accept="image/*"
            class="mt-1.5 block w-full text-sm text-[#515154] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border file:border-[#D2D2D7] file:text-xs file:font-medium file:bg-[#F5F5F7] file:text-[#1D1D1F] hover:file:bg-[#E5E5EA]">
        @if ($editing && $product->image_url)
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ $product->image_url }}" alt="{{ $product->nama }}" class="h-14 w-14 rounded-xl bg-[#F5F5F7] border border-[#E5E5EA] object-contain p-1">
                <span class="text-xs text-[#6E6E73]">Gambar aktif saat ini.</span>
            </div>
        @endif
        <x-input-error :messages="$errors->get('gambar')" class="mt-1.5" />
    </div>
</div>

<div class="mt-7 pt-5 border-t border-[#E5E5EA] flex items-center justify-end gap-3">
    <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154] hover:bg-[#F5F5F7]">
        Batal
    </a>
    <x-primary-button>
        {{ $editing ? 'Simpan Perubahan' : 'Simpan Produk' }}
    </x-primary-button>
</div>
