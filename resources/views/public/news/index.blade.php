@extends('layouts.public')

@section('title', 'Berita & Artikel')

@section('content')
    {{-- Header & Filter Bar --}}
    <section class="bg-white border-b border-slate-100 py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">Berita &amp; Artikel</h1>
                <p class="mt-3 text-base text-slate-600 leading-relaxed">
                    Wawasan implementasi ERP, transformasi pemerintahan digital, dan panduan praktis bagi pelaku usaha Indonesia.
                </p>
            </div>

            <div class="mt-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                {{-- Category Filter Pills --}}
                <div class="inline-flex flex-wrap items-center gap-1 rounded-xl border border-slate-200/80 bg-white p-1 self-start">
                    <a href="{{ route('news.index', $search !== '' ? ['q' => $search] : []) }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition {{ $categorySlug === '' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('news.index', array_filter(['kategori' => $category->slug, 'q' => $search !== '' ? $search : null])) }}"
                            class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition {{ $categorySlug === $category->slug ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                {{-- Search Form --}}
                <form method="GET" action="{{ route('news.index') }}" class="w-full md:w-72 relative">
                    @if ($categorySlug !== '')
                        <input type="hidden" name="kategori" value="{{ $categorySlug }}">
                    @endif
                    <label for="news-search" class="sr-only">Cari artikel</label>
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" d="m21 21-4.3-4.3"/>
                        </svg>
                    </span>
                    <input id="news-search" type="search" name="q" value="{{ $search }}"
                        placeholder="Cari artikel..."
                        class="w-full rounded-xl border border-slate-200/90 bg-white pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </form>
            </div>
        </div>
    </section>

    {{-- Articles Grid --}}
    <section class="bg-slate-50/50 py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($search !== '' || $categorySlug !== '')
                <div class="mb-6 flex flex-wrap items-center justify-between gap-2 text-sm text-slate-600">
                    <p>
                        Menampilkan <span class="font-semibold text-slate-900">{{ $news->total() }}</span> artikel
                        @if ($search !== '')
                            untuk kata kunci "<span class="font-semibold text-slate-900">{{ $search }}</span>"
                        @endif
                    </p>
                    <a href="{{ route('news.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        Reset filter
                    </a>
                </div>
            @endif

            @if ($news->isEmpty())
                <div class="rounded-2xl bg-white border border-slate-200/80 p-12 text-center max-w-lg mx-auto">
                    <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" d="m21 21-4.3-4.3"/>
                        </svg>
                    </div>
                    <h2 class="mt-4 text-lg font-bold text-slate-900">Artikel tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Belum ada artikel yang sesuai dengan filter atau kata kunci pencarian Anda.
                    </p>
                    <a href="{{ route('news.index') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-xl bg-amber-400 hover:bg-amber-300 px-4 py-2 text-sm font-semibold text-[#06466C] transition">
                        Lihat Semua Artikel
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($news as $article)
                        <x-news-card :article="$article" />
                    @endforeach
                </div>

                @if ($news->hasPages())
                    <div class="mt-12">
                        {{ $news->links('components.pagination') }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
