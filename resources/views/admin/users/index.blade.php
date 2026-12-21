@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Pengguna (Admin/Editor)')

@section('content')
    {{-- Top Filter Bar Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 shadow-2xs mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
            <div class="relative flex-1 min-w-[200px] sm:max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" d="m21 21-4.3-4.3"/>
                    </svg>
                </span>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..."
                    class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>

            <select name="role" onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">Semua Peran</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="editor" {{ $role === 'editor' ? 'selected' : '' }}>Editor</option>
            </select>

            <button type="submit"
                class="rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-700 transition cursor-pointer">
                Cari
            </button>

            @if ($search !== '' || $role !== '')
                <a href="{{ route('admin.users.index') }}"
                    class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.users.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
                <line x1="20" y1="8" x2="20" y2="14"/>
                <line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    {{-- Users Table Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        @if ($users->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm font-semibold text-slate-900">Tidak ada pengguna ditemukan</p>
                <p class="mt-1 text-xs text-slate-500">Coba ubah filter pencarian atau tambah akun baru.</p>
            </div>
        @else
            <div data-lenis-prevent class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Pengguna</th>
                            <th class="px-5 py-3.5">Peran</th>
                            <th class="px-5 py-3.5">Terdaftar</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $item)
                            @php
                                $userInitials = collect(explode(' ', trim($item->name)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn (string $part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->implode('');
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-blue-700 text-xs font-bold shrink-0">
                                            {{ $userInitials }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#06466C]">
                                                {{ $item->name }}
                                                @if ($item->id === auth()->id())
                                                    <span class="ml-1.5 inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">Anda</span>
                                                @endif
                                            </p>
                                            <p class="text-xs text-slate-500">{{ $item->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->isAdmin() ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ ucfirst($item->role) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $item->created_at->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $item->encryptedId()) }}" title="Edit Pengguna" aria-label="Edit Pengguna"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-blue-600 transition">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                        </a>
                                        @if ($item->id !== auth()->id())
                                            <button type="button"
                                                title="Hapus Pengguna"
                                                aria-label="Hapus Pengguna"
                                                data-confirm-delete
                                                data-action="{{ route('admin.users.destroy', $item->encryptedId()) }}"
                                                data-message="Hapus akun pengguna '{{ $item->name }}' ({{ $item->email }})?"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 transition cursor-pointer">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $users->links('components.pagination') }}
                </div>
            @endif
        @endif
    </div>

    {{-- 2 Role Summary Cards Below Table --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 sm:p-6 shadow-2xs hover:shadow-sm transition-shadow duration-200">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm sm:text-base font-bold text-[#06466C]">Hak Akses Admin</h2>
                <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 px-2.5 py-0.5 text-xs font-semibold">
                    Akses Penuh
                </span>
            </div>
            <p class="mt-2 text-xs sm:text-sm text-slate-500 leading-relaxed">
                Dapat mengelola berita, kategori, galeri, pesan pengunjung, profil perusahaan, akun pengguna, dan pengaturan website.
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 sm:p-6 shadow-2xs hover:shadow-sm transition-shadow duration-200">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm sm:text-base font-bold text-[#06466C]">Hak Akses Editor</h2>
                <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-700 px-2.5 py-0.5 text-xs font-semibold">
                    Konten &amp; Pesan
                </span>
            </div>
            <p class="mt-2 text-xs sm:text-sm text-slate-500 leading-relaxed">
                Dapat menulis serta menerbitkan berita, mengelola kategori, mengunggah galeri foto/video, memperbarui profil, dan membaca pesan pengunjung tanpa akses pengaturan sistem.
            </p>
        </div>
    </div>
@endsection
