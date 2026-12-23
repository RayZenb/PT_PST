@extends('layouts.public')

@section('title', 'Hubungi Kami')

@section('content')
    @php
        $socialLinks = $siteSetting->socialLinks();
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($siteSetting->address ?? $siteSetting->company_name);
    @endphp

    {{-- Header --}}
    <section class="bg-white border-b border-slate-100 py-6 lg:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">Hubungi Kami</h1>
                <p class="mt-2 text-base text-slate-600 leading-relaxed">
                    Diskusikan kebutuhan sistem informasi, ERP, jaringan, atau acara korporat Anda bersama tim kami. Respons maksimal dalam 1×24 jam.
                </p>
            </div>
        </div>
    </section>

    {{-- Contact Cards & Form --}}
    <section class="bg-slate-50/50 pt-6 pb-12 lg:pt-8 lg:pb-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Left Column: Office Info & Map --}}
                <div class="lg:col-span-5 space-y-6">
                    <div id="contact-info-card" class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs space-y-5">
                        <h2 class="text-lg font-bold text-slate-900">Kantor Pusat Purwakarta</h2>

                        <div class="space-y-4">
                            {{-- Address --}}
                            @if ($siteSetting->address)
                                <div class="flex items-start gap-3.5">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Alamat Kantor</div>
                                        <p class="mt-0.5 text-sm text-slate-600 leading-relaxed">{{ $siteSetting->address }}</p>
                                    </div>
                                </div>
                            @endif

                            {{-- Phone / WhatsApp --}}
                            @if ($siteSetting->phone)
                                <div class="flex items-start gap-3.5">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Telepon / WhatsApp</div>
                                        <a href="{{ $siteSetting->whatsappUrl() ?? 'tel:' . preg_replace('/\s+/', '', $siteSetting->phone) }}"
                                            class="mt-0.5 inline-block text-sm text-slate-600 hover:text-blue-600 transition">
                                            {{ $siteSetting->phone }}
                                        </a>
                                    </div>
                                </div>
                            @endif

                            {{-- Email --}}
                            @if ($siteSetting->email)
                                <div class="flex items-start gap-3.5">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Email Resmi</div>
                                        <a href="mailto:{{ $siteSetting->email }}" class="mt-0.5 inline-block text-sm text-slate-600 hover:text-blue-600 transition">
                                            {{ $siteSetting->email }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Dynamic Social Media Links --}}
                        @if (count($socialLinks) > 0)
                            <div class="pt-4 border-t border-slate-100">
                                <div class="text-xs font-bold text-slate-900 mb-3">Media Sosial Resmi</div>
                                <div id="social-links" class="flex flex-wrap items-center gap-2">
                                    @foreach ($socialLinks as $platform => $social)
                                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                            data-social="{{ strtolower($platform) }}"
                                            class="social-btn inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs font-semibold text-slate-700 transition-all duration-300">
                                            <x-social-icon :platform="$platform" />
                                            <span>{{ $social['label'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Map Card --}}
                    <div class="rounded-2xl bg-white border border-slate-200/80 overflow-hidden shadow-xs">
                        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 text-sm font-bold text-slate-900">
                                <svg class="w-4 h-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/>
                                    <line x1="9" y1="3" x2="9" y2="18"/>
                                    <line x1="15" y1="6" x2="15" y2="21"/>
                                </svg>
                                <span>Peta Lokasi Kantor</span>
                            </div>
                            <span class="text-xs text-slate-500">Purwakarta, Jawa Barat</span>
                        </div>

                        <div class="bg-slate-50/70 p-6 text-center space-y-3">
                            <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-blue-600 text-white shadow-sm">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </span>
                            <div>
                                <div class="text-sm font-bold text-slate-900">{{ $siteSetting->company_name }}</div>
                                <p class="mt-1 text-xs text-slate-500">{{ $siteSetting->address }}</p>
                            </div>
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 transition">
                                Buka di Google Maps
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                    <polyline points="15 3 21 3 21 9"/>
                                    <line x1="10" y1="14" x2="21" y2="3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Contact Form --}}
                <div class="lg:col-span-7">
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-8 shadow-xs">
                        <h2 class="text-xl font-bold text-slate-900">Kirim Pesan atau Permintaan Konsultasi</h2>
                        <p class="mt-1.5 text-sm text-slate-600">
                            Lengkapi formulir di bawah ini, konsultan kami akan segera menghubungi Anda.
                        </p>

                        @if (session('success'))
                            <div role="alert" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 flex items-start gap-3">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                                </svg>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-700">
                                <div class="font-semibold">Mohon periksa kembali data formulir Anda:</div>
                                <ul class="mt-1.5 list-disc pl-5 space-y-0.5 text-xs sm:text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                            @csrf

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                        placeholder="Contoh: Budi Santoso"
                                        class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-slate-200' }} px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="company" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Perusahaan / Instansi
                                    </label>
                                    <input id="company" type="text" name="company" value="{{ old('company') }}"
                                        placeholder="Contoh: PT Maju Bersama / DINKES"
                                        class="w-full rounded-xl border {{ $errors->has('company') ? 'border-red-400' : 'border-slate-200' }} px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                    @error('company')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                        placeholder="nama@instansi.go.id"
                                        class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-200' }} px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                    @error('email')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        No. Telepon
                                    </label>
                                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                                        placeholder="+62 812-3456-7890"
                                        class="w-full rounded-xl border {{ $errors->has('phone') ? 'border-red-400' : 'border-slate-200' }} px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                    @error('phone')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Subjek <span class="text-red-500">*</span>
                                </label>
                                <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required
                                    placeholder="Contoh: Implementasi ERP Manufaktur"
                                    class="w-full rounded-xl border {{ $errors->has('subject') ? 'border-red-400' : 'border-slate-200' }} px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                @error('subject')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="message" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Pesan <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" name="message" rows="5" required
                                    placeholder="Ceritakan kebutuhan sistem, jumlah pengguna, atau target waktu implementasi Anda..."
                                    class="w-full rounded-xl border {{ $errors->has('message') ? 'border-red-400' : 'border-slate-200' }} px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 px-6 py-3 text-sm font-semibold text-[#06466C] shadow-xs transition cursor-pointer">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13"/>
                                    </svg>
                                    Kirim Pesan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        #social-links .social-btn:hover {
            color: #ffffff !important;
            translate: 0 -3px;
            box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.2);
        }
        #social-links .social-btn:hover svg {
            color: #ffffff !important;
        }

        /* Warna asli tiap aplikasi */
        #social-links .social-btn[data-social="whatsapp"]:hover {
            background: #16a34a !important;
            border-color: #16a34a !important;
        }
        #social-links .social-btn[data-social="instagram"]:hover {
            background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af) !important;
            border-color: #dd2a7b !important;
        }
        #social-links .social-btn[data-social="linkedin"]:hover {
            background: #0A66C2 !important;
            border-color: #0A66C2 !important;
        }
        #social-links .social-btn[data-social="youtube"]:hover {
            background: #dc2626 !important;
            border-color: #dc2626 !important;
        }
        #social-links .social-btn[data-social="facebook"]:hover {
            background: #1877F2 !important;
            border-color: #1877F2 !important;
        }
        #social-links .social-btn[data-social="tiktok"]:hover,
        #social-links .social-btn[data-social="twitter"]:hover,
        #social-links .social-btn[data-social="x"]:hover {
            background: #0f172a !important;
            border-color: #0f172a !important;
        }
        /* Ikon kontak tetap lurus (tidak miring) saat hover */
        #contact-info-card span.shrink-0,
        #contact-info-card:hover span.shrink-0,
        #contact-info-card .space-y-4 > div:hover span.shrink-0 {
            rotate: 0deg !important;
            transform: none !important;
        }
    </style>
@endsection
