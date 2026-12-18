@extends('layouts.admin')

@php
    $isEdit = $managedUser !== null;
@endphp

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page_title', $isEdit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna')
@section('page_subtitle', 'Atur nama, email, hak akses (role), dan kata sandi yang aman.')

@section('content')
    <div class="max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 hover:text-blue-600 transition">
                &larr; Kembali ke Manajemen Pengguna
            </a>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs p-6 sm:p-8">
            <form method="POST"
                action="{{ $isEdit ? route('admin.users.update', $managedUser->encryptedId()) : route('admin.users.store') }}"
                class="space-y-5">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" value="{{ old('name', $managedUser?->name) }}" required
                        placeholder="Nama lengkap pengguna"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input id="email" name="email" type="email" value="{{ old('email', $managedUser?->email) }}" required
                        placeholder="nama@pratamatechsolution.co.id"
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-700">
                        Role Hak Akses <span class="text-rose-500">*</span>
                    </label>
                    <select id="role" name="role" required
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="editor" {{ old('role', $managedUser?->role ?? 'editor') === 'editor' ? 'selected' : '' }}>
                            Editor (Dashboard, Berita &amp; Kategori, Profil, Galeri, Pesan)
                        </option>
                        <option value="admin" {{ old('role', $managedUser?->role) === 'admin' ? 'selected' : '' }}>
                            Admin (Akses Penuh termasuk Pengguna &amp; Pengaturan Website)
                        </option>
                    </select>
                    @error('role')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 border-t border-slate-100 space-y-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">
                            Kata Sandi {!! $isEdit ? '<span class="text-xs font-normal text-slate-400">(kosongkan jika tidak diubah)</span>' : '<span class="text-rose-500">*</span>' !!}
                        </label>
                        <input id="password" name="password" type="password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password"
                            placeholder="{{ $isEdit ? 'Biarkan kosong jika tetap' : 'Minimal 8 karakter' }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">
                            Konfirmasi Kata Sandi {!! $isEdit ? '' : '<span class="text-rose-500">*</span>' !!}
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password" {{ $isEdit ? '' : 'required' }} autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs text-slate-600">
                        <p class="font-semibold text-slate-700">Syarat Keamanan Kata Sandi:</p>
                        <ul class="mt-1.5 list-disc list-inside space-y-0.5">
                            <li>Minimal 8 karakter</li>
                            <li>Mengandung minimal 1 huruf kapital (A–Z)</li>
                            <li>Mengandung minimal 1 angka (0–9)</li>
                            <li>Mengandung minimal 1 simbol (contoh: ! @ # $ % &amp; *)</li>
                        </ul>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-xl bg-blue-600 hover:bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition cursor-pointer">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun Pengguna' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
