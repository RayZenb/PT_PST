@extends('layouts.public')

@section('title', $siteSetting->company_name)

@section('content')
    @php
        $stats = [
            ['value' => '200+', 'label' => 'Klien di Indonesia', 'desc' => 'Instansi pemerintah dan perusahaan swasta aktif'],
            ['value' => '10+', 'label' => 'Tahun Pengalaman', 'desc' => 'Rekam jejak implementasi sejak 2015'],
            ['value' => '4 Bidang', 'label' => 'IT, Multimedia, Advertising, Event', 'desc' => 'Solusi terintegrasi dalam satu mitra'],
            ['value' => '1×24 Jam', 'label' => 'Respons', 'desc' => 'Dukungan teknis dan pendampingan cepat'],
        ];

        $services = [
            [
                'title' => 'Pengembangan Web',
                'desc' => 'Portal layanan publik, aplikasi web kustom, dan sistem informasi berbasis cloud yang aman serta mudah diakses.',
                'icon' => 'globe',
            ],
            [
                'title' => 'Pengembangan Mobile',
                'desc' => 'Aplikasi Android dan iOS untuk operasional lapangan, presensi pegawai, pelaporan warga, dan layanan pelanggan.',
                'icon' => 'phone',
            ],
            [
                'title' => 'Implementasi ERP',
                'desc' => 'Penyatuan modul keuangan, persediaan, pengadaan, produksi, dan SDM yang disesuaikan dengan alur kerja perusahaan.',
                'icon' => 'layers',
            ],
            [
                'title' => 'Jaringan Komputer',
                'desc' => 'Perancangan infrastruktur jaringan LAN/WAN, server lokal maupun cloud, serta pengamanan konektivitas kantor dan pabrik.',
                'icon' => 'network',
            ],
            [
                'title' => 'Event Organizer',
                'desc' => 'Penyelenggaraan acara korporat, seminar pemerintahan, peluncuran produk, dan dukungan sistem registrasi digital.',
                'icon' => 'calendar',
            ],
            [
                'title' => 'Periklanan',
                'desc' => 'Produksi materi multimedia, kampanye digital, dan branding korporat yang konsisten untuk memperkuat citra institusi.',
                'icon' => 'megaphone',
            ],
        ];

        $sectors = [
            ['name' => 'Pemerintahan', 'icon' => 'building'],
            ['name' => 'Manufaktur', 'icon' => 'factory'],
            ['name' => 'Retail & Distribusi', 'icon' => 'store'],
            ['name' => 'Pendidikan', 'icon' => 'book'],
            ['name' => 'Kesehatan', 'icon' => 'heart'],
            ['name' => 'Konstruksi & Properti', 'icon' => 'hard-hat'],
        ];

        $caseStudies = [
            [
                'badge' => 'Kesehatan & Pemerintahan',
                'region' => 'Purwakarta',
                'client' => 'DINKES Purwakarta',
                'quote' => '"Sistem pelaporan dan integrasi data puskesmas membantu tim kami memangkas waktu rekapitulasi bulanan hingga 60% dengan akurasi data yang jauh lebih terjaga."',
                'tag' => 'Sistem Informasi Kesehatan Daerah',
            ],
            [
                'badge' => 'Manufaktur',
                'region' => 'Industri Karet',
                'client' => 'PT Mitoku Rubber',
                'quote' => '"Pendampingan tim Pratama membuat operator produksi dan gudang cepat beradaptasi. Stok bahan baku dan laporan pengiriman kini terpantau real-time."',
                'tag' => 'ERP Produksi & Inventori',
            ],
            [
                'badge' => 'Pemerintahan',
                'region' => 'Legislatif',
                'client' => 'DPRD Purwakarta',
                'quote' => '"Portal informasi publik dan manajemen persuratan berjalan stabil sejak hari pertama. Respons dukungan teknis 1×24 jam memberi rasa aman penuh."',
                'tag' => 'Portal & Tata Naskah Digital',
            ],
        ];
        $clients = [
            ['name' => 'DPRD Kabupaten Purwakarta', 'logo' => '/client/dprd-pwk.png'],
            ['name' => 'KESBANGPOL Kabupaten Purwakarta', 'logo' => '/client/kesbangpol-pwk.png'],
            ['name' => 'PT PINDAD', 'logo' => '/client/Logo_PT_Pindad_Persero.png'],
            ['name' => 'BPDB Kabupaten Purwakarta', 'logo' => '/client/logo-bdpd-purwakarta.png'],
            ['name' => 'DISPERKIM Jawa Barat', 'logo' => '/client/logodisperkim.png'],
            ['name' => 'PT MITOKU Rubber Indonesia', 'logo' => '/client/Operator-Maintenance-PT-Mitoku-Rubber-Indonesia.jpg'],
            ['name' => 'POLRES Kabupaten Purwakarta', 'logo' => '/client/polres-pwk.webp'],
            ['name' => 'SETDA Kabupaten Purwakarta', 'logo' => '/client/setda-pwk.png'],
            ['name' => 'Inspektorat Kabupaten Purwakarta', 'logo' => '/client/LOGO-KABUPATEN-PURWAKARTA.png'],
            ['name' => 'BKAD Kabupaten Purwakarta', 'logo' => '/client/LOGO-KABUPATEN-PURWAKARTA.png'],
            ['name' => 'DPMD Kabupaten Purwakarta', 'logo' => '/client/LOGO-KABUPATEN-PURWAKARTA.png'],
            ['name' => 'BKPSDM Kabupaten Purwakarta', 'logo' => '/client/bkpsdm-pwk.jpeg'],
            ['name' => 'DKUPP Kabupaten Purwakarta', 'logo' => '/client/LOGO-KABUPATEN-PURWAKARTA.png'],
            ['name' => 'DISKANNAK Kabupaten Purwakarta', 'logo' => '/client/LOGO-KABUPATEN-PURWAKARTA.png'],
            ['name' => 'DISPORA Kabupaten Purwakarta', 'logo' => '/client/LOGO-KABUPATEN-PURWAKARTA.png'],
            ['name' => 'BAPELITBANGDA Kabupaten Purwakarta', 'logo' => '/client/LOGO-KABUPATEN-PURWAKARTA.png'],
            ['name' => 'DISKOMINFO Pemalang', 'logo' => '/client/diskominfo-pwk.jpeg'],
            ['name' => 'DINKES Kabupaten Purwakarta', 'logo' => '/client/dinkes-pwk.png'],
            ['name' => 'DINSOS Kabupaten Purwakarta', 'logo' => '/client/dinsos-pwk.png'],
            ['name' => 'DISDIK Kabupaten Purwakarta', 'logo' => '/client/disdik.png'],
            ['name' => 'DISKOMINFO Kabupaten Purwakarta', 'logo' => '/client/diskominfo-pwk.jpeg'],
            ['name' => 'DISTARKIM Kabupaten Purwakarta', 'logo' => '/client/distarkim-pwk.jpeg'],
            ['name' => 'DPMPTSP Kabupaten Purwakarta', 'logo' => '/client/dpmptsp.jpeg'],
            ['name' => 'DPUTR Kabupaten Purwakarta', 'logo' => '/client/dputr-pwk.png'],
        ];
    @endphp

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-slate-50/70 via-white to-white pt-8 pb-14 lg:pt-6 lg:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Left Copy --}}
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 border border-blue-100 px-3.5 py-1.5 text-xs font-semibold text-blue-700">
                        <svg class="w-3.5 h-3.5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="3" width="20" height="14" rx="2"/>
                            <path d="M8 21h8M12 17v4"/>
                        </svg>
                        ERP &amp; Sistem Informasi untuk Instansi dan Perusahaan Indonesia
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-slate-900 tracking-tight leading-[1.15]">
                        Sistem yang benar-benar dipakai, bukan sekadar diserahterimakan.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        Kami merancang, membangun, dan mendampingi implementasi ERP, aplikasi web, serta sistem informasi terpadu bagi instansi pemerintah dan perusahaan di seluruh Indonesia agar operasional berjalan nyata dan terukur.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('contact.index') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 px-5 py-3 text-sm font-semibold text-[#06466C] shadow-sm transition">
                            Konsultasi Gratis
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('gallery') }}"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 transition">
                            Lihat Portofolio
                        </a>
                    </div>
                </div>

                {{-- Right Enterprise Dashboard Mockup --}}
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl bg-slate-100/90 border border-slate-200/80 p-3 sm:p-4 shadow-xl shadow-slate-900/5">
                        <div class="rounded-xl bg-[#043B5C] p-2.5 sm:p-3 shadow-inner">
                            <div class="rounded-lg bg-slate-50 overflow-hidden border border-slate-200/60">
                                {{-- Mockup Topbar --}}
                                <div class="bg-[#06466C] text-white px-4 py-2.5 flex items-center justify-between text-[11px]">
                                    <div class="flex items-center gap-2 font-semibold">
                                        <span class="inline-flex h-5 w-5 items-center justify-center rounded bg-blue-500 text-[10px] font-bold">P</span>
                                        <span>Enterprise Dashboard Overview</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-blue-200 text-[10px]">
                                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                        <span>Live Sync</span>
                                    </div>
                                </div>

                                {{-- Mockup Body --}}
                                <div class="p-3.5 sm:p-4 space-y-3">
                                    {{-- KPI Strip --}}
                                    <div class="grid grid-cols-4 gap-2">
                                        <div class="rounded-lg bg-white border border-slate-200/80 p-2.5">
                                            <div class="text-[9px] text-slate-400 font-medium">Total Pendapatan</div>
                                            <div class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">Rp 2.4M</div>
                                            <div class="text-[9px] text-emerald-600 font-semibold mt-0.5">+14.2%</div>
                                        </div>
                                        <div class="rounded-lg bg-white border border-slate-200/80 p-2.5">
                                            <div class="text-[9px] text-slate-400 font-medium">Klien Aktif</div>
                                            <div class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">218</div>
                                            <div class="text-[9px] text-blue-600 font-semibold mt-0.5">99.4% SLA</div>
                                        </div>
                                        <div class="rounded-lg bg-white border border-slate-200/80 p-2.5">
                                            <div class="text-[9px] text-slate-400 font-medium">Modul ERP</div>
                                            <div class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">48</div>
                                            <div class="text-[9px] text-slate-500 mt-0.5">Terintegrasi</div>
                                        </div>
                                        <div class="rounded-lg bg-white border border-slate-200/80 p-2.5">
                                            <div class="text-[9px] text-slate-400 font-medium">Adopsi Tim</div>
                                            <div class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">98.6%</div>
                                            <div class="text-[9px] text-emerald-600 font-semibold mt-0.5">Optimal</div>
                                        </div>
                                    </div>

                                    {{-- Charts Row --}}
                                    <div class="grid grid-cols-12 gap-2.5">
                                        <div class="col-span-7 rounded-lg bg-white border border-slate-200/80 p-3">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-[10px] font-semibold text-slate-700">Performa Operasional</span>
                                                <span class="text-[9px] text-blue-600 font-medium">Q1–Q4</span>
                                            </div>
                                            <svg viewBox="0 0 240 80" class="w-full h-16" fill="none">
                                                <path d="M8 66 L48 52 L88 58 L128 32 L168 38 L208 16 L232 22" stroke="#06466C" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M8 72 L48 64 L88 68 L128 50 L168 54 L208 40 L232 42" stroke="#FFC300" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 3"/>
                                                <circle cx="128" cy="32" r="3.5" fill="#06466C"/>
                                                <circle cx="208" cy="16" r="3.5" fill="#06466C"/>
                                            </svg>
                                        </div>
                                        <div class="col-span-5 rounded-lg bg-white border border-slate-200/80 p-3 flex flex-col items-center justify-center">
                                            <span class="text-[10px] font-semibold text-slate-700 self-start mb-1">Integrasi Data</span>
                                            <svg viewBox="0 0 80 80" class="w-14 h-14">
                                                <circle cx="40" cy="40" r="28" fill="none" stroke="#DCECF3" stroke-width="10"/>
                                                <circle cx="40" cy="40" r="28" fill="none" stroke="#06466C" stroke-width="10" stroke-dasharray="128 180" stroke-linecap="round" transform="rotate(-90 40 40)"/>
                                                <text x="40" y="44" text-anchor="middle" font-size="13" font-weight="700" fill="#06466C">94%</text>
                                            </svg>
                                        </div>
                                    </div>

                                    {{-- Mini Table & Bars --}}
                                    <div class="grid grid-cols-12 gap-2.5">
                                        <div class="col-span-7 rounded-lg bg-white border border-slate-200/80 p-2.5 space-y-1.5">
                                            <div class="text-[10px] font-semibold text-slate-700">Status Sinkronisasi Modul</div>
                                            <div class="flex items-center justify-between text-[9px] text-slate-600 py-1 border-b border-slate-100">
                                                <span>Keuangan &amp; Akuntansi</span>
                                                <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-700 font-semibold">Aktif</span>
                                            </div>
                                            <div class="flex items-center justify-between text-[9px] text-slate-600 py-1 border-b border-slate-100">
                                                <span>Inventori &amp; Gudang</span>
                                                <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-700 font-semibold">Aktif</span>
                                            </div>
                                            <div class="flex items-center justify-between text-[9px] text-slate-600 pt-0.5">
                                                <span>Portal Layanan Publik</span>
                                                <span class="rounded bg-blue-50 px-1.5 py-0.5 text-blue-700 font-semibold">Terhubung</span>
                                            </div>
                                        </div>
                                        <div class="col-span-5 rounded-lg bg-white border border-slate-200/80 p-2.5 flex flex-col justify-between">
                                            <div class="text-[10px] font-semibold text-slate-700">Produktivitas</div>
                                            <div class="flex items-end justify-between gap-1.5 h-12 pt-2">
                                                <span class="w-full bg-blue-200 rounded-t h-5"></span>
                                                <span class="w-full bg-blue-300 rounded-t h-7"></span>
                                                <span class="w-full bg-blue-500 rounded-t h-9"></span>
                                                <span class="w-full bg-blue-600 rounded-t h-12"></span>
                                                <span class="w-full bg-blue-400 rounded-t h-8"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mx-auto mt-2 h-2 w-24 rounded-full bg-slate-300/80"></div>
                    </div>
                </div>
            </div>

            {{-- Company Stats (4 Cards) --}}
            <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($stats as $stat)
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
                        <div class="text-2xl sm:text-3xl font-bold text-blue-600 tracking-tight">{{ $stat['value'] }}</div>
                        <div class="mt-2 text-sm font-bold text-slate-900">{{ $stat['label'] }}</div>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">{{ $stat['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Trusted By Section --}}
    <section class="bg-white border-t border-slate-100 py-12 lg:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <p class="text-xs font-bold tracking-widest text-slate-500 uppercase">Dipercaya Oleh</p>
            </div>
            <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-10 gap-y-6">
                @foreach ($clients as $client)
                    <li>
                        <img src="{{ asset($client['logo']) }}" alt="{{ $client['name'] }}" loading="lazy"
                            width="120" height="40"
                            class="h-8 w-auto opacity-60 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0">
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Services Section --}}
    <section class="bg-slate-50/70 border-y border-slate-100 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Layanan Kami</h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600 leading-relaxed">
                    Enam layanan inti yang dirancang untuk menjawab kebutuhan digitalisasi sistem, infrastruktur jaringan, hingga komunikasi korporat Anda.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($services as $service)
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 shrink-0">
                                @switch($service['icon'])
                                    @case('globe')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                                        </svg>
                                        @break
                                    @case('phone')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="6" y="2" width="12" height="20" rx="2"/>
                                            <path d="M12 18h.01"/>
                                        </svg>
                                        @break
                                    @case('layers')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                                            <polyline points="2 17 12 22 22 17"/>
                                            <polyline points="2 12 12 17 22 12"/>
                                        </svg>
                                        @break
                                    @case('network')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="2" y="3" width="20" height="6" rx="1"/>
                                            <rect x="2" y="15" width="20" height="6" rx="1"/>
                                            <line x1="6" y1="6" x2="6.01" y2="6"/>
                                            <line x1="6" y1="18" x2="6.01" y2="18"/>
                                            <line x1="12" y1="9" x2="12" y2="15"/>
                                        </svg>
                                        @break
                                    @case('calendar')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                                            <line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/>
                                            <line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                        @break
                                    @case('megaphone')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="m3 11 18-5v12L3 14v-3z"/>
                                            <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                                        </svg>
                                        @break
                                @endswitch
                            </span>
                            <h3 class="text-base font-bold text-slate-900">{{ $service['title'] }}</h3>
                        </div>
                        <p class="mt-4 text-sm text-slate-600 leading-relaxed">{{ $service['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Industry Sectors --}}
    <section class="bg-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Sektor Industri yang Kami Layani</h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                    Pengalaman lintas sektor memastikan sistem yang kami bangun selaras dengan regulasi dan proses bisnis di lapangan.
                </p>
            </div>

            <div id="sector-grid" class="mt-10 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach ($sectors as $sector)
                    <div class="sector-card sector-card-{{ $loop->iteration }} relative overflow-hidden rounded-2xl bg-white border border-slate-200/80 p-5 text-center shadow-xs transition flex flex-col items-center justify-center gap-3">
                        <span class="sector-icon inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-all duration-300">
                            @switch($sector['icon'])
                                @case('building')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                    </svg>
                                    @break
                                @case('factory')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                                    </svg>
                                    @break
                                @case('store')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/>
                                        <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
                                        <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/>
                                        <path d="M2 7h20"/>
                                    </svg>
                                    @break
                                @case('book')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                    </svg>
                                    @break
                                @case('heart')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                    </svg>
                                    @break
                                @case('hard-hat')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v2z"/>
                                        <path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/>
                                        <path d="M4 15v-3a6 6 0 0 1 6-6h0"/>
                                        <path d="M14 6h0a6 6 0 0 1 6 6v3"/>
                                    </svg>
                                    @break
                            @endswitch
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800">{{ $sector['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Case Studies & Testimonials --}}
    <section class="bg-slate-50/70 border-t border-slate-100 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Studi Kasus &amp; Testimoni Klien</h2>
                    <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                        Kepercayaan instansi dan perusahaan terkemuka yang mengandalkan sistem kami untuk operasional sehari-hari.
                    </p>
                </div>
                <a href="{{ route('gallery') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                    Lihat Galeri Proyek
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($caseStudies as $study)
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs flex flex-col">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600">
                                {{ $study['badge'] }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $study['region'] }}</span>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $study['client'] }}</h3>

                        <p class="mt-3 text-sm text-slate-600 leading-relaxed flex-1">
                            {{ $study['quote'] }}
                        </p>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-slate-700">{{ $study['tag'] }}</span>
                            <svg class="w-4 h-4 text-blue-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Latest News --}}
    @if ($latestNews->isNotEmpty())
        <section class="bg-white border-t border-slate-100 py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Berita &amp; Artikel Terbaru</h2>
                        <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                            Wawasan implementasi ERP, transformasi pemerintahan digital, dan panduan praktis dari tim kami.
                        </p>
                    </div>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700 shrink-0">
                        Lihat Semua Berita
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($latestNews as $article)
                        <x-news-card :article="$article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA Section --}}
    <section class="bg-slate-50/70 border-t border-slate-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-r from-[#043B5C] to-[#075A8B] p-8 sm:p-12 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-8 shadow-lg">
                <div class="max-w-2xl space-y-3">
                    <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-200">
                        Respons Maksimal 1×24 Jam
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">
                        Siap membangun sistem digital yang benar-benar dipakai tim Anda?
                    </h2>
                    <p class="text-sm sm:text-base text-slate-200 leading-relaxed">
                        Konsultasikan kebutuhan ERP, pengembangan aplikasi web/mobile, jaringan komputer, atau penyelenggaraan acara korporat bersama konsultan kami.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('contact.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-amber-400 hover:bg-amber-300 px-6 py-3.5 text-sm font-semibold text-[#06466C] shadow-sm transition">
                        Konsultasi Gratis
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    @if ($siteSetting->whatsappUrl())
                        <a href="{{ $siteSetting->whatsappUrl() }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 hover:bg-white/20 px-6 py-3.5 text-sm font-semibold text-white transition">
                            <x-social-icon platform="whatsapp" />
                            Chat WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <style>
        /* Warna bar hover & ikon tiap sektor */
        #sector-grid .sector-card-1 { --sector-bar: linear-gradient(90deg, #06466c, #0d74b0); --sector-bg: #06466c; --sector-border: #7cb4d4; } /* Pemerintahan: Biru Navy */
        #sector-grid .sector-card-2 { --sector-bar: linear-gradient(90deg, #0f766e, #14b8a6); --sector-bg: #0f766e; --sector-border: #5eead4; } /* Manufaktur: Teal */
        #sector-grid .sector-card-3 { --sector-bar: linear-gradient(90deg, #7c3aed, #a78bfa); --sector-bg: #7c3aed; --sector-border: #c4b5fd; } /* Retail & Distribusi: Ungu */
        #sector-grid .sector-card-4 { --sector-bar: linear-gradient(90deg, #059669, #10b981); --sector-bg: #059669; --sector-border: #6ee7b7; } /* Pendidikan: Hijau */
        #sector-grid .sector-card-5 { --sector-bar: linear-gradient(90deg, #dc2626, #f87171); --sector-bg: #dc2626; --sector-border: #fca5a5; } /* Kesehatan: Merah */
        #sector-grid .sector-card-6 { --sector-bar: linear-gradient(90deg, #d97706, #f59e0b); --sector-bg: #d97706; --sector-border: #fcd34d; } /* Konstruksi & Properti: Oranye */

        /* Matikan ::before lama jika ada */
        #sector-grid .sector-card::before {
            content: none !important;
            display: none !important;
        }

        #sector-grid .sector-card::after {
            content: '' !important;
            position: absolute !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            height: 4px !important;
            width: 100% !important;
            background: var(--sector-bar) !important;
            transform: scaleX(0) !important;
            transform-origin: left !important;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1) !important;
            opacity: 1 !important;
            pointer-events: none !important;
        }

        #sector-grid .sector-card:hover {
            border-color: var(--sector-border) !important;
            translate: 0 -6px !important;
        }

        #sector-grid .sector-card:hover::after {
            transform: scaleX(1) !important;
        }

        #sector-grid .sector-card:hover .sector-icon,
        #sector-grid .sector-card:hover .sector-icon svg {
            color: #ffffff !important;
        }

        #sector-grid .sector-card:hover .sector-icon {
            background-color: var(--sector-bg) !important;
            transform: scale(1.08) !important;
        }
    </style>
@endsection
