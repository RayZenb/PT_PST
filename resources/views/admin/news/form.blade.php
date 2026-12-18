@extends('layouts.admin')

@php
    $isEdit = $news !== null;
@endphp

@section('title', $isEdit ? 'Edit Berita' : 'Tulis Berita')
@section('page_title', $isEdit ? 'Edit Berita & Artikel' : 'Tulis Berita Baru')
@section('page_subtitle', 'Lengkapi detail artikel, pilih kategori, dan unggah thumbnail.')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
            &larr; Kembali ke Daftar Berita
        </a>
    </div>

    <form method="POST"
        action="{{ $isEdit ? route('admin.news.update', $news->encryptedId()) : route('admin.news.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- Main Content Column --}}
        <div class="lg:col-span-8 space-y-6">
            <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs p-6 space-y-5">
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700">
                        Judul Berita <span class="text-rose-500">*</span>
                    </label>
                    <input id="title" name="title" type="text" value="{{ old('title', $news?->title) }}" required
                        placeholder="Masukkan judul artikel atau berita..."
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('title')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-semibold text-slate-700">
                        Slug URL <span class="text-xs font-normal text-slate-400">(otomatis dari judul jika dikosongkan)</span>
                    </label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $news?->slug) }}"
                        placeholder="judul-artikel-otomatis"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-mono text-slate-800 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('slug')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="excerpt" class="block text-sm font-semibold text-slate-700">
                        Ringkasan Singkat (Excerpt)
                    </label>
                    <textarea id="excerpt" name="excerpt" rows="2"
                        placeholder="Ringkasan singkat artikel yang tampil di kartu berita..."
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('excerpt', $news?->excerpt) }}</textarea>
                    @error('excerpt')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-semibold text-slate-700">
                        Konten Artikel <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="content" name="content" rows="12" required
                        placeholder="Tulis isi artikel lengkap di sini (mendukung paragraf teks biasa maupun tag HTML sederhana seperti <p>, <h2>, <ul>, <li>)..."
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 leading-relaxed focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('content', $news?->content) }}</textarea>
                    @error('content')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Sidebar Options Column --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs p-6 space-y-5">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Pengaturan Publikasi</h2>

                <div>
                    <label for="category_id" class="block text-sm font-semibold text-slate-700">
                        Kategori <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Pilih kategori...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $news?->category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">
                        Status Publikasi <span class="text-rose-500">*</span>
                    </label>
                    <select id="status" name="status" required
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="draft" {{ old('status', $news?->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $news?->status) === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-semibold text-slate-700">
                        Tanggal Publikasi <span class="text-xs font-normal text-slate-400">(opsional)</span>
                    </label>
                    <input id="published_at" name="published_at" type="datetime-local"
                        value="{{ old('published_at', $news?->published_at?->format('Y-m-d\TH:i')) }}"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <p class="mt-1 text-xs text-slate-400">Otomatis diisi waktu saat ini jika Published dan dibiarkan kosong.</p>
                    @error('published_at')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <a href="{{ route('admin.news.index') }}"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="flex-1 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}
                    </button>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Thumbnail Berita</h2>

                <div class="aspect-[16/10] w-full rounded-xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center">
                    <img id="thumbnail-preview"
                        src="{{ $news?->thumbnailUrl() ?: '' }}"
                        alt="Pratinjau Thumbnail"
                        class="{{ $news?->thumbnailUrl() ? '' : 'hidden ' }}h-full w-full object-cover">
                    <div id="thumbnail-placeholder" class="{{ $news?->thumbnailUrl() ? 'hidden ' : '' }}text-center p-4 text-slate-400">
                        <svg class="w-8 h-8 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path d="m21 15-5-5L5 21"/>
                        </svg>
                        <p class="mt-1.5 text-xs">Belum ada thumbnail</p>
                    </div>
                </div>

                <div>
                    <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp"
                        class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                    <p class="mt-1.5 text-xs text-slate-400">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p>
                    @error('thumbnail')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                @if ($isEdit && $news->thumbnail)
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <span>Hapus thumbnail saat ini</span>
                    </label>
                @endif
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        if (titleInput && slugInput) {
            let slugManuallyEdited = slugInput.value.trim() !== '';
            slugInput.addEventListener('input', () => {
                slugManuallyEdited = slugInput.value.trim() !== '';
            });
            titleInput.addEventListener('input', () => {
                if (slugManuallyEdited) return;
                slugInput.value = titleInput.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            });
        }

        const thumbInput = document.getElementById('thumbnail');
        const thumbPreview = document.getElementById('thumbnail-preview');
        const thumbPlaceholder = document.getElementById('thumbnail-placeholder');

        thumbInput?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file || !thumbPreview || !thumbPlaceholder) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                thumbPreview.src = e.target?.result;
                thumbPreview.classList.remove('hidden');
                thumbPlaceholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
