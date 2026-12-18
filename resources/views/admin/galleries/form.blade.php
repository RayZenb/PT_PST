@extends('layouts.admin')

@php
    $isEdit = $gallery !== null;
    $currentType = old('type', $gallery?->type ?? 'photo');
    $currentVideoSource = old('video_source', ($gallery && $gallery->isVideo() && \App\Support\PublicFileStorage::isVideoPath($gallery->file_path)) ? 'file' : 'url');
@endphp

@section('title', $isEdit ? 'Edit Galeri' : 'Tambah Galeri')
@section('page_title', $isEdit ? 'Edit Item Galeri' : 'Tambah Item Galeri')
@section('page_subtitle', 'Pilih tipe Foto atau Video, unggah berkas atau masukkan tautan video YouTube/Vimeo.')

@section('content')
    <div class="max-w-3xl">
        <div class="mb-5">
            <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                &larr; Kembali ke Galeri
            </a>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs p-6 sm:p-8">
            <form method="POST"
                action="{{ $isEdit ? route('admin.galleries.update', $gallery->encryptedId()) : route('admin.galleries.store') }}"
                enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700">
                        Judul Dokumentasi <span class="text-rose-500">*</span>
                    </label>
                    <input id="title" name="title" type="text" value="{{ old('title', $gallery?->title) }}" required
                        placeholder="Contoh: Implementasi ERP Lantai Produksi"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('title')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-700">
                        Tipe Media <span class="text-rose-500">*</span>
                    </label>
                    <select id="type" name="type" required
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="photo" {{ $currentType === 'photo' ? 'selected' : '' }}>Foto Dokumentasi</option>
                        <option value="video" {{ $currentType === 'video' ? 'selected' : '' }}>Video Proyek</option>
                    </select>
                    @error('type')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Photo Panel --}}
                <div id="photo-fields" class="{{ $currentType === 'photo' ? '' : 'hidden ' }}space-y-4 rounded-xl border border-slate-200 bg-slate-50/60 p-5">
                    <h2 class="text-sm font-bold text-slate-800">Unggah Foto</h2>

                    @if ($isEdit && $gallery->isPhoto() && $gallery->mediaUrl())
                        <div class="w-full max-w-sm aspect-[16/10] rounded-xl overflow-hidden border border-slate-200 bg-white">
                            <img src="{{ $gallery->mediaUrl() }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover">
                        </div>
                    @endif

                    <div>
                        <label for="photo_file" class="block text-xs font-semibold text-slate-600">
                            File Foto {{ $isEdit && $gallery->isPhoto() && $gallery->file_path ? '(opsional jika tidak diganti)' : '*' }}
                        </label>
                        <input id="photo_file" name="photo_file" type="file" accept=".jpg,.jpeg,.png,.webp"
                            class="mt-1.5 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-700">
                        <p class="mt-1.5 text-xs text-slate-500">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p>
                        @error('photo_file')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Video Panel --}}
                <div id="video-fields" class="{{ $currentType === 'video' ? '' : 'hidden ' }}space-y-5 rounded-xl border border-slate-200 bg-slate-50/60 p-5">
                    <div>
                        <span class="block text-sm font-bold text-slate-800">Sumber Video</span>
                        <div class="mt-2.5 flex flex-wrap gap-4">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                <input type="radio" name="video_source" value="url" {{ $currentVideoSource === 'url' ? 'checked' : '' }}
                                    class="text-blue-600 focus:ring-blue-500">
                                <span>Tautan URL (YouTube / Vimeo)</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                <input type="radio" name="video_source" value="file" {{ $currentVideoSource === 'file' ? 'checked' : '' }}
                                    class="text-blue-600 focus:ring-blue-500">
                                <span>Unggah File Video (MP4 / WEBM)</span>
                            </label>
                        </div>
                    </div>

                    <div id="video-url-panel" class="{{ $currentVideoSource === 'url' ? '' : 'hidden ' }}space-y-4">
                        <div>
                            <label for="video_url" class="block text-xs font-semibold text-slate-600">
                                URL Video YouTube / Vimeo <span class="text-rose-500">*</span>
                            </label>
                            <input id="video_url" name="video_url" type="url" value="{{ old('video_url', $gallery?->video_url) }}"
                                placeholder="https://www.youtube.com/watch?v=..."
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            @error('video_url')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="video_thumbnail" class="block text-xs font-semibold text-slate-600">
                                Thumbnail Sampul Video <span class="text-slate-400 font-normal">(opsional)</span>
                            </label>
                            @if ($isEdit && $gallery->isVideo() && \App\Support\PublicFileStorage::isImagePath($gallery->file_path) && $gallery->mediaUrl())
                                <div class="mt-2 mb-2 w-48 aspect-[16/10] rounded-lg overflow-hidden border border-slate-200 bg-white">
                                    <img src="{{ $gallery->mediaUrl() }}" alt="Thumbnail video" class="h-full w-full object-cover">
                                </div>
                            @endif
                            <input id="video_thumbnail" name="video_thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp"
                                class="mt-1.5 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                            <p class="mt-1 text-xs text-slate-500">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p>
                            @error('video_thumbnail')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div id="video-file-panel" class="{{ $currentVideoSource === 'file' ? '' : 'hidden ' }}space-y-3">
                        @if ($isEdit && $gallery->isVideo() && \App\Support\PublicFileStorage::isVideoPath($gallery->file_path) && $gallery->mediaUrl())
                            <div class="w-full max-w-sm rounded-xl overflow-hidden border border-slate-200 bg-slate-950">
                                <video src="{{ $gallery->mediaUrl() }}" controls class="w-full aspect-video"></video>
                            </div>
                        @endif

                        <div>
                            <label for="video_file" class="block text-xs font-semibold text-slate-600">
                                File Video (MP4 / WEBM)
                            </label>
                            <input id="video_file" name="video_file" type="file" accept=".mp4,.webm"
                                class="mt-1.5 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-700">
                            <p class="mt-1.5 text-xs text-slate-500">Format: MP4 atau WEBM. Maksimal 20 MB.</p>
                            @error('video_file')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label for="caption" class="block text-sm font-semibold text-slate-700">
                        Keterangan / Caption
                    </label>
                    <textarea id="caption" name="caption" rows="3"
                        placeholder="Deskripsi singkat mengenai foto atau video proyek ini..."
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('caption', $gallery?->caption) }}</textarea>
                    @error('caption')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.galleries.index') }}"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Galeri' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const typeSelect = document.getElementById('type');
        const photoFields = document.getElementById('photo-fields');
        const videoFields = document.getElementById('video-fields');
        const sourceRadios = document.querySelectorAll('input[name="video_source"]');
        const videoUrlPanel = document.getElementById('video-url-panel');
        const videoFilePanel = document.getElementById('video-file-panel');

        const syncType = () => {
            const isVideo = typeSelect?.value === 'video';
            photoFields?.classList.toggle('hidden', isVideo);
            videoFields?.classList.toggle('hidden', !isVideo);
        };

        const syncVideoSource = () => {
            const checked = document.querySelector('input[name="video_source"]:checked')?.value || 'url';
            videoUrlPanel?.classList.toggle('hidden', checked !== 'url');
            videoFilePanel?.classList.toggle('hidden', checked !== 'file');
        };

        typeSelect?.addEventListener('change', syncType);
        sourceRadios.forEach((radio) => radio.addEventListener('change', syncVideoSource));
    });
</script>
@endpush
