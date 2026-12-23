@extends('layouts.public')

@section('title', 'Galeri Proyek')

@section('content')
    {{-- Page Header & Filter Tabs --}}
    <section class="bg-white border-b border-slate-100 py-6 lg:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="max-w-2xl">
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">Galeri Proyek</h1>
                <p class="mt-1.5 text-base text-slate-600 leading-relaxed">
                    Dokumentasi foto implementasi lapangan dan video profil proyek bersama mitra instansi maupun perusahaan.
                </p>
            </div>

            {{-- Filter Tabs --}}
            <div role="tablist" aria-label="Filter Galeri"
                class="inline-flex flex-wrap items-center gap-1 rounded-xl border border-slate-200/80 bg-white p-1.5 self-start">
                <button type="button" data-gallery-filter="all"
                    class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-xs sm:text-sm font-semibold transition {{ $activeType === 'all' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    Semua
                </button>
                <button type="button" data-gallery-filter="photo"
                    class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-xs sm:text-sm font-semibold transition {{ $activeType === 'photo' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>
                    </svg>
                    Foto Dokumentasi
                </button>
                <button type="button" data-gallery-filter="video"
                    class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-xs sm:text-sm font-semibold transition {{ $activeType === 'video' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="10"/>
                        <polygon points="10 8 16 12 10 16 10 8"/>
                    </svg>
                    Video Proyek
                </button>
            </div>
        </div>
    </section>

    {{-- Gallery Grid --}}
    <section class="bg-slate-50/50 pt-6 pb-12 lg:pt-8 lg:pb-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($galleries->isEmpty())
                <div class="rounded-2xl bg-white border border-slate-200/80 p-12 text-center max-w-lg mx-auto">
                    <p class="text-sm text-slate-600">Belum ada dokumentasi foto atau video yang ditambahkan.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" data-gallery-grid>
                    @foreach ($galleries as $item)
                        @php
                            $mediaUrl = $item->mediaUrl();
                            $embedUrl = $item->embedVideoUrl();
                            $isHiddenByInitialFilter = $activeType !== 'all' && $item->type !== $activeType;
                        @endphp
                        <button type="button"
                            data-gallery-card
                            data-type="{{ $item->type }}"
                            data-title="{{ $item->title }}"
                            data-caption="{{ $item->caption ?? '' }}"
                            data-media="{{ $mediaUrl ?? '' }}"
                            data-video="{{ $item->video_url ?? '' }}"
                            data-embed="{{ $embedUrl ?? '' }}"
                            data-external-embed="{{ $item->isExternalEmbed() ? '1' : '0' }}"
                            class="{{ $isHiddenByInitialFilter ? 'hidden ' : '' }}text-left group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col focus:outline-none focus:ring-2 focus:ring-blue-500">
                            {{-- Top Thumbnail --}}
                            <div class="relative w-full aspect-[16/10] overflow-hidden {{ $item->isVideo() ? 'bg-slate-400' : 'bg-slate-100' }}">
                                @if ($mediaUrl)
                                    <img src="{{ $mediaUrl }}" alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300 {{ $item->isVideo() ? 'opacity-80' : '' }}">
                                @endif

                                @if ($item->isVideo())
                                    <div class="absolute inset-0 bg-slate-900/20 group-hover:bg-slate-900/30 transition flex items-center justify-center">
                                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-white text-blue-600 shadow-md group-hover:scale-110 transition">
                                            <svg class="w-5 h-5 ml-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <polygon points="8 5 19 12 8 19 8 5"/>
                                            </svg>
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Card Body --}}
                            <div class="p-5 flex-1 flex flex-col">
                                <span class="text-xs font-semibold text-blue-600">
                                    {{ $item->isVideo() ? 'Video Proyek' : 'Foto Dokumentasi' }}
                                </span>
                                <h2 class="mt-1.5 text-base font-bold text-slate-900 leading-snug group-hover:text-blue-600 transition">
                                    {{ $item->title }}
                                </h2>
                                @if ($item->caption)
                                    <p class="mt-2 text-sm text-slate-500 leading-relaxed line-clamp-2">
                                        {{ $item->caption }}
                                    </p>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Modal Preview --}}
    <div id="gallery-modal" role="dialog" aria-modal="true" aria-labelledby="gallery-modal-title"
        class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-900/75 backdrop-blur-xs">
        <div class="relative w-full max-w-3xl rounded-2xl bg-white shadow-2xl overflow-hidden border border-slate-200">
            <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-slate-100">
                <div>
                    <span id="gallery-modal-badge" class="text-xs font-semibold text-blue-600"></span>
                    <h3 id="gallery-modal-title" class="text-base sm:text-lg font-bold text-slate-900"></h3>
                </div>
                <button type="button" id="gallery-modal-close" aria-label="Tutup pratinjau"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50 hover:text-slate-900 transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div id="gallery-modal-stage" class="bg-slate-950 aspect-[16/9] w-full flex items-center justify-center overflow-hidden">
                {{-- Populated dynamically via JS --}}
            </div>

            <div class="px-5 py-4 bg-white">
                <p id="gallery-modal-caption" class="text-sm text-slate-600 leading-relaxed"></p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('[data-gallery-filter]');
    const cards = document.querySelectorAll('[data-gallery-card]');
    const modal = document.getElementById('gallery-modal');
    const modalClose = document.getElementById('gallery-modal-close');
    const modalBadge = document.getElementById('gallery-modal-badge');
    const modalTitle = document.getElementById('gallery-modal-title');
    const modalStage = document.getElementById('gallery-modal-stage');
    const modalCaption = document.getElementById('gallery-modal-caption');

    const activeClasses = ['bg-blue-600', 'text-white', 'shadow-xs'];
    const inactiveClasses = ['text-slate-600', 'hover:bg-slate-50', 'hover:text-slate-900'];

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const selected = btn.getAttribute('data-gallery-filter');

            filterButtons.forEach((other) => {
                const isActive = other === btn;
                activeClasses.forEach((cls) => other.classList.toggle(cls, isActive));
                inactiveClasses.forEach((cls) => other.classList.toggle(cls, !isActive));
            });

            cards.forEach((card) => {
                const cardType = card.getAttribute('data-type');
                const visible = selected === 'all' || cardType === selected;
                card.classList.toggle('hidden', !visible);
            });
        });
    });

    const closeModal = () => {
        modal.classList.add('hidden');
        modalStage.innerHTML = '';
        document.body.classList.remove('overflow-hidden');
    };

    cards.forEach((card) => {
        card.addEventListener('click', () => {
            const type = card.getAttribute('data-type');
            const title = card.getAttribute('data-title') || '';
            const caption = card.getAttribute('data-caption') || '';
            const media = card.getAttribute('data-media') || '';
            const videoUrl = card.getAttribute('data-video') || '';
            const embedUrl = card.getAttribute('data-embed') || '';
            const isExternalEmbed = card.getAttribute('data-external-embed') === '1';

            modalBadge.textContent = type === 'video' ? 'Video Proyek' : 'Foto Dokumentasi';
            modalTitle.textContent = title;
            modalCaption.textContent = caption;
            modalStage.innerHTML = '';

            if (type === 'video') {
                if (isExternalEmbed && embedUrl) {
                    const iframe = document.createElement('iframe');
                    iframe.src = embedUrl;
                    iframe.title = title;
                    iframe.className = 'w-full h-full border-0';
                    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                    iframe.allowFullscreen = true;
                    modalStage.appendChild(iframe);
                } else if (videoUrl || media) {
                    const video = document.createElement('video');
                    video.src = videoUrl || media;
                    video.controls = true;
                    video.className = 'w-full h-full object-contain';
                    modalStage.appendChild(video);
                }
            } else if (media) {
                const img = document.createElement('img');
                img.src = media;
                img.alt = title;
                img.className = 'w-full h-full object-contain bg-slate-100';
                modalStage.appendChild(img);
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    modalClose?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
</script>
@endpush
