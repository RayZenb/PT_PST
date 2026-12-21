@extends('layouts.admin')

@section('title', 'Kategori Berita')
@section('page_title', 'Manajemen Berita & Kategori')

@section('content')
    {{-- Sub-nav Berita & Kategori --}}
    <div class="mb-5 inline-flex items-center gap-1 rounded-xl border border-slate-200/90 bg-white p-1 shadow-2xs">
        <a href="{{ route('admin.news.index') }}"
            class="rounded-lg px-3.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
            Daftar Berita
        </a>
        <a href="{{ route('admin.categories.index') }}"
            class="rounded-lg bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-2xs">
            Kelola Kategori
        </a>
    </div>

    {{-- Header & Filter Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 p-5 sm:p-6 shadow-2xs mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center gap-2 w-full sm:max-w-sm">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" d="m21 21-4.3-4.3"/>
                    </svg>
                </span>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau slug kategori..."
                    class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}"
                    class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.categories.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
            </svg>
            <span>Tambah Kategori</span>
        </a>
    </div>

    {{-- Table Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        @if ($categories->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm font-semibold text-slate-900">Belum ada kategori ditemukan</p>
                <p class="mt-1 text-xs text-slate-500">Tambahkan kategori baru untuk mengelompokkan berita.</p>
            </div>
        @else
            <div data-lenis-prevent class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Nama Kategori</th>
                            <th class="px-5 py-3.5">URL Slug</th>
                            <th class="px-5 py-3.5">Jumlah Artikel</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-4 font-semibold text-[#06466C]">
                                    {{ $category->name }}
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500 font-mono">
                                    /berita?kategori={{ $category->slug }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 px-2.5 py-0.5 text-xs font-semibold">
                                        {{ $category->news_count }} berita
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.categories.edit', $category->encryptedId()) }}" title="Edit Kategori" aria-label="Edit Kategori"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-blue-600 transition">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                        </a>
                                        <button type="button"
                                            title="Hapus Kategori"
                                            aria-label="Hapus Kategori"
                                            data-confirm-delete
                                            data-action="{{ route('admin.categories.destroy', $category->encryptedId()) }}"
                                            data-message="Hapus kategori '{{ $category->name }}'?{{ $category->news_count > 0 ? ' Sebanyak '.$category->news_count.' berita di kategori ini juga akan ikut terhapus.' : '' }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 transition cursor-pointer">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $categories->links('components.pagination') }}
                </div>
            @endif
        @endif
    </div>
@endsection
