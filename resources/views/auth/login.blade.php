@extends('layouts.auth', ['title' => 'Log in | MetaLink Vision'])

@section('content')
<section class="mx-auto flex max-w-7xl flex-col items-center px-5 pb-20 pt-6 sm:px-8 lg:pt-12">
    <div class="auth-halo auth-rise" aria-hidden="true">
        <div class="auth-halo-ring"></div>
        <div class="auth-halo-ring delay"></div>
        <svg class="relative h-8 w-8 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/><circle cx="12" cy="15.5" r="1.4" fill="currentColor"/></svg>
    </div>

    <div class="mt-8 text-center auth-rise [animation-delay:80ms]">
        <p class="auth-eyebrow">// Secure access</p>
        <h1 class="mt-3 font-display text-4xl font-bold sm:text-5xl">Welcome <span class="auth-gradient-text">back</span></h1>
        <p class="mt-3 text-white/60">Log in to your MetaLink Vision account.</p>
    </div>

    <div class="auth-card mt-10 w-full max-w-[440px] auth-rise [animation-delay:160ms]">
        <div class="auth-card-inner">
            @if (session('status'))
                <p class="mb-5 rounded-xl border border-accent/30 bg-accent/10 px-4 py-3 text-sm text-accent">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
                @csrf
                @include('auth.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email', 'placeholder' => 'jane@company.co.uk', 'required' => true, 'autofocus' => true])
                @include('auth.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'current-password', 'placeholder' => 'Your password', 'required' => true, 'toggle' => true])

                <label class="flex cursor-pointer items-center gap-3 text-sm text-white/70">
                    <input type="checkbox" name="remember" value="1" class="auth-check" @checked(old('remember'))>
                    Keep me logged in for 7 days
                </label>

                <button type="submit" class="auth-btn w-full">Log in</button>
            </form>

            <p class="mt-6 text-center text-sm text-white/60">New to MetaLink Vision? <a href="{{ route('register') }}" class="auth-link">Start free trial</a></p>
        </div>
    </div>
</section>
@endsection
