@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page_title', 'MANAJEMEN PENGGUNA')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-gray-400">Kelola akun pengguna, role, dan status aktivasi.</p>
        <a href="{{ route('admin-gudang.users.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-crimson-500 hover:bg-crimson-400 text-white text-sm font-semibold">
            <iconify-icon icon="lucide:user-plus"></iconify-icon> Tambah User
        </a>
    </div>

    <form method="GET" class="bg-surface border border-white/5 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email..." class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
        <select name="role" class="px-4 py-2.5 rounded-xl bg-elevated border border-white/10 text-sm text-white">
            <option value="">Semua Role</option>
            @foreach($roles as $r)
                <option value="{{ $r->value }}" @selected($role === $r->value)>{{ $r->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-crimson-500 text-white text-sm font-semibold cursor-pointer">Filter</button>
    </form>

    <div class="bg-surface border border-white/5 rounded-[24px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-elevated/50">
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Nama</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Email</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Role</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5">Status</th>
                        <th class="p-4 text-xs font-semibold uppercase text-gray-500 border-b border-white/5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($users as $u)
                        <tr class="hover:bg-white/5">
                            <td class="p-4 text-sm font-semibold text-white">{{ $u->name }}</td>
                            <td class="p-4 text-xs text-gray-400">{{ $u->email }}</td>
                            <td class="p-4 text-xs text-gray-300">{{ $u->role->label() }}</td>
                            <td class="p-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full border text-xs font-medium {{ $u->is_active ? 'bg-green-500/10 border-green-500/20 text-green-400' : 'bg-red-500/10 border-red-500/20 text-red-400' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('admin-gudang.users.edit', $u) }}" class="inline-flex p-2 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
                                <form method="POST" action="{{ route('admin-gudang.users.toggle-active', $u) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg bg-elevated border border-white/10 text-xs font-semibold text-gray-300 hover:text-white cursor-pointer">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="p-4 border-t border-white/5">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
