@php
    $selected = old('permissions', $assigned ?? []);
@endphp

<div class="space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-sm font-medium text-[#1D1D1F]">Centang izin akses per modul (<span class="font-mono text-xs">modul.aksi</span>)</p>
        <div class="flex gap-2">
            <button type="button" @click="setAll(true)" class="px-3 py-1 rounded-full bg-[#F5F5F7] text-xs font-medium text-[#1D1D1F] hover:bg-[#E5E5EA]">Pilih Semua</button>
            <button type="button" @click="setAll(false)" class="px-3 py-1 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154] hover:bg-[#F5F5F7]">Kosongkan</button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach ($modules as $moduleKey => $module)
            <div class="border border-[#D2D2D7] rounded-2xl p-4 bg-[#F5F5F7]/50">
                <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-[#E5E5EA]">
                    <span class="font-display font-semibold text-sm text-[#1D1D1F]">{{ $module['label'] }}</span>
                    <button type="button" @click="toggleModule('{{ $moduleKey }}')" class="text-[11px] font-medium text-[#0066CC] hover:underline">
                        Toggle Modul
                    </button>
                </div>

                <div class="space-y-2">
                    @foreach ($module['permissions'] as $permName => $permLabel)
                        <label class="flex items-center justify-between gap-2 text-sm cursor-pointer">
                            <span class="flex items-center gap-2.5">
                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permName }}"
                                    data-module="{{ $moduleKey }}"
                                    @checked(in_array($permName, $selected, true))
                                    class="perm-checkbox rounded border-[#D2D2D7] text-[#0066CC] focus:ring-[#0066CC]"
                                >
                                <span class="text-[#1D1D1F]">{{ $permLabel }}</span>
                            </span>
                            <span class="font-mono text-[11px] text-[#6E6E73]">{{ $permName }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
