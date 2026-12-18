@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('page_title', 'Detail Pesan Pengunjung')

@section('content')
    @php
        $waDigits = preg_replace('/\D+/', '', (string) $message->phone);
        if ($waDigits !== '' && str_starts_with($waDigits, '0')) {
            $waDigits = '62'.substr($waDigits, 1);
        }
        $waUrl = $waDigits !== '' ? 'https://wa.me/'.$waDigits : null;
    @endphp

    <div class="max-w-3xl">
        <div class="mb-5 flex items-center justify-between gap-4">
            <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                &larr; Kembali ke Daftar Pesan
            </a>

            <button type="button"
                data-confirm-delete
                data-action="{{ route('admin.messages.destroy', $message->encryptedId()) }}"
                data-message="Hapus pesan dari '{{ $message->name }}'?"
                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-600 transition cursor-pointer">
                Hapus Pesan
            </button>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-2xs p-6 sm:p-8 space-y-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1.5 font-semibold {{ $message->is_read ? 'text-emerald-600' : 'text-amber-600' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $message->is_read ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        {{ $message->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                    </span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-slate-500">{{ $message->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</span>
                </div>
                <h2 class="mt-2 text-xl font-bold text-[#0B162C]">{{ $message->subject }}</h2>
            </div>

            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs font-medium text-slate-400">Pengirim</p>
                    <p class="mt-0.5 font-semibold text-[#0B162C]">{{ $message->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400">Instansi / Perusahaan</p>
                    <p class="mt-0.5 font-medium text-slate-700">{{ $message->company ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400">Email</p>
                    <a href="mailto:{{ $message->email }}" class="mt-0.5 inline-block font-medium text-blue-600 hover:underline">
                        {{ $message->email }}
                    </a>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-400">Nomor Telepon / WhatsApp</p>
                    <p class="mt-0.5 font-medium text-slate-700">{{ $message->phone ?: '-' }}</p>
                </div>
            </div>

            <div class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $message->message }}
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <form method="POST" action="{{ route('admin.messages.toggle-read', $message->encryptedId()) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 transition cursor-pointer">
                        {{ $message->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                            class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 transition">
                            Hubungi WhatsApp
                        </a>
                    @endif
                    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}"
                        class="rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs sm:text-sm font-semibold text-white shadow-xs transition">
                        Balas via Email
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
