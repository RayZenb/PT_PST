<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex items-center justify-center p-6">
    <div class="max-w-md w-full rounded-2xl bg-white border border-slate-200/90 shadow-sm p-8 text-center">
        <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="10"/>
                <path stroke-linecap="round" d="m4.93 4.93 14.14 14.14"/>
            </svg>
        </div>
        <p class="mt-4 text-xs font-bold uppercase tracking-wider text-rose-600">Error 403</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">Akses Ditolak</h1>
        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>
        <div class="mt-6 flex items-center justify-center gap-3">
            @auth
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition">
                    Kembali ke Dashboard
                </a>
            @else
                <a href="{{ route('home') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition">
                    Kembali ke Beranda
                </a>
            @endauth
        </div>
    </div>
</body>
</html>
