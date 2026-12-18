@extends('layouts.admin')

@section('title', 'Galeri Foto & Video')
@section('page_title', 'Galeri Foto & Video')

@section('content')
    {{-- Top Filter Bar Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 shadow-2xs mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 flex-1">
            <form method="GET" action="{{ route('admin.galleries.index') }}" class="flex items-center gap-2 w-full sm:w-64">
                @if ($type !== 'all')
                    <input type="hidden" name="type" value="{{ $type }}">
                @endif
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" d="m21 21-4.3-4.3"/>
                        </svg>
                    </span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul foto atau video..."
                        class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
            </form>

            {{-- Filter Tabs --}}
            <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200/80 bg-slate-50/70 p-1">
                <a href="{{ route('admin.galleries.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                    class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $type === 'all' ? 'bg-white text-[#0B162C] shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Semua
                </a>
                <a href="{{ route('admin.galleries.index', array_filter(['type' => 'photo', 'q' => $search !== '' ? $search : null])) }}"
                    class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $type === 'photo' ? 'bg-white text-[#0B162C] shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Foto
                </a>
                <a href="{{ route('admin.galleries.index', array_filter(['type' => 'video', 'q' => $search !== '' ? $search : null])) }}"
                    class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $type === 'video' ? 'bg-white text-[#0B162C] shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Video
                </a>
            </div>
        </div>

        <a href="{{ route('admin.galleries.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="17 8 12 3 7 8"/>
                <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            <span>Unggah Media</span>
        </a>
    </div>

    @if ($galleries->isEmpty())
        <div class="rounded-2xl bg-white border border-slate-200/80 p-12 text-center shadow-2xs">
            <p class="text-sm font-semibold text-slate-900">Belum ada item galeri</p>
            <p class="mt-1 text-xs text-slate-500">Tambahkan dokumentasi foto atau video proyek untuk ditampilkan di website.</p>
        </div>
    @else
        {{-- 4-Column Responsive Card Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach ($galleries as $item)
                @php
                    $mediaUrl = $item->mediaUrl();
                    $isUploadedVideo = $item->isVideo() && \App\Support\PublicFileStorage::isVideoPath($item->file_path);
                @endphp
                <div class="rounded-2xl bg-white border border-slate-200/80 shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden flex flex-col">
                    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden flex items-center justify-center">
                        @if ($isUploadedVideo && $mediaUrl)
                            <video src="{{ $mediaUrl }}" class="h-full w-full object-cover" muted></video>
                        @elseif ($mediaUrl)
                            <img src="{{ $mediaUrl }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="text-slate-400 text-center p-4">
                                <svg class="w-9 h-9 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polygon points="10 8 16 12 10 16 10 8"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Top-Left Type Pill --}}
                        <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1.5 rounded-lg bg-[#0B162C]/85 backdrop-blur-xs px-2.5 py-1 text-[11px] font-semibold text-white">
                            @if ($item->isVideo())
                                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="23 7 16 12 23 17 23 7"/>
                                    <rect x="1" y="5" width="15" height="14" rx="2"/>
                                </svg>
                                Video
                            @else
                                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <path d="m21 15-5-5L5 21"/>
                                </svg>
                                Foto
                            @endif
                        </span>
                    </div>

                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-[11px] font-semibold text-blue-600">
                            {{ $item->isVideo() ? 'Video Proyek' : 'Foto Dokumentasi' }}
                        </span>
                        <h3 class="mt-1 text-sm font-bold text-[#0B162C] leading-snug line-clamp-2">{{ $item->title }}</h3>

                        @if ($item->caption)
                            <p class="mt-1.5 text-xs text-slate-500 line-clamp-2 flex-1">{{ $item->caption }}</p>
                        @else
                            <div class="flex-1"></div>
                        @endif

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Tayang
                            </span>

                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.galleries.edit', $item->encryptedId()) }}" title="Edit Galeri" aria-label="Edit Galeri"
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 hover:text-blue-600 transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                                <button type="button"
                                    title="Hapus Galeri"
                                    aria-label="Hapus Galeri"
                                    data-confirm-delete
                                    data-action="{{ route('admin.galleries.destroy', $item->encryptedId()) }}"
                                    data-message="Hapus item galeri '{{ $item->title }}'? Tindakan ini tidak dapat dibatalkan."
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($galleries->hasPages())
            <div class="mt-8">
                {{ $galleries->links('components.pagination') }}
            </div>
        @endif
    @endif
@endsection
