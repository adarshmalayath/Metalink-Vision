@extends('layouts.auth', ['title' => 'Dashboard | MetaLink Vision'])

@section('content')
<section class="mx-auto w-full max-w-5xl px-5 pb-10 pt-2 sm:px-8 lg:pb-6">
    @if (session('welcome'))
        <p class="auth-rise mb-6 inline-flex items-center gap-2 rounded-full border border-accent/30 bg-accent/10 px-4 py-2 text-sm text-accent"><span class="auth-chip-dot"></span>{{ session('welcome') }}</p>
    @endif

    <div class="auth-rise flex flex-wrap items-end justify-between gap-6">
        <div>
            <p class="auth-eyebrow">Dashboard</p>
            <h1 class="mt-3 font-display text-4xl font-bold sm:text-5xl">Hello, <span class="auth-gradient-text">{{ $name }}</span></h1>
            <p class="mt-3 text-white/60">Your workspace is being prepared. Features will appear here soon.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-full border border-white/20 px-6 py-3 text-sm font-semibold text-white/85 transition hover:border-[#ff9b8a]/70 hover:bg-white/5 hover:text-white">Log out</button>
        </form>
    </div>

    <div class="auth-card mt-10 auth-rise [animation-delay:120ms]">
        <div class="auth-card-inner grid gap-6 sm:grid-cols-2">
            @foreach ([
                'Full name' => $user['full_name'] ?? $name,
                'Email' => $user['email'] ?? '—',
                'Company' => ($user['company'] ?? null) ?: '—',
                'Member since' => $user['created'] ?? '—',
            ] as $label => $value)
                <div>
                    <p class="auth-label">{{ $label }}</p>
                    <p class="mt-1 text-lg font-medium text-white/90 break-words">{{ $value }}</p>
                </div>
            @endforeach
            @if ($expiresAt)
                <p class="text-xs text-white/40 sm:col-span-2">Signed in with a secure token. Session ends at {{ $expiresAt }} (server time).</p>
            @endif
        </div>
    </div>
</section>
@endsection
