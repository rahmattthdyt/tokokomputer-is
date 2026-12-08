<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#6E6E73]">Administrasi Akses</p>
                <h1 class="font-display text-2xl font-semibold tracking-tight text-[#1D1D1F] mt-0.5">Manajemen User</h1>
            </div>

            @can('user.create')
                <a href="{{ route('users.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-medium transition">
                    + Tambah User
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl p-5 mb-6">
        <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-6">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..."
                    class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
            </div>
            <div class="md:col-span-4">
                <select name="role" class="w-full rounded-xl border-[#D2D2D7] text-sm focus:border-[#0066CC] focus:ring-[#0066CC]">
                    <option value="">Semua Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" @selected($roleFilter === $role->name)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex justify-end gap-2">
                <button type="submit" class="px-5 py-2 rounded-full bg-[#1D1D1F] text-white text-xs font-medium">Filter</button>
                @if ($search || $roleFilter)
                    <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-full border border-[#D2D2D7] text-xs font-medium text-[#515154]">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white border border-[#D2D2D7] rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#D2D2D7] bg-[#F5F5F7] text-xs font-semibold uppercase tracking-wider text-[#515154]">
                        <th class="py-3.5 px-6">Nama</th>
                        <th class="py-3.5 px-6">Email</th>
                        <th class="py-3.5 px-6">Role Aktif</th>
                        <th class="py-3.5 px-6">Terdaftar</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5EA]">
                    @forelse ($users as $user)
                        <tr class="hover:bg-[#F5F5F7]/50">
                            <td class="py-4 px-6 font-medium text-[#1D1D1F]">
                                {{ $user->name }}
                                @if ($user->id === Auth::id())
                                    <span class="ml-1.5 text-[11px] font-normal text-[#6E6E73]">(Anda)</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-mono text-xs text-[#515154]">{{ $user->email }}</td>
                            <td class="py-4 px-6">
                                @forelse ($user->roles as $role)
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#F5F5F7] border border-[#D2D2D7] text-xs font-semibold text-[#0066CC]">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-[#B45309]">Belum ada role</span>
                                @endforelse
                            </td>
                            <td class="py-4 px-6 text-xs text-[#6E6E73]">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="py-4 px-6 text-right whitespace-nowrap space-x-3">
                                @can('user.update')
                                    <a href="{{ route('users.edit', $user) }}" class="text-xs font-medium text-[#0066CC] hover:underline">Edit &amp; Role</a>
                                @endcan
                                @can('user.delete')
                                    @if ($user->id !== Auth::id())
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-[#B45309] hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-[#6E6E73]">Tidak ada user ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-[#E5E5EA]">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
