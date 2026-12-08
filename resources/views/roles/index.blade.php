<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Kontrol Akses RBAC</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Manajemen Role &amp; Permission</h1>
            </div>

            @can('role.create')
                <a href="{{ route('roles.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                    + Buat Role Baru
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($roles as $role)
            <div class="bg-white border border-[#D2D2D7] rounded-3xl p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="font-display text-xl font-semibold text-[#1D1D1F]">{{ $role->name }}</h2>
                            <p class="text-xs text-[#6E6E73] mt-0.5 tabular-nums">
                                {{ $role->users_count }} pengguna · {{ $role->permissions->count() }} permission aktif
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            @can('role.update')
                                <a href="{{ route('roles.edit', $role) }}" class="px-4 py-1.5 rounded-full bg-[#F5F5F7] hover:bg-[#E5E5EA] text-xs font-medium text-[#0066CC] transition">
                                    Atur Permission
                                </a>
                            @endcan
                            @can('role.delete')
                                @if (! in_array($role->name, ['Admin', 'Kasir', 'Gudang', 'Owner'], true) && $role->users_count === 0)
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('Hapus role {{ $role->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-1.5 pt-3 border-t border-[#E5E5EA]">
                        @forelse ($role->permissions->sortBy('name') as $perm)
                            <span class="px-2.5 py-1 rounded-lg bg-[#F5F5F7] font-mono text-[11px] text-[#515154]">
                                {{ $perm->name }}
                            </span>
                        @empty
                            <span class="text-xs text-[#6E6E73]">Belum ada permission ditetapkan.</span>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
