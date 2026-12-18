@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('page_title', 'Manajemen Berita')

@section('content')
    {{-- Sub-nav Berita & Kategori --}}
    <div class="mb-5 inline-flex items-center gap-1 rounded-xl border border-slate-200/90 bg-white p-1 shadow-2xs">
        <a href="{{ route('admin.news.index') }}"
            class="rounded-lg bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white shadow-2xs">
            Daftar Berita
        </a>
        <a href="{{ route('admin.categories.index') }}"
            class="rounded-lg px-3.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
            Kelola Kategori
        </a>
    </div>

    {{-- Header & Filter Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 p-5 sm:p-6 shadow-2xs mb-5 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-[#0B162C]">Daftar Artikel &amp; Berita</h2>
                <p class="mt-0.5 text-xs text-slate-500">Kelola publikasi berita, kategori teknologi, dan draf artikel sebelum tayang ke website.</p>
            </div>

            <a href="{{ route('admin.news.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                </svg>
                <span>Tambah Berita</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative flex-1 min-w-[220px] sm:max-w-xs">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" d="m21 21-4.3-4.3"/>
                        </svg>
                    </span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau slug..."
                        class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                @if ($status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif

                <select name="category_id" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $cat->id === $categoryId ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-700 transition cursor-pointer">
                    Cari
                </button>
            </div>

            {{-- Status Filter Tabs --}}
            <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200/80 bg-slate-50/70 p-1 self-start lg:self-auto">
                <a href="{{ route('admin.news.index', array_filter(['q' => $search !== '' ? $search : null, 'category_id' => $categoryId !== '' ? $categoryId : null])) }}"
                    class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $status === '' ? 'bg-blue-600 text-white shadow-2xs' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}">
                    Semua
                </a>
                <a href="{{ route('admin.news.index', array_filter(['status' => 'published', 'q' => $search !== '' ? $search : null, 'category_id' => $categoryId !== '' ? $categoryId : null])) }}"
                    class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $status === 'published' ? 'bg-blue-600 text-white shadow-2xs' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}">
                    Published
                </a>
                <a href="{{ route('admin.news.index', array_filter(['status' => 'draft', 'q' => $search !== '' ? $search : null, 'category_id' => $categoryId !== '' ? $categoryId : null])) }}"
                    class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $status === 'draft' ? 'bg-blue-600 text-white shadow-2xs' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}">
                    Draft
                </a>
            </div>
        </form>
    </div>

    {{-- Table Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        @if ($news->isEmpty())
            <div class="p-12 text-center">
                <p class="text-sm font-semibold text-slate-900">Tidak ada berita yang cocok</p>
                <p class="mt-1 text-xs text-slate-500">Coba ubah filter pencarian atau tulis artikel baru.</p>
            </div>
        @else
            <div data-lenis-prevent class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Thumbnail</th>
                            <th class="px-5 py-3.5">Judul &amp; URL Slug</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Penulis</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($news as $item)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-5 py-4">
                                    <div class="h-11 w-16 rounded-lg bg-slate-100 border border-slate-200/80 overflow-hidden flex items-center justify-center shrink-0">
                                        @if ($item->thumbnailUrl())
                                            <img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <path d="m21 15-5-5L5 21"/>
                                            </svg>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 max-w-xs">
                                    <p class="font-semibold text-[#0B162C] leading-snug line-clamp-2">{{ $item->title }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400 truncate">/berita/{{ $item->slug }}</p>
                                </td>
                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $item->category->name ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $item->user->name ?? '-' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $item->status === 'published' ? 'text-emerald-600' : 'text-amber-600' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $item->status === 'published' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $item->status === 'published' ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ ($item->published_at ?? $item->created_at)->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.news.edit', $item->encryptedId()) }}" title="Edit Berita" aria-label="Edit Berita"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-blue-600 transition">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                        </a>
                                        <button type="button"
                                            title="Hapus Berita"
                                            aria-label="Hapus Berita"
                                            data-confirm-delete
                                            data-action="{{ route('admin.news.destroy', $item->encryptedId()) }}"
                                            data-message="Hapus berita '{{ $item->title }}'? Tindakan ini tidak dapat dibatalkan."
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

            @if ($news->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $news->links('components.pagination') }}
                </div>
            @endif
        @endif
    </div>
@endsection
