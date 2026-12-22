<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — {{ $siteSettings['company_name'] }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#1A3524] flex items-center justify-center p-5 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="{{ asset('images/site/hero-shells-bg.jpg') }}" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-[#13281B] via-[#1A3524]/85 to-[#13281B]"></div>
    </div>

    <div class="relative w-full max-w-md bg-[#F7F5EE] rounded-[2rem] border border-[#E0D8C8] shadow-2xl p-8 sm:p-10 space-y-6">
        <div class="text-center space-y-2">
            <img src="{{ asset('images/brand/logo-pt.svg') }}" alt="Logo {{ $siteSettings['company_name'] }}" width="64" height="64" class="w-16 h-16 rounded-full mx-auto shadow-md">
            <h1 class="font-display text-3xl text-[#1A3524]">Dashboard Admin</h1>
            <p class="text-xs sm:text-sm text-[#5B6B60]">{{ $siteSettings['company_name'] }} · Pengelolaan Katalog & Penawaran</p>
        </div>

        @if(session('success'))
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-[#1A3524] mb-1.5">Email Admin</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" placeholder="admin@borneoisland.co.id" class="w-full px-4 py-3 rounded-2xl bg-white border border-[#E0D8C8] text-sm text-[#1A3524] focus:outline-none focus:border-[#1A3524]">
            </div>
            <div>
                <label for="password" class="block text-xs font-bold text-[#1A3524] mb-1.5">Kata Sandi</label>
                <input id="password" name="password" type="password" required placeholder="••••••••" class="w-full px-4 py-3 rounded-2xl bg-white border border-[#E0D8C8] text-sm text-[#1A3524] focus:outline-none focus:border-[#1A3524]">
            </div>
            <label class="inline-flex items-center gap-2 text-xs text-[#5B6B60] cursor-pointer">
                <input type="checkbox" name="remember" class="rounded accent-[#1A3524]">
                <span>Ingat sesi saya</span>
            </label>
            <button type="submit" class="btn-primary w-full text-sm !py-3.5 cursor-pointer">
                Masuk ke Dashboard →
            </button>
        </form>

        <div class="pt-4 border-t border-[#E0D8C8] text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#5B6B60] hover:text-[#1A3524]">← Kembali ke Katalog Website</a>
        </div>
    </div>
</body>
</html>

