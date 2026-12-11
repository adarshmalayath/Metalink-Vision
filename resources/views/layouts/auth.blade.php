<!DOCTYPE html>
<html lang="en-GB" class="bg-[#010f12]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MetaLink Vision' }}</title>
    <meta name="robots" content="noindex">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta name="theme-color" content="#010f12">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-scene flex min-h-dvh flex-col font-sans text-white antialiased">
    {{-- Background: drifting glow orbs, perspective grid floor, faint scanlines --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="auth-orb auth-orb-1"></div>
        <div class="auth-orb auth-orb-2"></div>
        <div class="auth-orb auth-orb-3"></div>
        <div class="auth-grid"></div>
        <div class="auth-scanlines"></div>
    </div>

    <header class="relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
        <a href="{{ route('home') }}" class="auth-wordmark font-display text-lg font-bold tracking-[0.18em]">METALINK <span>VISION</span></a>
        <a href="{{ route('home') }}" class="rounded-full border border-white/15 px-4 py-2 text-sm font-medium text-white/80 transition hover:border-accent/70 hover:bg-white/5 hover:text-white">Back to site</a>
    </header>

    <main class="relative z-10 flex flex-1 items-center">
        @yield('content')
    </main>
</body>
</html>
