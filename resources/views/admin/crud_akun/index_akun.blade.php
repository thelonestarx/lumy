@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">

    {{-- HEADER & NOTIFIKASI --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h1>
            <p class="text-sm text-slate-500">Buat, ubah, dan hapus akun yang dapat masuk ke SIMONAT.</p>
        </div>
        <div>
            <a href="{{ route('admin.crud_akun.create') }}" 
               class="inline-flex items-center gap-2 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            <i class="fa-solid fa-circle-check text-xl text-emerald-600"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- RINGKASAN AKUN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Akun</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $total }}</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Admin</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-900">{{ $totalAdmin }}</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Akun Aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $totalActive }}</p>
        </div>
    </div>

    {{-- TABEL DATA PENGGUNA --}}
    <div class="rounded-2xl border border-slate-100 bg-white shadow-sm">
        
        {{-- PENCARIAN --}}
        <div class="border-b border-slate-100 p-4 sm:p-6">
            <form method="GET" action="{{ route('admin.crud_akun.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, username, atau email..." 
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>

                <div class="w-full sm:w-48">
                    <select name="role" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 px-3 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="">Semua Peran</option>
                        <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ $role === 'user' ? 'selected' : '' }}>Pembudidaya</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">
                        <i class="fa-solid fa-filter"></i>
                        <span>Cari</span>
                    </button>
                    @if ($search || $role)
                        <a href="{{ route('admin.crud_akun.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- TABEL DENGAN KOLOM FOTO PROFIL TERPISAH --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-center w-24">Foto Profil</th>
                        <th class="px-6 py-4 font-semibold">Pengguna</th>
                        <th class="px-6 py-4 font-semibold">Username</th>
                        <th class="px-6 py-4 font-semibold">Peran</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $u)
                        <tr class="hover:bg-slate-50/50">
                            {{-- KOLOM FOTO PROFIL --}}
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-blue-100 font-bold text-blue-900 ring-2 ring-slate-100">
                                        @if ($u->avatar)
                                            <img src="{{ asset('storage/' . $u->avatar) }}" alt="{{ $u->name }}" class="h-full w-full object-cover">
                                        @else
                                            <i class="fa-solid fa-user"></i>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- KOLOM NAMA & EMAIL --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $u->name }}</div>
                                <div class="text-xs text-slate-400">{{ $u->email ?? '-' }}</div>
                            </td>

                            <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $u->username }}</td>
                            <td class="px-6 py-4">
                                @if ($u->isAdmin())
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">Admin</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Pembudidaya</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($u->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.crud_akun.edit', $u) }}" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-blue-600" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    @if ($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.crud_akun.destroy', $u) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600" title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-users-slash text-4xl mb-3 text-slate-300"></i>
                                <p class="text-base font-medium">Tidak ada data pengguna ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $users->links() }}</div>
        @endif
    </div>

</div>
@endsection