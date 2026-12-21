@extends('layouts.admin')

@section('title', 'Pesan Pengunjung')
@section('page_title', 'Pesan Pengunjung')

@section('content')
    @php
        $selectedToken = (string) request()->query('selected', '');
        $activeMessage = $messages->first(fn ($m) => $m->encryptedId() === $selectedToken) ?? $messages->first();
    @endphp

    {{-- Top Filter Bar Card --}}
    <div class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 shadow-2xs mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.messages.index') }}" class="flex items-center gap-2 w-full lg:w-72">
            @if ($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" d="m21 21-4.3-4.3"/>
                    </svg>
                </span>
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari pengirim atau subjek..."
                    class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
        </form>

        <div class="inline-flex items-center gap-1 rounded-xl border border-slate-200/80 bg-slate-50/70 p-1 self-start lg:self-auto">
            <a href="{{ route('admin.messages.index', array_filter(['q' => $search !== '' ? $search : null])) }}"
                class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $status === 'all' ? 'bg-white text-[#06466C] shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                Semua
            </a>
            <a href="{{ route('admin.messages.index', array_filter(['status' => 'unread', 'q' => $search !== '' ? $search : null])) }}"
                class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $status === 'unread' ? 'bg-white text-[#06466C] shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                Belum Dibaca
            </a>
            <a href="{{ route('admin.messages.index', array_filter(['status' => 'read', 'q' => $search !== '' ? $search : null])) }}"
                class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition {{ $status === 'read' ? 'bg-white text-[#06466C] shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                Sudah Dibaca
            </a>
        </div>
    </div>

    @if ($messages->isEmpty())
        <div class="rounded-2xl bg-white border border-slate-200/80 p-12 text-center shadow-2xs">
            <p class="text-sm font-semibold text-slate-900">Tidak ada pesan ditemukan</p>
            <p class="mt-1 text-xs text-slate-500">Pesan dari formulir kontak website akan muncul di sini.</p>
        </div>
    @else
        {{-- Split 2-Column Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Left Column: Message List --}}
            <div class="lg:col-span-6 rounded-2xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
                <div data-lenis-prevent class="overflow-x-auto lg:max-h-[calc(100vh-13rem)] lg:overflow-y-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50/70 text-left text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Pengirim</th>
                                <th class="px-4 py-3">Subjek</th>
                                <th class="px-4 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($messages as $message)
                                @php
                                    $isSelected = $activeMessage && $activeMessage->id === $message->id;
                                    $selectUrl = route('admin.messages.index', array_filter([
                                        'status' => $status !== 'all' ? $status : null,
                                        'q' => $search !== '' ? $search : null,
                                        'page' => request()->query('page'),
                                        'selected' => $message->encryptedId(),
                                    ]));
                                @endphp
                                <tr class="transition {{ $isSelected ? 'bg-blue-50/70' : 'hover:bg-slate-50/70' }}">
                                    <td class="px-4 py-3.5 align-top">
                                        <a href="{{ $selectUrl }}" class="block">
                                            <p class="font-semibold text-[#06466C]">{{ $message->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $message->company ?: $message->email }}</p>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3.5 align-top">
                                        <a href="{{ $selectUrl }}" class="block">
                                            <p class="font-medium text-slate-800 line-clamp-2">{{ $message->subject }}</p>
                                            <p class="mt-0.5 text-[11px] text-slate-400">
                                                {{ $message->created_at->locale('id')->translatedFormat('d M Y') }}
                                            </p>
                                        </a>
                                    </td>
                                    <td class="px-4 py-3.5 align-top text-right whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $message->is_read ? 'text-emerald-600' : 'text-amber-600' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $message->is_read ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                            {{ $message->is_read ? 'Dibaca' : 'Belum Dibaca' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($messages->hasPages())
                    <div class="px-4 py-3.5 border-t border-slate-100">
                        {{ $messages->links('components.pagination') }}
                    </div>
                @endif
            </div>

            {{-- Right Column: Detail Panel --}}
            @if ($activeMessage)
                @php
                    $waDigits = preg_replace('/\D+/', '', (string) $activeMessage->phone);
                    if ($waDigits !== '' && str_starts_with($waDigits, '0')) {
                        $waDigits = '62'.substr($waDigits, 1);
                    }
                    $waUrl = $waDigits !== '' ? 'https://wa.me/'.$waDigits : null;
                @endphp
                <div class="lg:col-span-6 rounded-2xl bg-white border border-slate-200/80 shadow-2xs p-6 space-y-5 lg:sticky lg:top-20">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="inline-flex items-center gap-1.5 font-semibold {{ $activeMessage->is_read ? 'text-emerald-600' : 'text-amber-600' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $activeMessage->is_read ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ $activeMessage->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                </span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-500">
                                    {{ $activeMessage->created_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            </div>
                            <h2 class="mt-2 text-lg font-bold text-[#06466C] leading-snug">{{ $activeMessage->subject }}</h2>
                        </div>

                        <button type="button"
                            title="Hapus Pesan"
                            aria-label="Hapus Pesan"
                            data-confirm-delete
                            data-action="{{ route('admin.messages.destroy', $activeMessage->encryptedId()) }}"
                            data-message="Hapus pesan dari '{{ $activeMessage->name }}'?"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Sender Metadata Box --}}
                    <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                        <div>
                            <p class="text-slate-400 font-medium">Pengirim</p>
                            <p class="mt-0.5 font-semibold text-[#06466C]">{{ $activeMessage->name }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-medium">Instansi</p>
                            <p class="mt-0.5 font-semibold text-slate-700">{{ $activeMessage->company ?: '-' }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-slate-400 font-medium">Email</p>
                            <a href="mailto:{{ $activeMessage->email }}" class="mt-0.5 block font-medium text-blue-600 hover:underline truncate">
                                {{ $activeMessage->email }}
                            </a>
                        </div>
                        <div>
                            <p class="text-slate-400 font-medium">WhatsApp / Telepon</p>
                            <p class="mt-0.5 font-medium text-slate-700">{{ $activeMessage->phone ?: '-' }}</p>
                        </div>
                    </div>

                    {{-- Message Body --}}
                    <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ $activeMessage->message }}
                    </div>

                    {{-- Action Footer --}}
                    <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2.5">
                        <form method="POST" action="{{ route('admin.messages.toggle-read', $activeMessage->encryptedId()) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition cursor-pointer">
                                <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/>
                                </svg>
                                <span>{{ $activeMessage->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}</span>
                            </button>
                        </form>

                        <div class="flex flex-wrap items-center gap-2">
                            @if ($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition">
                                    Hubungi WhatsApp
                                </a>
                            @endif

                            <a href="mailto:{{ $activeMessage->email }}?subject={{ rawurlencode('Re: '.$activeMessage->subject) }}"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white shadow-xs transition">
                                Balas via Email
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
@endsection
