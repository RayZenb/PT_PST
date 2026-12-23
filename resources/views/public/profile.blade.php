@extends('layouts.public')

@section('title', 'Profil Perusahaan - ' . $siteSetting->company_name)

@section('content')
    @php
        $missionItems = $profile->missionItems();

        $values = [
            [
                'title' => 'Inovasi Tanpa Batas',
                'desc' => 'Mengadaptasi teknologi terkini agar proses bisnis klien selalu selangkah lebih efisien.',
                'icon' => 'bulb',
            ],
            [
                'title' => 'Integritas & Kepercayaan',
                'desc' => 'Kejujuran spesifikasi, keamanan data, dan kepatuhan jadwal pada setiap komitmen proyek.',
                'icon' => 'shield',
            ],
            [
                'title' => 'Kolaborasi Sinergis',
                'desc' => 'Bekerja berdampingan dengan tim internal klien dari tahap perancangan hingga go-live.',
                'icon' => 'handshake',
            ],
            [
                'title' => 'Kualitas Unggul',
                'desc' => 'Pengujian ketat di setiap rilis agar sistem stabil digunakan dalam beban kerja nyata.',
                'icon' => 'award',
            ],
        ];

        $orgTop = [
            [
                'name' => 'Feby A. Dzuhri, S.Si.Kom',
                'role' => 'Komisaris Utama',
                'initials' => 'FD',
                'photo' => 'https://pratamatechsolution.co.id/images/pak_feb.jpg',
            ],
            [
                'name' => 'Abas',
                'role' => 'Komisaris',
                'initials' => 'AB',
                'photo' => null,
            ],
            [
                'name' => 'Nur Disya Shaumi, S.E.',
                'role' => 'Direktur',
                'initials' => 'ND',
                'photo' => null,
            ],
        ];

        $divisions = [
            [
                'label' => 'HR & Development',
                'span' => 'lg:col-span-6',
                'memberGrid' => 'grid-cols-1 sm:grid-cols-2',
                'head' => [
                    'name' => 'M Alfin Afif Al Farizi Farham',
                    'role' => 'Kepala Divisi HR',
                    'initials' => 'MA',
                    'photo' => 'https://pratamatechsolution.co.id/images/fin.jpg',
                ],
                'members' => [
                    [
                        'name' => 'Naufal Al Munawar',
                        'role' => 'Android Developer',
                        'initials' => 'NA',
                        'photo' => null,
                    ],
                    [
                        'name' => 'Rizky Zaki Zulkarnaen',
                        'role' => 'Software Engineer',
                        'initials' => 'RZ',
                        'photo' => 'https://pratamatechsolution.co.id/images/zack.jpg',
                    ],
                    [
                        'name' => 'Ifan Prima Nursaid',
                        'role' => 'Web Developer',
                        'initials' => 'IP',
                        'photo' => 'https://pratamatechsolution.co.id/images/fan.jpg',
                    ],
                    [
                        'name' => 'Yoga Pangestu',
                        'role' => 'Web Developer',
                        'initials' => 'YP',
                        'photo' => 'https://pratamatechsolution.co.id/images/agoy.jpg',
                    ],
                    [
                        'name' => 'Riki Ruswandi, A.Md.Kom.',
                        'role' => 'Web Developer',
                        'initials' => 'RR',
                        'photo' => 'https://pratamatechsolution.co.id/images/mikeu.jpg',
                    ],
                ],
            ],
            [
                'label' => 'Keuangan',
                'span' => 'lg:col-span-3',
                'memberGrid' => 'grid-cols-1',
                'head' => [
                    'name' => 'Hendri Nur A., M.Ak.',
                    'role' => 'Kepala Keuangan',
                    'initials' => 'HN',
                    'photo' => null,
                ],
                'members' => [
                    [
                        'name' => 'Diah Putri Puspita Sari',
                        'role' => 'Staff Keuangan',
                        'initials' => 'DP',
                        'photo' => 'https://pratamatechsolution.co.id/images/teh_put.jpg',
                    ],
                ],
            ],
            [
                'label' => 'Pemasaran & Operasional',
                'span' => 'lg:col-span-3',
                'memberGrid' => 'grid-cols-1',
                'head' => [
                    'name' => 'Ariya S., S.Si.Kom.',
                    'role' => 'Kepala Pemasaran',
                    'initials' => 'AS',
                    'photo' => null,
                ],
                'members' => [
                    [
                        'name' => 'Dion Avrianza',
                        'role' => 'Staff Operasional',
                        'initials' => 'DA',
                        'photo' => 'https://pratamatechsolution.co.id/images/dion.jpg',
                    ],
                ],
            ],
        ];
    @endphp

    {{-- Top Profile Hero --}}
    <section class="bg-white py-14 lg:py-20 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- Left Overview --}}
                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3.5 py-1 text-xs font-semibold text-blue-700">
                        Profil Perusahaan
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
                        Mewujudkan Smart City, Smart Company, dan Smart Government
                    </h1>
                    <p class="text-base text-slate-600 leading-relaxed">
                        {{ $profile->about }}
                    </p>
                </div>

                {{-- Right Highlight Cards + Company Goal --}}
                <div class="lg:col-span-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-slate-50/70 border border-slate-200/80 p-5">
                            <div class="text-2xl sm:text-3xl font-bold text-blue-600">2021</div>
                            <div class="mt-1 text-xs sm:text-sm text-slate-600 leading-snug">Tahun berdiri &amp; mulai beroperasi</div>
                        </div>
                        <div class="rounded-2xl bg-slate-50/70 border border-slate-200/80 p-5">
                            <div class="text-2xl sm:text-3xl font-bold text-blue-600">200+</div>
                            <div class="mt-1 text-xs sm:text-sm text-slate-600 leading-snug">Instansi &amp; korporasi terlayani</div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-50/70 border border-slate-200/80 p-5">
                        <div class="text-sm font-bold text-slate-900">Tujuan Perusahaan</div>
                        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                            {{ $profile->goal }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision & Mission --}}
    <section class="bg-slate-50/70 py-16 lg:py-20 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Visi --}}
                <div class="rounded-2xl bg-white border border-slate-200/80 p-7 sm:p-8 shadow-xs flex flex-col">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </span>
                        <h2 class="text-xl font-bold text-slate-900">Visi</h2>
                    </div>

                    <p class="mt-5 text-base font-medium text-slate-800 leading-relaxed">
                        {{ $profile->vision }}
                    </p>

                    <div class="mt-6 pt-6 border-t border-slate-100 space-y-3.5 text-sm text-slate-600">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold shrink-0 mt-0.5">1</span>
                            <span>Menghadirkan sistem terintegrasi yang relevan dengan budaya kerja di Indonesia.</span>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold shrink-0 mt-0.5">2</span>
                            <span>Menjamin tingkat adopsi pengguna yang tinggi melalui pendampingan nyata.</span>
                        </div>
                    </div>
                </div>

                {{-- Misi --}}
                <div class="rounded-2xl bg-white border border-slate-200/80 p-7 sm:p-8 shadow-xs">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/>
                                <line x1="4" y1="22" x2="4" y2="15"/>
                            </svg>
                        </span>
                        <h2 class="text-xl font-bold text-slate-900">Misi</h2>
                    </div>

                    <ol class="mt-5 space-y-4">
                        @foreach ($missionItems as $index => $item)
                            <li class="flex items-start gap-3.5 text-sm sm:text-base text-slate-700 leading-relaxed">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold shrink-0 mt-0.5">
                                    {{ $index + 1 }}
                                </span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- Core Values --}}
    <section class="bg-white py-16 lg:py-20 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Nilai-Nilai Utama Kami</h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                    Empat prinsip kerja yang menjadi pedoman setiap anggota tim dalam merancang dan mendampingi proyek klien.
                </p>
            </div>

            <div id="values-grid" class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($values as $value)
                    <div class="value-card value-card-{{ $loop->iteration }} relative overflow-hidden rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs transition">
                        <span class="value-icon inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-all duration-300">
                            @switch($value['icon'])
                                @case('bulb')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M9 18h6M10 22h4M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"/>
                                    </svg>
                                    @break
                                @case('shield')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                    </svg>
                                    @break
                                @case('handshake')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                                    </svg>
                                    @break
                                @case('award')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="8" r="6"/>
                                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                                    </svg>
                                    @break
                            @endswitch
                        </span>
                        <h3 class="mt-4 text-base font-bold text-slate-900">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $value['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Struktur Organisasi / Jajaran Kepemimpinan --}}
    <section class="bg-slate-50 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Struktur Organisasi</h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                    Susunan organisasi dan tim kami yang siap melayani kebutuhan transformasi digital Anda.
                </p>
            </div>

            {{-- Bagan Hierarki Atas (Komisaris Utama -> Komisaris -> Direktur) --}}
            <div class="mt-12 flex flex-col items-center">
                @foreach ($orgTop as $idx => $person)
                    <div class="w-full max-w-xs rounded-2xl bg-white border border-slate-300 px-5 py-4 shadow-sm hover:border-blue-400 hover:shadow-md transition flex flex-col items-center text-center">
                        <div class="relative h-16 w-16 rounded-full bg-blue-50 border-2 border-slate-300 overflow-hidden flex items-center justify-center text-base font-bold text-blue-600 shrink-0">
                            <span>{{ $person['initials'] }}</span>
                            @if (!empty($person['photo']))
                                <img src="{{ $person['photo'] }}" alt="{{ $person['name'] }}" loading="lazy"
                                    onerror="this.remove();"
                                    class="absolute inset-0 h-full w-full object-cover">
                            @endif
                        </div>
                        <h3 class="mt-3 text-sm sm:text-base font-bold text-slate-900 leading-snug">{{ $person['name'] }}</h3>
                        <span class="mt-1 inline-flex items-center rounded-full bg-blue-50 border border-blue-200 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                            {{ $person['role'] }}
                        </span>
                    </div>

                    <div class="h-6 w-px bg-slate-400" aria-hidden="true"></div>
                @endforeach
            </div>

            {{-- Cabang 3 Divisi di Bawah Direktur --}}
            <div class="relative">
                {{-- Garis penghubung horizontal desktop --}}
                <div class="hidden lg:block absolute top-0 left-[25%] right-[12.5%] h-px bg-slate-400" aria-hidden="true"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-y-8 lg:gap-y-0">
                    @foreach ($divisions as $division)
                        <div class="{{ $division['span'] }} lg:px-3 flex flex-col items-center">
                            {{-- Garis turun ke kepala divisi --}}
                            <div class="hidden lg:block h-6 w-px bg-slate-400" aria-hidden="true"></div>

                            {{-- Kepala Divisi --}}
                            @php $head = $division['head']; @endphp
                            <div class="w-full max-w-xs rounded-2xl bg-white border-2 border-blue-400 px-5 py-4 shadow-sm hover:shadow-md transition flex flex-col items-center text-center">
                                <div class="relative h-14 w-14 rounded-full bg-blue-50 border-2 border-blue-300 overflow-hidden flex items-center justify-center text-sm font-bold text-blue-600 shrink-0">
                                    <span>{{ $head['initials'] }}</span>
                                    @if (!empty($head['photo']))
                                        <img src="{{ $head['photo'] }}" alt="{{ $head['name'] }}" loading="lazy"
                                            onerror="this.remove();"
                                            class="absolute inset-0 h-full w-full object-cover">
                                    @endif
                                </div>
                                <h3 class="mt-2.5 text-sm font-bold text-slate-900 leading-snug">{{ $head['name'] }}</h3>
                                <span class="mt-0.5 text-xs font-semibold text-blue-700">{{ $head['role'] }}</span>
                            </div>

                            {{-- Garis penghubung ke anggota divisi --}}
                            <div class="h-5 w-px bg-slate-400" aria-hidden="true"></div>

                            {{-- Daftar Anggota Divisi --}}
                            <div class="w-full rounded-2xl bg-white border border-slate-300 p-3.5 shadow-sm">
                                <div class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-500 text-center">
                                    {{ $division['label'] }}
                                </div>
                                <div class="grid {{ $division['memberGrid'] }} gap-2.5">
                                    @foreach ($division['members'] as $member)
                                        <div class="rounded-xl bg-slate-50 border border-slate-300 p-3 flex items-center gap-3 hover:bg-white hover:border-blue-400 transition">
                                            <div class="relative h-11 w-11 rounded-full bg-blue-50 border border-slate-300 overflow-hidden flex items-center justify-center text-xs font-bold text-blue-600 shrink-0">
                                                <span>{{ $member['initials'] }}</span>
                                                @if (!empty($member['photo']))
                                                    <img src="{{ $member['photo'] }}" alt="{{ $member['name'] }}" loading="lazy"
                                                        onerror="this.remove();"
                                                        class="absolute inset-0 h-full w-full object-cover">
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-xs sm:text-[13px] font-bold text-slate-900 leading-snug">{{ $member['name'] }}</div>
                                                <div class="text-[11px] font-semibold text-blue-700 leading-tight mt-0.5">{{ $member['role'] }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <style>
        /* Warna bar hover & ikon tiap Nilai Utama */
        #values-grid .value-card-1 { --val-bar: linear-gradient(90deg, #d97706, #f59e0b); --val-bg: #d97706; --val-border: #fcd34d; } /* Inovasi: Oranye/Amber */
        #values-grid .value-card-2 { --val-bar: linear-gradient(90deg, #06466c, #0d74b0); --val-bg: #06466c; --val-border: #7cb4d4; } /* Integritas: Biru Navy */
        #values-grid .value-card-3 { --val-bar: linear-gradient(90deg, #e11d48, #fb7185); --val-bg: #e11d48; --val-border: #fda4af; } /* Kolaborasi: Merah/Rose */
        #values-grid .value-card-4 { --val-bar: linear-gradient(90deg, #059669, #10b981); --val-bg: #059669; --val-border: #6ee7b7; } /* Kualitas: Hijau Emerald */

        #values-grid .value-card::before {
            content: none !important;
            display: none !important;
        }

        #values-grid .value-card::after {
            content: '' !important;
            position: absolute !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            height: 4px !important;
            width: 100% !important;
            background: var(--val-bar) !important;
            transform: scaleX(0) !important;
            transform-origin: left !important;
            transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1) !important;
            opacity: 1 !important;
            pointer-events: none !important;
        }

        #values-grid .value-card:hover {
            border-color: var(--val-border) !important;
            translate: 0 -6px !important;
        }

        #values-grid .value-card:hover::after {
            transform: scaleX(1) !important;
        }

        #values-grid .value-card:hover .value-icon,
        #values-grid .value-card:hover .value-icon svg {
            color: #ffffff !important;
        }

        #values-grid .value-card:hover .value-icon {
            background-color: var(--val-bg) !important;
            rotate: 0deg !important;
            transform: scale(1.08) !important;
        }
    </style>
@endsection