@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Website')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            {{-- Left Card: Identitas & Kontak Website --}}
            <section class="rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
                <div>
                    <h2 class="text-base font-bold text-[#06466C]">Identitas &amp; Kontak Website</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Informasi ini tampil pada navbar, footer, dan halaman Kontak publik.</p>
                </div>

                {{-- Logo Preview & Upload Box --}}
                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="h-16 w-16 rounded-xl border border-slate-200 bg-white flex items-center justify-center overflow-hidden shrink-0 p-1.5">
                        <img id="logo-preview"
                            src="{{ $setting->logoUrl() ?: '' }}"
                            alt="Logo Perusahaan"
                            class="{{ $setting->logoUrl() ? '' : 'hidden ' }}h-full w-full object-contain">
                        <span id="logo-placeholder" class="{{ $setting->logoUrl() ? 'hidden ' : '' }}inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-white">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M7 19V5h6.2a4.3 4.3 0 0 1 0 8.6H7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="15.5" cy="17.5" r="1.5" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="flex-1 min-w-0 space-y-2">
                        <div>
                            <p class="text-xs font-semibold text-[#06466C]">Pratinjau Logo Perusahaan</p>
                            <p class="text-[11px] text-slate-500">Format JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <label for="logo"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <span>Unggah Logo</span>
                                <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                            </label>

                            @if ($setting->logo)
                                <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 cursor-pointer">
                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    <span>Hapus logo</span>
                                </label>
                            @endif
                        </div>

                        @error('logo')
                            <p class="text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="company_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Perusahaan <span class="text-rose-500">*</span>
                    </label>
                    <input id="company_name" name="company_name" type="text"
                        value="{{ old('company_name', $setting->company_name) }}" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('company_name')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Kantor</label>
                    <textarea id="address" name="address" rows="3"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('address', $setting->address) }}</textarea>
                    @error('address')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $setting->email) }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Telepon</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $setting->phone) }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @error('phone')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="whatsapp" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor WhatsApp</label>
                    <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp', $setting->whatsapp) }}"
                        placeholder="+62 851-..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('whatsapp')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Right Card: Tautan Media Sosial & Simpan --}}
            <section class="rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
                <div>
                    <h2 class="text-base font-bold text-[#06466C]">Tautan Media Sosial</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Tautan media sosial resmi yang tampil di footer website publik.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="instagram" class="block text-xs font-semibold text-slate-700 mb-1.5">Instagram</label>
                        <input id="instagram" name="instagram" type="url" value="{{ old('instagram', $setting->instagram) }}"
                            placeholder="https://instagram.com/..."
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @error('instagram')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="linkedin" class="block text-xs font-semibold text-slate-700 mb-1.5">LinkedIn</label>
                        <input id="linkedin" name="linkedin" type="url" value="{{ old('linkedin', $setting->linkedin) }}"
                            placeholder="https://linkedin.com/company/..."
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @error('linkedin')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="youtube" class="block text-xs font-semibold text-slate-700 mb-1.5">YouTube</label>
                        <input id="youtube" name="youtube" type="url" value="{{ old('youtube', $setting->youtube) }}"
                            placeholder="https://youtube.com/@..."
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @error('youtube')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="facebook" class="block text-xs font-semibold text-slate-700 mb-1.5">Facebook</label>
                        <input id="facebook" name="facebook" type="url" value="{{ old('facebook', $setting->facebook) }}"
                            placeholder="https://facebook.com/..."
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @error('facebook')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-start">
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition cursor-pointer">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </section>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const logoInput = document.getElementById('logo');
        const logoPreview = document.getElementById('logo-preview');
        const logoPlaceholder = document.getElementById('logo-placeholder');

        logoInput?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file || !logoPreview || !logoPlaceholder) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                logoPreview.src = e.target?.result;
                logoPreview.classList.remove('hidden');
                logoPlaceholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
