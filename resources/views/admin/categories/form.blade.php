@extends('layouts.admin')

@php
    $isEdit = $category !== null;
@endphp

@section('title', $isEdit ? 'Edit Kategori' : 'Tambah Kategori')
@section('page_title', $isEdit ? 'Edit Kategori Berita' : 'Tambah Kategori Berita')
@section('page_subtitle', 'Slug akan dibuat otomatis dari nama kategori jika dikosongkan.')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                &larr; Kembali ke Daftar Kategori
            </a>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs p-6 sm:p-7">
            <form method="POST"
                action="{{ $isEdit ? route('admin.categories.update', $category->encryptedId()) : route('admin.categories.store') }}"
                class="space-y-5">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">
                        Nama Kategori <span class="text-rose-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" value="{{ old('name', $category?->name) }}" required
                        placeholder="Contoh: Teknologi & ERP"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-semibold text-slate-700">
                        Slug URL <span class="text-xs font-normal text-slate-400">(opsional, otomatis dari nama)</span>
                    </label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $category?->slug) }}"
                        placeholder="teknologi-erp"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-mono text-slate-800 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('slug')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.categories.index') }}"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        if (!nameInput || !slugInput) return;

        let slugManuallyEdited = slugInput.value.trim() !== '';

        slugInput.addEventListener('input', () => {
            slugManuallyEdited = slugInput.value.trim() !== '';
        });

        nameInput.addEventListener('input', () => {
            if (slugManuallyEdited) return;
            slugInput.value = nameInput.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });
    });
</script>
@endpush
