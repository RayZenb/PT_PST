<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', $siteSetting->company_name . ' — Mitra teknologi informasi, implementasi ERP, multimedia, periklanan, dan event organizer terpercaya di Indonesia.')">
    <title>@yield('title', $siteSetting->company_name) | Pratama Tech Solution</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-900 antialiased selection:bg-blue-600 selection:text-white">
    @php
        $navItems = [
            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
            ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
            ['label' => 'Galeri', 'route' => 'gallery', 'active' => request()->routeIs('gallery')],
            ['label' => 'Kontak', 'route' => 'contact.index', 'active' => request()->routeIs('contact.*')],
        ];
        $socialLinks = $siteSetting->socialLinks();
    @endphp

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center group shrink-0" aria-label="{{ $siteSetting->company_name }}">
                @if ($siteSetting->logoUrl())
                    <img src="{{ $siteSetting->logoUrl() }}" alt="{{ $siteSetting->company_name }}"
                        class="h-12 w-auto object-contain">
                @else
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white shadow-xs group-hover:bg-blue-700 transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 19V5h6.2a4.3 4.3 0 0 1 0 8.6H7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="15.5" cy="17.5" r="1.5" fill="currentColor"/>
                        </svg>
                    </span>
                @endif
            </a>

            {{-- Desktop Nav Pill --}}
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-1 rounded-full bg-slate-50 border border-slate-200/80 p-1">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                        {{ $item['active'] ? 'data-nav-active' : '' }}
                        class="px-4 py-1.5 rounded-full text-sm transition {{ $item['active'] ? 'bg-blue-600 text-white font-semibold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-medium' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Desktop CTA & Mobile Toggle --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('contact.index') }}"
                    class="hidden md:inline-flex items-center justify-center rounded-lg bg-amber-400 hover:bg-amber-300 px-4 py-2.5 text-sm font-semibold text-[#06466C] shadow-xs transition">
                    Konsultasi Gratis
                </a>

                <button type="button" data-mobile-menu-toggle aria-expanded="false" aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div data-mobile-menu class="hidden md:hidden border-t border-slate-100 bg-white px-4 py-4 space-y-1.5">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                    class="block rounded-xl px-4 py-2.5 text-sm transition {{ $item['active'] ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 font-medium' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2">
                <a href="{{ route('contact.index') }}"
                    class="block w-full text-center rounded-xl bg-amber-400 hover:bg-amber-300 px-4 py-2.5 text-sm font-semibold text-[#06466C] transition">
                    Konsultasi Gratis
                </a>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#06466C] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                {{-- Brand & Socials --}}
                <div class="md:col-span-5 space-y-5">
                    <div class="flex items-center">
                        @if ($siteSetting->logoUrl())
                            <img src="{{ $siteSetting->logoUrl() }}" alt="{{ $siteSetting->company_name }}"
                                class="h-12 w-auto object-contain brightness-0 invert">
                        @else
                            <span class="inline-flex h-12 w-auto items-center justify-center text-amber-400">
                                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 19V5h6.2a4.3 4.3 0 0 1 0 8.6H7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="15.5" cy="17.5" r="1.5" fill="currentColor"/>
                                </svg>
                            </span>
                        @endif
                    </div>

                    <p class="text-sm text-slate-300 leading-relaxed max-w-md">
                        Mitra teknologi informasi, implementasi ERP, multimedia, periklanan, dan penyelenggaraan acara terpercaya untuk instansi pemerintah dan perusahaan di Indonesia.
                    </p>

                    @if (count($socialLinks) > 0)
                        <div class="flex flex-wrap items-center gap-2.5 pt-1">
                            @foreach ($socialLinks as $platform => $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                    aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-slate-200 hover:bg-white/15 hover:text-white transition">
                                    <x-social-icon :platform="$platform" />
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Quick Links --}}
                <div class="md:col-span-3 space-y-4">
                    <h3 class="footer-col-title text-sm font-semibold text-white tracking-wide">Navigasi Cepat</h3>
                    <ul id="footer-quick-links" class="space-y-2.5 text-sm">
                        @foreach ([
                            ['label' => 'Beranda', 'route' => 'home'],
                            ['label' => 'Profil Perusahaan', 'route' => 'profile'],
                            ['label' => 'Berita & Artikel', 'route' => 'news.index'],
                            ['label' => 'Galeri Proyek', 'route' => 'gallery'],
                            ['label' => 'Hubungi Kami', 'route' => 'contact.index'],
                        ] as $link)
                            <li>
                                <a href="{{ route($link['route']) }}">
                                    
                                    <span>{{ $link['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Official Contact --}}
                <div class="md:col-span-4 space-y-4">
                    <h3 class="text-sm font-semibold text-white tracking-wide">Kontak Resmi</h3>
                    <ul class="space-y-3 text-sm text-slate-300">
                        @if ($siteSetting->address)
                            <li class="flex items-start gap-3">
                                <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span>{{ $siteSetting->address }}</span>
                            </li>
                        @endif
                        @if ($siteSetting->phone)
                            <li class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-amber-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <a href="{{ $siteSetting->whatsappUrl() ?? 'tel:' . preg_replace('/\s+/', '', $siteSetting->phone) }}" class="hover:text-white transition">
                                    {{ $siteSetting->phone }}
                                </a>
                            </li>
                        @endif
                        @if ($siteSetting->email)
                            <li class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-amber-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <a href="mailto:{{ $siteSetting->email }}" class="hover:text-white transition">
                                    {{ $siteSetting->email }}
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-blue-100">
                <p>&copy; {{ date('Y') }} {{ $siteSetting->company_name }}. Seluruh hak cipta dilindungi.</p>
                <p>Pratama Tech Solution</p>
            </div>
        </div>
    </footer>

    @stack('scripts')

    <style>
        /* Garis bawah pendek kuning pada judul kolom footer */
        footer .footer-col-title {
            position: relative;
            padding-bottom: 0.55rem;
        }

        /* Animasi link navigasi footer: panah kuning + geser ke kanan saat hover */
        #footer-quick-links a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.82);
            transition: color 0.25s ease, transform 0.25s ease;
        }
        #footer-quick-links a .footer-chevron {
            width: 13px;
            height: 13px;
            color: #fbbf24;
            opacity: 0.7;
            flex-shrink: 0;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        #footer-quick-links a:hover {
            color: #fbbf24 !important;
            transform: translateX(6px);
        }
        #footer-quick-links a:hover .footer-chevron {
            opacity: 1;
            transform: translateX(2px);
        }
    </style>
</body>
</html>
