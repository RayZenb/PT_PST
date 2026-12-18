@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('page_title', 'Profil Perusahaan')

@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            {{-- Left Card: Tentang Perusahaan --}}
            <section class="rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
                <div>
                    <h2 class="text-base font-bold text-[#0B162C]">Ringkasan &amp; Latar Belakang Perusahaan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Data profil utama yang ditampilkan pada halaman Profil publik.</p>
                </div>

                <div>
                    <label for="about" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tentang &amp; Sejarah Perusahaan <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="about" name="about" rows="12" required
                        placeholder="Deskripsi lengkap latar belakang dan layanan perusahaan..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 leading-relaxed focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('about', $profile->about) }}</textarea>
                    @error('about')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Right Card: Visi, Misi & Tujuan --}}
            <section class="rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
                <div>
                    <h2 class="text-base font-bold text-[#0B162C]">Visi, Misi &amp; Tujuan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pilar arah perusahaan yang tampil pada halaman Profil.</p>
                </div>

                <div>
                    <label for="goal" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tujuan Utama <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="goal" name="goal" rows="2" required
                        placeholder="Tujuan utama perusahaan..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 leading-relaxed focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('goal', $profile->goal) }}</textarea>
                    @error('goal')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="vision" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Visi Perusahaan <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="vision" name="vision" rows="3" required
                        placeholder="Visi jangka panjang perusahaan..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 leading-relaxed focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('vision', $profile->vision) }}</textarea>
                    @error('vision')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="mission" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Misi Perusahaan <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="mission" name="mission" rows="5" required
                        placeholder="Tuliskan satu poin misi per baris..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 leading-relaxed focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('mission', $profile->mission) }}</textarea>
                    <p class="mt-1.5 text-[11px] text-slate-500">Pisahkan setiap poin misi dengan baris baru (Enter) agar tampil rapi bernomor di halaman profil publik.</p>
                    @error('mission')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>
        </div>

        {{-- Bottom Save Bar --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 px-6 py-4 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                <span>
                    Terakhir diperbarui:
                    <strong class="font-semibold text-slate-700">
                        {{ $profile->updated_at ? $profile->updated_at->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                    </strong>
                </span>
                <span>&bull;</span>
                <a href="{{ route('profile') }}" target="_blank" rel="noopener noreferrer"
                    class="font-semibold text-blue-600 hover:text-blue-700">
                    Pratinjau Halaman Profil &rarr;
                </a>
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition cursor-pointer shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                <span>Simpan Profil Perusahaan</span>
            </button>
        </div>
    </form>
@endsection
