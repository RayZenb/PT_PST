<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — {{ $siteSetting->company_name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-admin-layout class="min-h-screen bg-[#F8FAFC] font-sans text-slate-900 antialiased selection:bg-blue-600 selection:text-white">
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
    @endphp

    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div id="admin-sidebar-backdrop"
            class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs hidden lg:hidden"
            aria-hidden="true"></div>

        {{-- Left Dark Navy Sidebar --}}
        <aside id="admin-sidebar" data-lenis-prevent
            class="fixed inset-y-0 left-0 lg:fixed lg:inset-y-0 lg:left-0 z-50 w-64 bg-[#06466C] text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out shrink-0">
            {{-- Brand Header --}}
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    @if ($siteSetting->logoUrl())
                        <img src="{{ $siteSetting->logoUrl() }}" alt="{{ $siteSetting->company_name }}"
                            class="h-9 w-9 rounded-xl object-contain bg-white p-1 shrink-0">
                    @else
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-400 text-[#06466C] shadow-xs shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M7 19V5h6.2a4.3 4.3 0 0 1 0 8.6H7" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="15.5" cy="17.5" r="1.5" fill="currentColor"/>
                            </svg>
                        </span>
                    @endif
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-white leading-tight truncate">PST Admin</div>
                        <div class="text-[11px] text-blue-100 leading-tight truncate">CMS Pratama</div>
                    </div>
                </a>

                <button type="button" id="admin-sidebar-close" aria-label="Tutup menu"
                    class="lg:hidden inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300 hover:bg-white/10 hover:text-white transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Navigation Menu --}}
            <nav aria-label="Navigasi Admin" data-lenis-prevent class="flex-1 overflow-y-auto pl-3 pr-0 py-5 space-y-1.5">
                @php
                    $dashboardActive = request()->routeIs('admin.dashboard');
                    $newsActive = request()->routeIs('admin.news.*', 'admin.categories.*');
                    $profileActive = request()->routeIs('admin.profile.*');
                    $galleryActive = request()->routeIs('admin.galleries.*');
                    $messagesActive = request()->routeIs('admin.messages.*');
                    $usersActive = request()->routeIs('admin.users.*');
                    $settingsActive = request()->routeIs('admin.settings.*');
                @endphp

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-l-full px-4 py-2.5 text-sm transition {{ $dashboardActive ? 'bg-[#F8FAFC] text-[#06466C] font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $dashboardActive ? 'text-blue-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.news.index') }}"
                    class="flex items-center gap-3 rounded-l-full px-4 py-2.5 text-sm transition {{ $newsActive ? 'bg-[#F8FAFC] text-[#06466C] font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $newsActive ? 'text-blue-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span>Berita &amp; Kategori</span>
                </a>

                <a href="{{ route('admin.profile.edit') }}"
                    class="flex items-center gap-3 rounded-l-full px-4 py-2.5 text-sm transition {{ $profileActive ? 'bg-[#F8FAFC] text-[#06466C] font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $profileActive ? 'text-blue-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9v.01M9 12v.01M9 15v.01"/>
                    </svg>
                    <span>Profil Perusahaan</span>
                </a>

                <a href="{{ route('admin.galleries.index') }}"
                    class="flex items-center gap-3 rounded-l-full px-4 py-2.5 text-sm transition {{ $galleryActive ? 'bg-[#F8FAFC] text-[#06466C] font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $galleryActive ? 'text-blue-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>
                    </svg>
                    <span>Galeri Foto &amp; Video</span>
                </a>

                <a href="{{ route('admin.messages.index') }}"
                    class="flex items-center justify-between gap-2 rounded-l-full pl-4 pr-4 py-2.5 text-sm transition {{ $messagesActive ? 'bg-[#F8FAFC] text-[#06466C] font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium' }}">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-4 h-4 shrink-0 {{ $messagesActive ? 'text-blue-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <span class="truncate">Pesan Pengunjung</span>
                    </span>
                    @if (($unreadMessagesCount ?? 0) > 0)
                        <span class="inline-flex items-center justify-center rounded-full px-2 py-0.5 text-[11px] font-bold {{ $messagesActive ? 'bg-blue-600 text-white' : 'bg-amber-400 text-slate-900' }}">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </a>

                @if ($isAdmin)
                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center gap-3 rounded-l-full px-4 py-2.5 text-sm transition {{ $usersActive ? 'bg-[#F8FAFC] text-[#06466C] font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $usersActive ? 'text-blue-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span class="leading-snug">Pengguna<br><span class="text-xs opacity-80">(Admin/Editor)</span></span>
                    </a>

                    <a href="{{ route('admin.settings.edit') }}"
                        class="flex items-center gap-3 rounded-l-full px-4 py-2.5 text-sm transition {{ $settingsActive ? 'bg-[#F8FAFC] text-[#06466C] font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium' }}">
                        <svg class="w-4 h-4 shrink-0 {{ $settingsActive ? 'text-blue-600' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                            <circle cx="12" cy="12" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                        </svg>
                        <span>Pengaturan Website</span>
                    </a>
                @endif
            </nav>

            {{-- Sidebar Footer: Company Info + Logout --}}
            <div class="p-4 border-t border-white/10 shrink-0 space-y-3">
                <div class="flex items-center gap-2 text-xs text-slate-300">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                    </svg>
                    <span class="truncate">{{ $siteSetting->company_name }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 hover:bg-rose-500/20 hover:border-rose-400/40 px-3 py-2 text-xs font-semibold text-slate-200 hover:text-white transition cursor-pointer">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Right Content Wrapper --}}
        <div class="flex-1 min-w-0 flex flex-col lg:pl-64">
            {{-- Top White Bar --}}
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="admin-sidebar-open" aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#06466C] truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <div class="hidden sm:inline-flex items-center gap-2 rounded-full border border-slate-200/90 bg-slate-50/70 pl-3.5 pr-1.5 py-1 text-xs font-semibold text-slate-700">
                        <span>{{ $user->name }}</span>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $isAdmin ? 'bg-blue-100/80 text-blue-700' : 'bg-emerald-100/80 text-emerald-700' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-1.5 text-xs sm:text-sm font-medium text-slate-700 shadow-2xs transition">
                        <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15 3 21 3 21 9"/>
                            <line x1="10" y1="14" x2="21" y2="3"/>
                        </svg>
                        <span>Lihat Website</span>
                    </a>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div data-flash-banner
                        class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" data-flash-close aria-label="Tutup notifikasi"
                            class="text-emerald-700 hover:text-emerald-900 p-0.5 rounded-lg">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div data-flash-banner
                        class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-900 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" data-flash-close aria-label="Tutup notifikasi"
                            class="text-rose-700 hover:text-rose-900 p-0.5 rounded-lg">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-900">
                        <p class="font-semibold">Mohon periksa kembali data yang Anda masukkan:</p>
                        <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs sm:text-sm text-rose-800">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Reusable Delete Confirmation Modal --}}
    <div id="admin-delete-modal" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title"
        class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl p-6">
            <div class="flex items-start gap-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                    </svg>
                </span>
                <div>
                    <h2 id="delete-modal-title" class="text-base font-bold text-slate-900">Konfirmasi Hapus</h2>
                    <p id="delete-modal-message" class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                        Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" id="delete-modal-cancel"
                    class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-700 transition">
                    Batal
                </button>
                <form id="delete-modal-form" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-xl bg-rose-600 hover:bg-rose-700 px-4 py-2 text-sm font-semibold text-white shadow-xs transition cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');

            const toggleSidebar = (open) => {
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open);
            };

            openBtn?.addEventListener('click', () => toggleSidebar(true));
            closeBtn?.addEventListener('click', () => toggleSidebar(false));
            backdrop?.addEventListener('click', () => toggleSidebar(false));

            document.querySelectorAll('[data-flash-close]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    btn.closest('[data-flash-banner]')?.remove();
                });
            });

            const deleteModal = document.getElementById('admin-delete-modal');
            const deleteForm = document.getElementById('delete-modal-form');
            const deleteMessage = document.getElementById('delete-modal-message');
            const deleteCancel = document.getElementById('delete-modal-cancel');

            document.querySelectorAll('[data-confirm-delete]').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    const action = trigger.getAttribute('data-action');
                    const message = trigger.getAttribute('data-message');
                    if (deleteForm && action) {
                        deleteForm.setAttribute('action', action);
                    }
                    if (deleteMessage && message) {
                        deleteMessage.textContent = message;
                    }
                    deleteModal?.classList.remove('hidden');
                });
            });

            const closeDeleteModal = () => deleteModal?.classList.add('hidden');
            deleteCancel?.addEventListener('click', closeDeleteModal);
            deleteModal?.addEventListener('click', (event) => {
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && deleteModal && !deleteModal.classList.contains('hidden')) {
                    closeDeleteModal();
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
