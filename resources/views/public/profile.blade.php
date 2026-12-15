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

        $leadership = [
            [
                'name' => 'Hendra Pratama',
                'role' => 'Direktur Utama',
                'bio' => 'Strategi korporasi & kemitraan pemerintahan.',
                'initials' => 'HP',
            ],
            [
                'name' => 'Nadia Kusuma',
                'role' => 'Direktur Teknologi (CTO)',
                'bio' => 'Arsitektur sistem ERP, keamanan & cloud.',
                'initials' => 'NK',
            ],
            [
                'name' => 'Bagas Wijaya',
                'role' => 'Direktur Operasional',
                'bio' => 'Implementasi lapangan, jaringan & layanan 1×24 jam.',
                'initials' => 'BW',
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
                            <div class="text-2xl sm:text-3xl font-bold text-blue-600">2015</div>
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

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($values as $value)
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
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

    {{-- Leadership --}}
    <section class="bg-slate-50/70 py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Jajaran Kepemimpinan</h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                    Dipimpin oleh praktisi teknologi dan manajemen proyek yang berpengalaman mendampingi instansi dan korporasi.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($leadership as $leader)
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs flex items-center gap-4">
                        <div class="h-16 w-16 rounded-full bg-slate-100 border border-slate-200/80 flex items-center justify-center text-base font-bold text-blue-600 shrink-0">
                            {{ $leader['initials'] }}
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ $leader['name'] }}</h3>
                            <div class="text-xs font-semibold text-blue-600 mt-0.5">{{ $leader['role'] }}</div>
                            <p class="mt-1.5 text-xs sm:text-sm text-slate-500 leading-snug">{{ $leader['bio'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
