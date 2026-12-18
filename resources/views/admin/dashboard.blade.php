@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Statistik')

@section('content')
    {{-- 4 KPI Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        {{-- Card 1: Total Berita --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-semibold text-slate-600 leading-snug">Total Berita (Published /<br>Draft)</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-3">
                <span data-kpi-counter="{{ $stats['news_total'] }}" class="text-3xl font-bold text-[#0B162C]">{{ $stats['news_total'] }}</span>
                <span class="text-xs text-slate-500 leading-snug">
                    {{ $stats['news_published'] }} Published / {{ $stats['news_draft'] }} Draft
                </span>
            </div>
        </div>

        {{-- Card 2: Total Kategori --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-semibold text-slate-600 leading-snug">Total Kategori</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 0 1 0 2.828l-7 7a2 2 0 0 1-2.828 0l-7-7A1.994 1.994 0 0 1 3 12V7a4 4 0 0 1 4-4z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-3">
                <span data-kpi-counter="{{ $stats['categories_total'] }}" class="text-3xl font-bold text-[#0B162C]">{{ $stats['categories_total'] }}</span>
                <span class="text-xs text-slate-500 leading-snug">
                    Kategori artikel aktif
                </span>
            </div>
        </div>

        {{-- Card 3: Item Galeri --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-semibold text-slate-600 leading-snug">Item Galeri (Foto &amp;<br>Video)</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-3">
                <span data-kpi-counter="{{ $stats['galleries_total'] }}" class="text-3xl font-bold text-[#0B162C]">{{ $stats['galleries_total'] }}</span>
                <span class="text-xs text-slate-500 leading-snug">
                    {{ $stats['galleries_photo'] }} Foto &amp; {{ $stats['galleries_video'] }} Video
                </span>
            </div>
        </div>

        {{-- Card 4: Pesan Masuk Belum Dibaca --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-semibold text-slate-600 leading-snug">Pesan Masuk Belum<br>Dibaca</p>
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600 shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline gap-3">
                <span data-kpi-counter="{{ $stats['messages_unread'] }}" class="text-3xl font-bold text-[#0B162C]">{{ $stats['messages_unread'] }}</span>
                <span class="text-xs text-slate-500 leading-snug">
                    Dari total {{ $stats['messages_total'] }} pesan masuk
                </span>
            </div>
        </div>
    </div>

    {{-- Middle Card: Ringkasan Aktivitas & Konten --}}
    @php
        $chartItems = [
            ['label' => 'Published', 'value' => $stats['news_published'], 'secondary' => $stats['news_draft'], 'color' => 'bg-blue-600', 'secColor' => 'bg-[#0B162C]'],
            ['label' => 'Kategori', 'value' => $stats['categories_total'], 'secondary' => 0, 'color' => 'bg-blue-600', 'secColor' => 'bg-[#0B162C]'],
            ['label' => 'Foto', 'value' => $stats['galleries_photo'], 'secondary' => $stats['galleries_video'], 'color' => 'bg-blue-600', 'secColor' => 'bg-[#0B162C]'],
            ['label' => 'Pesan', 'value' => $stats['messages_total'], 'secondary' => $stats['messages_unread'], 'color' => 'bg-blue-600', 'secColor' => 'bg-[#0B162C]'],
        ];
        $maxChartVal = max(1, collect($chartItems)->flatMap(fn ($i) => [$i['value'], $i['secondary']])->max());
    @endphp
    <div class="mt-6 grid grid-cols-1 xl:grid-cols-12 gap-6">
        <section class="xl:col-span-7 rounded-2xl bg-white border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#0B162C]">Ringkasan Konten &amp; Aktivitas</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Perbandingan jumlah konten publikasi, galeri, dan pesan masuk saat ini.</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-600 shrink-0">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-sm bg-blue-600"></span>
                        Utama
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-sm bg-[#0B162C]"></span>
                        Sekunder
                    </span>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-100">
                <div class="h-44 flex items-end justify-around gap-4 px-2">
                    @foreach ($chartItems as $bar)
                        @php
                            $primaryPct = max(8, (int) round(($bar['value'] / $maxChartVal) * 100));
                            $secondaryPct = $bar['secondary'] > 0 ? max(8, (int) round(($bar['secondary'] / $maxChartVal) * 100)) : 0;
                        @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full max-w-[72px] h-full flex items-end justify-center gap-1.5">
                                <div class="w-6 sm:w-7 rounded-t-lg {{ $bar['color'] }} transition-all relative group"
                                    style="height: {{ $primaryPct }}%;"
                                    title="{{ $bar['label'] }}: {{ $bar['value'] }}">
                                    <span class=" -top-5 left-1/2 -translate-x-1/2 absolute text-[11px] font-semibold text-slate-600">{{ $bar['value'] }}</span>
                                </div>
                                @if ($bar['secondary'] > 0)
                                    <div class="w-6 sm:w-7 rounded-t-lg {{ $bar['secColor'] }} transition-all relative"
                                        style="height: {{ $secondaryPct }}%;"
                                        title="Sekunder: {{ $bar['secondary'] }}">
                                        <span class="-top-5 left-1/2 -translate-x-1/2 absolute text-[11px] font-semibold text-slate-500">{{ $bar['secondary'] }}</span>
                                    </div>
                                @endif
                            </div>
                            <span class="text-xs font-medium text-slate-500">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Berita Terbaru Compact Card --}}
        <section class="xl:col-span-5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-[#0B162C]">Berita Terbaru</h2>
                    <p class="text-xs text-slate-500">Artikel terakhir yang ditambahkan</p>
                </div>
                <a href="{{ route('admin.news.create') }}"
                    class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 px-3 py-1.5 text-xs font-semibold text-white transition">
                    + Tambah
                </a>
            </div>

            @if ($recentNews->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">Belum ada berita.</div>
            @else
                <div class="divide-y divide-slate-100 flex-1">
                    @foreach ($recentNews as $article)
                        <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                            <div class="min-w-0">
                                <a href="{{ route('admin.news.edit', $article->encryptedId()) }}"
                                    class="block text-sm font-semibold text-slate-900 hover:text-blue-600 truncate">
                                    {{ $article->title }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500 truncate">
                                    {{ $article->category->name ?? '-' }} &bull; {{ $article->created_at->locale('id')->translatedFormat('d M Y') }}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold shrink-0 {{ $article->status === 'published' ? 'text-emerald-600' : 'text-amber-600' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $article->status === 'published' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ ucfirst($article->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- Bottom Card: Pesan Terbaru --}}
    <section class="mt-6 rounded-2xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#0B162C]">Pesan Terbaru</h2>
                <p class="text-xs text-slate-500">Permintaan konsultasi dan pesan pengunjung dari formulir kontak website.</p>
            </div>
            <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}"
                class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                {{ $stats['messages_unread'] }} Belum Dibaca
            </a>
        </div>

        @if ($recentMessages->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">Belum ada pesan masuk.</div>
        @else
            <div data-lenis-prevent class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/60 text-left text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Pengirim</th>
                            <th class="px-6 py-3">Subjek</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentMessages as $msg)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-3.5">
                                    <div class="font-semibold text-[#0B162C]">{{ $msg->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $msg->email }}</div>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700 max-w-md">
                                    <span class="line-clamp-1">{{ $msg->subject }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $msg->created_at->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $msg->is_read ? 'text-emerald-600' : 'text-amber-600' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $msg->is_read ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $msg->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.messages.show', $msg->encryptedId()) }}"
                                        class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                                        {{ $msg->is_read ? 'Detail' : 'Balas' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
