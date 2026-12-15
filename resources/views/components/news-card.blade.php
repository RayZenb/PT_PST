@props(['article'])

<article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
    <a href="{{ route('news.show', $article->slug) }}" class="block aspect-[16/10] bg-slate-100 overflow-hidden">
        @if ($article->thumbnailUrl())
            <img src="{{ $article->thumbnailUrl() }}" alt="{{ $article->title }}"
                class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-blue-50 text-slate-400">
                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <path d="m21 15-5-5L5 21"/>
                </svg>
            </div>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2">
            @if ($article->category)
                <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600">
                    {{ $article->category->name }}
                </span>
            @endif
            @if ($article->published_at)
                <time datetime="{{ $article->published_at->toDateString() }}" class="text-xs text-slate-400">
                    {{ $article->published_at->locale('id')->translatedFormat('d M Y') }}
                </time>
            @endif
        </div>

        <h3 class="mt-3 text-base font-bold text-slate-900 leading-snug group-hover:text-blue-600 transition">
            <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
        </h3>

        @if ($article->excerpt)
            <p class="mt-2 text-sm text-slate-500 leading-relaxed line-clamp-3 flex-1">
                {{ $article->excerpt }}
            </p>
        @else
            <div class="flex-1"></div>
        @endif

        <div class="mt-4 pt-3 border-t border-slate-100">
            <a href="{{ route('news.show', $article->slug) }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700 transition">
                Baca Selengkapnya
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>
