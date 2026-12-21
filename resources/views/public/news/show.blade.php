@extends('layouts.public')

@section('title', $article->title)
@section('meta_description', $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 155))

@section('content')
    <article class="bg-white py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-blue-600 transition">Berita</a>
                @if ($article->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('news.index', ['kategori' => $article->category->slug]) }}" class="hover:text-blue-600 transition">
                        {{ $article->category->name }}
                    </a>
                @endif
            </nav>

            {{-- Article Header --}}
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    @if ($article->category)
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                            {{ $article->category->name }}
                        </span>
                    @endif
                    @if ($article->published_at)
                        <time datetime="{{ $article->published_at->toDateString() }}" class="text-xs sm:text-sm text-slate-500">
                            {{ $article->published_at->locale('id')->translatedFormat('d F Y') }}
                        </time>
                    @endif
                    @if ($article->user)
                        <span class="text-xs sm:text-sm text-slate-400">&bull;</span>
                        <span class="text-xs sm:text-sm text-slate-600">Oleh <strong class="font-semibold text-slate-800">{{ $article->user->name }}</strong></span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 tracking-tight leading-tight break-words">
                    {{ $article->title }}
                </h1>

                @if ($article->excerpt)
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed break-words">
                        {{ $article->excerpt }}
                    </p>
                @endif
            </div>

            {{-- Featured Thumbnail --}}
            @if ($article->thumbnailUrl())
                <div class="mt-8 rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-100 aspect-[16/9]">
                    <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            {{-- Article Body --}}
            <div class="mt-8 space-y-5 text-base text-slate-700 leading-relaxed [overflow-wrap:anywhere] [&>p]:leading-relaxed [&>h2]:text-xl [&>h2]:font-bold [&>h2]:text-slate-900 [&>h2]:pt-3 [&>ul]:list-disc [&>ul]:pl-5 [&>ol]:list-decimal [&>ol]:pl-5 [&_img]:max-w-full [&_img]:h-auto [&_a]:text-blue-600 [&_a]:underline">
                {!! str_contains($article->content, '<') ? $article->content : nl2br(e($article->content)) !!}
            </div>

            {{-- Back & CTA Strip --}}
            <div class="mt-12 pt-8 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <a href="{{ route('news.index') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-blue-600 transition">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke Daftar Berita
                </a>

                <a href="{{ route('contact.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 px-5 py-2.5 text-sm font-semibold text-[#06466C] transition">
                    Konsultasikan Proyek Anda
                </a>
            </div>
        </div>
    </article>

    {{-- Related News --}}
    @if ($relatedNews->isNotEmpty())
        <section class="bg-slate-50/70 border-t border-slate-100 py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Artikel Terkait Lainnya</h2>
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedNews as $related)
                        <x-news-card :article="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
