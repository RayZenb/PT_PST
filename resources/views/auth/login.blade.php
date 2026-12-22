<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin Panel — {{ $siteSetting->company_name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #f8fafc;
            -webkit-box-shadow: 0 0 0 1000px #06243d inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(18px) scale(0.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes illustFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        @keyframes alertShake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-5px); }
            40% { transform: translateX(5px); }
            60% { transform: translateX(-3px); }
            80% { transform: translateX(3px); }
        }

        .login-card {
            animation: cardEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .login-stagger {
            opacity: 0;
            animation: fadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: calc(var(--step, 0) * 60ms + 120ms);
        }
        .illust-float {
            animation: illustFloat 5.5s ease-in-out infinite;
        }
        .login-stagger.illust-float {
            animation:
                fadeUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) calc(var(--step, 0) * 60ms + 120ms) forwards,
                illustFloat 5.5s ease-in-out 0.7s infinite;
        }
        .alert-shake {
            animation: alertShake 0.4s ease-out both;
        }
        .alert-closing {
            opacity: 0;
            transform: translateY(-6px) scale(0.98);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .input-group:focus-within .input-icon {
            color: #e8ae1e;
        }
        .page-leaving {
            opacity: 0;
            transform: scale(0.99);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        @media (prefers-reduced-motion: reduce) {
            .login-card, .login-stagger, .illust-float, .alert-shake {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top_left,#003a66_0%,#002543_45%,#00172b_100%)] text-white antialiased flex flex-col items-center justify-center py-8 px-4 sm:px-6 lg:px-8">

    <div id="login-card" class="login-card relative w-full max-w-[1000px] rounded-[28px] bg-gradient-to-br from-[#004070] via-[#00365f] to-[#002847] shadow-[0_30px_80px_-20px_rgba(0,0,0,0.65)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 lg:min-h-[560px]">

        {{-- Left Panel (White + Wave Divider) --}}
        <div class="relative bg-white text-slate-900 lg:col-span-5 flex flex-col justify-between p-7 sm:p-9 lg:pr-14 z-10">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    @if ($siteSetting->logoUrl())
                        <img src="{{ $siteSetting->logoUrl() }}" alt="{{ $siteSetting->company_name }}"
                            class="h-11 w-auto max-w-[160px] object-contain">
                    @else
                        <div class="flex flex-col leading-none">
                            <span class="text-[28px] font-extrabold tracking-tight flex items-baseline">
                                <span class="text-[#003b6b]">P</span>
                                <span class="text-[#e8ae1e] relative mx-[1px]">S</span>
                                <span class="text-[#003b6b]">T</span>
                            </span>
                            <span class="mt-0.5 text-[7px] font-bold tracking-[0.06em] uppercase text-[#003b6b]">
                                {{ $siteSetting->company_name }}
                            </span>
                        </div>
                    @endif
                </a>
            </div>

            <div class="my-8 lg:my-0 flex items-center justify-center login-stagger illust-float" style="--step: 2">
                @if (file_exists(public_path('images/login-illustration.png')))
                    <img src="{{ asset('images/login-illustration.png') }}"
                        alt="Ilustrasi Panel Administrasi {{ $siteSetting->company_name }}"
                        class="w-full max-w-[330px] h-auto object-contain select-none">
                @elseif (file_exists(public_path('images/login-illustration.svg')))
                    <img src="{{ asset('images/login-illustration.svg') }}"
                        alt="Ilustrasi Panel Administrasi {{ $siteSetting->company_name }}"
                        class="w-full max-w-[330px] h-auto object-contain select-none">
                @else
                    <svg viewBox="0 0 420 290" class="w-full max-w-[330px] h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M84 185c-28-2-46-24-40-50 4-17 19-30 37-31 10-34 45-58 84-54 27-26 74-26 101 0 36-3 69 22 76 57 24 4 40 27 34 51-5 20-23 32-44 32H84z" fill="#EEF5FC"/>
                        <line x1="28" y1="242" x2="392" y2="242" stroke="#CBD5E1" stroke-width="2" stroke-linecap="round"/>
                        <rect x="46" y="136" width="84" height="58" rx="8" fill="#FFFFFF" stroke="#003B6B" stroke-width="1.8"/>
                        <rect x="56" y="146" width="38" height="6" rx="3" fill="#003B6B"/>
                        <rect x="56" y="158" width="64" height="4" rx="2" fill="#BFDBFE"/>
                        <rect x="56" y="167" width="48" height="4" rx="2" fill="#BFDBFE"/>
                        <rect x="56" y="176" width="28" height="8" rx="4" fill="#E8AE1E"/>
                        <rect x="138" y="66" width="166" height="106" rx="10" fill="#FFFFFF" stroke="#003B6B" stroke-width="2"/>
                        <rect x="138" y="66" width="166" height="19" rx="9" fill="#003B6B"/>
                        <circle cx="152" cy="75.5" r="2.8" fill="#E8AE1E"/>
                        <circle cx="162" cy="75.5" r="2.8" fill="#93C5FD"/>
                        <circle cx="172" cy="75.5" r="2.8" fill="#E2E8F0"/>
                        <circle cx="174" cy="116" r="18" stroke="#E2E8F0" stroke-width="8"/>
                        <circle cx="174" cy="116" r="18" stroke="#003B6B" stroke-width="8" stroke-dasharray="68 115" transform="rotate(-90 174 116)"/>
                        <circle cx="174" cy="116" r="18" stroke="#E8AE1E" stroke-width="8" stroke-dasharray="28 115" stroke-dashoffset="-68" transform="rotate(-90 174 116)"/>
                        <rect x="210" y="114" width="10" height="22" rx="2" fill="#93C5FD"/>
                        <rect x="225" y="102" width="10" height="34" rx="2" fill="#003B6B"/>
                        <rect x="240" y="108" width="10" height="28" rx="2" fill="#E8AE1E"/>
                        <rect x="255" y="96" width="10" height="40" rx="2" fill="#003B6B"/>
                        <rect x="270" y="110" width="10" height="26" rx="2" fill="#60A5FA"/>
                        <rect x="154" y="146" width="54" height="5" rx="2.5" fill="#CBD5E1"/>
                        <rect x="154" y="156" width="84" height="5" rx="2.5" fill="#E2E8F0"/>
                        <rect x="248" y="146" width="42" height="15" rx="5" fill="#E8AE1E"/>
                        <path d="M236 28l28 11v24c0 20-12 35-28 42-16-7-28-22-28-42V39l28-11z" fill="#E8AE1E" stroke="#003B6B" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M236 36l20 8v19c0 14-8 26-20 31-12-5-20-17-20-31V44l20-8z" fill="#F5CA52" fill-opacity="0.6"/>
                        <rect x="227" y="61" width="18" height="14" rx="3" fill="#003B6B"/>
                        <path d="M231 61v-5a5 5 0 0 1 10 0v5" stroke="#003B6B" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="236" cy="68" r="2" fill="#E8AE1E"/>
                        <path d="M168 220l52-24 52 24-52 22-52-22z" fill="#DBEAFE" stroke="#003B6B" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M168 220v8l52 22 52-22v-8l-52 22-52-22z" fill="#003B6B"/>
                        <rect x="192" y="182" width="56" height="18" rx="4" fill="#0B2E4E" stroke="#003B6B" stroke-width="1.5"/>
                        <rect x="192" y="203" width="56" height="18" rx="4" fill="#133F69" stroke="#003B6B" stroke-width="1.5"/>
                        <circle cx="203" cy="191" r="2.5" fill="#E8AE1E"/>
                        <circle cx="212" cy="191" r="2.5" fill="#34D399"/>
                        <rect x="222" y="189" width="18" height="4" rx="2" fill="#60A5FA"/>
                        <circle cx="203" cy="212" r="2.5" fill="#E8AE1E"/>
                        <circle cx="212" cy="212" r="2.5" fill="#34D399"/>
                        <rect x="222" y="210" width="18" height="4" rx="2" fill="#60A5FA"/>
                        <rect x="314" y="128" width="60" height="46" rx="8" fill="#FFFFFF" stroke="#003B6B" stroke-width="1.8"/>
                        <path d="M324 162l12-11 9 7 18-16" stroke="#E8AE1E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="363" cy="142" r="3" fill="#003B6B"/>
                        <line x1="88" y1="86" x2="112" y2="70" stroke="#93C5FD" stroke-width="1.5"/>
                        <line x1="88" y1="86" x2="116" y2="104" stroke="#93C5FD" stroke-width="1.5"/>
                        <circle cx="88" cy="86" r="5" fill="#E8AE1E"/>
                        <circle cx="112" cy="70" r="4" fill="#003B6B"/>
                        <circle cx="116" cy="104" r="4" fill="#60A5FA"/>
                        <circle cx="83" cy="127" r="8" fill="#FDE68A" stroke="#003B6B" stroke-width="1.5"/>
                        <path d="M71 144c0-6 5-10 12-10s12 4 12 10v38H71v-38z" fill="#003B6B"/>
                        <path d="M88 148l16-8" stroke="#003B6B" stroke-width="6" stroke-linecap="round"/>
                        <path d="M74 182l-6 54h10l7-34 8 34h10l-8-54H74z" fill="#E8AE1E" stroke="#003B6B" stroke-width="1.4" stroke-linejoin="round"/>
                        <circle cx="145" cy="133" r="8.5" fill="#FDE68A" stroke="#003B6B" stroke-width="1.5"/>
                        <path d="M132 152c0-7 6-11 13-11s13 4 13 11v40h-26v-40z" fill="#E8AE1E" stroke="#003B6B" stroke-width="1.5"/>
                        <path d="M153 154l22-18" stroke="#E8AE1E" stroke-width="7" stroke-linecap="round"/>
                        <path d="M136 192l-8 48h11l8-32 7 32h11l-7-48h-22z" fill="#003B6B"/>
                        <circle cx="335" cy="147" r="8" fill="#FDE68A" stroke="#003B6B" stroke-width="1.5"/>
                        <path d="M324 166c0-6 5-10 11-10s11 4 11 10v34h-22v-34z" fill="#E8AE1E" stroke="#003B6B" stroke-width="1.5"/>
                        <path d="M325 171l-12 7" stroke="#E8AE1E" stroke-width="6" stroke-linecap="round"/>
                        <rect x="298" y="170" width="18" height="13" rx="2" fill="#003B6B"/>
                        <path d="M325 200l-5 40h10l6-27 6 27h10l-6-40h-21z" fill="#003B6B"/>
                    </svg>
                @endif
            </div>

            <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">
                &copy; {{ date('Y') }} {{ $siteSetting->company_name }} &mdash; Portal Administrasi Internal
            </p>

            <svg class="hidden lg:block pointer-events-none absolute top-0 -right-[58px] h-full w-[60px] text-white"
                viewBox="0 0 60 560" preserveAspectRatio="none" fill="currentColor" aria-hidden="true">
                <path d="M0,0 L16,0 C42,60 44,125 22,190 C2,250 4,315 26,380 C44,435 40,500 10,560 L0,560 Z" />
            </svg>
        </div>

        {{-- Right Panel (Dark Navy Form) --}}
        <div class="relative lg:col-span-7 flex flex-col justify-center px-6 py-10 sm:px-12 lg:pl-24 lg:pr-14">
            <div class="w-full max-w-md mx-auto lg:mx-0">
                <div class="login-stagger inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.14em] uppercase text-[#e8ae1e]" style="--step: 1">
                    <span class="h-2 w-2 rounded-full bg-[#e8ae1e]"></span>
                    <span>PST Admin</span>
                </div>
                <h1 class="login-stagger mt-2.5 text-2xl sm:text-3xl font-bold text-white tracking-tight" style="--step: 2">Panel Administrasi</h1>
                <p class="login-stagger mt-1 text-sm text-slate-300/90" style="--step: 3">{{ $siteSetting->company_name }}</p>

                @if (session('success'))
                    <div data-alert class="login-stagger mt-6 rounded-2xl bg-[#f0fdf4] border border-emerald-200/80 px-4 py-3 text-sm text-[#14532d] flex items-center justify-between gap-3 shadow-sm" style="--step: 3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12 2.3 2.3 4.7-4.6"/>
                            </svg>
                            <span class="leading-snug">{{ session('success') }}</span>
                        </div>
                        <button type="button" data-alert-close aria-label="Tutup notifikasi"
                            class="text-emerald-700/70 hover:text-emerald-900 p-1 -mr-1 rounded-lg transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div data-alert class="alert-shake mt-6 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 flex items-center justify-between gap-3 shadow-sm">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                            </svg>
                            <span class="leading-snug">{{ $errors->first() }}</span>
                        </div>
                        <button type="button" data-alert-close aria-label="Tutup pesan error"
                            class="text-rose-700/70 hover:text-rose-900 p-1 -mr-1 rounded-lg transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-5">
                    @csrf

                    <div class="login-stagger" style="--step: 4">
                        <label for="email" class="block text-xs sm:text-sm font-medium text-slate-100 mb-2">
                            Alamat Email
                        </label>
                        <div class="relative input-group">
                            <span class="input-icon pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-slate-300/80 transition-colors duration-200">
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>
                                </svg>
                            </span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                                placeholder="nama@pratamatechsolution.co.id"
                                class="w-full rounded-full border border-white/10 bg-[#06243d] pl-11 pr-5 py-3 text-sm text-white placeholder:text-slate-400/75 focus:border-[#e8ae1e] focus:outline-none focus:ring-2 focus:ring-[#e8ae1e]/20 transition">
                        </div>
                    </div>

                    <div class="login-stagger" style="--step: 5">
                        <label for="password" class="block text-xs sm:text-sm font-medium text-slate-100 mb-2">
                            Kata Sandi
                        </label>
                        <div class="relative input-group">
                            <span class="input-icon pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-slate-300/80 transition-colors duration-200">
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                    <rect x="5" y="11" width="14" height="9" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V8a4 4 0 0 1 8 0v3"/>
                                </svg>
                            </span>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full rounded-full border border-white/10 bg-[#06243d] pl-11 pr-12 py-3 text-sm text-white placeholder:text-slate-400/75 focus:border-[#e8ae1e] focus:outline-none focus:ring-2 focus:ring-[#e8ae1e]/20 transition">
                            <button type="button" id="toggle-password" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 pr-4 pl-2 flex items-center text-slate-300/80 hover:text-white transition cursor-pointer">
                                <svg id="icon-eye-open" class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="icon-eye-closed" class="w-[18px] h-[18px] hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m1 1 22 22"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="login-stagger flex items-center justify-between pt-0.5" style="--step: 6">
                        <label class="inline-flex items-center gap-2.5 text-sm text-slate-200 cursor-pointer select-none">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                                class="h-4 w-4 rounded border border-white/25 bg-[#06243d] text-[#e8ae1e] accent-[#e8ae1e] focus:ring-2 focus:ring-[#e8ae1e]/30 cursor-pointer">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button id="login-submit" type="submit" style="--step: 7"
                        class="login-stagger w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#e8ae1e] hover:bg-[#d89f14] active:scale-[0.985] px-6 py-3.5 text-sm font-bold text-[#07243d] shadow-sm transition-all duration-200 cursor-pointer disabled:opacity-80 disabled:cursor-wait">
                        <svg id="login-spinner" class="hidden h-4 w-4 animate-spin text-[#07243d]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path>
                        </svg>
                        <span id="login-submit-text">Masuk ke Admin Panel</span>
                    </button>
                </form>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const eyeOpen = document.getElementById('icon-eye-open');
            const eyeClosed = document.getElementById('icon-eye-closed');
            const form = document.querySelector('form');
            const submitBtn = document.getElementById('login-submit');
            const submitText = document.getElementById('login-submit-text');
            const spinner = document.getElementById('login-spinner');
            const loginCard = document.getElementById('login-card');
            const backLink = document.getElementById('back-home-link');

            toggleButton?.addEventListener('click', () => {
                if (!passwordInput) return;
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                eyeOpen?.classList.toggle('hidden', isPassword);
                eyeClosed?.classList.toggle('hidden', !isPassword);
            });

            document.querySelectorAll('[data-alert-close]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const alert = btn.closest('[data-alert]');
                    if (!alert) return;
                    alert.classList.add('alert-closing');
                    setTimeout(() => alert.remove(), 200);
                });
            });

            form?.addEventListener('submit', () => {
                if (!submitBtn || submitBtn.disabled) return;
                submitBtn.disabled = true;
                spinner?.classList.remove('hidden');
                if (submitText) submitText.textContent = 'Memverifikasi...';
                loginCard?.classList.add('transition-opacity', 'duration-300', 'opacity-90');
            });

            backLink?.addEventListener('click', (e) => {
                e.preventDefault();
                loginCard?.classList.add('page-leaving');
                setTimeout(() => { window.location.href = backLink.href; }, 220);
            });
        });
    </script>
</body>
</html>