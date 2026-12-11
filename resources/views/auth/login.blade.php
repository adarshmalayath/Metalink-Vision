@extends('layouts.auth', ['title' => 'Log in | MetaLink Vision'])

@section('content')
<section class="mx-auto grid w-full max-w-7xl items-center gap-10 px-5 pb-10 pt-2 sm:px-8 lg:grid-cols-[1fr_minmax(0,480px)] lg:gap-14 lg:pb-6">
    {{-- Left: headline + illustration (same as Register) --}}
    <div class="auth-rise">
        <h1 class="font-display text-4xl font-bold leading-[1.08] sm:text-5xl">
            Welcome <span class="auth-gradient-text">back</span>
        </h1>
        <p class="mt-4 max-w-md text-base text-white/65 lg:text-lg">Log in to your MetaLink Vision account.</p>

        <div class="auth-hero-wrap mt-6 hidden mx-auto max-w-[420px] lg:block lg:translate-x-7">
            @include('auth.partials.laptop-hero')
        </div>
    </div>

    {{-- Right: glass form card --}}
    <div class="auth-card auth-rise [animation-delay:120ms]">
        <div class="auth-card-inner">
            <h2 class="font-display text-2xl font-semibold">Log in</h2>
            <p class="mt-1 text-sm text-white/55">Enter your email and password.</p>

            @if (session('status'))
                <p class="mt-5 rounded-xl border border-accent/30 bg-accent/10 px-4 py-3 text-sm text-accent">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4" novalidate>
                @csrf
                @include('auth.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'autocomplete' => 'email', 'placeholder' => 'jane@company.co.uk', 'required' => true, 'autofocus' => true])
                @include('auth.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'current-password', 'placeholder' => 'Your password', 'required' => true, 'toggle' => true])

                <label class="flex cursor-pointer items-center gap-3 text-sm text-white/70">
                    <input type="checkbox" name="remember" value="1" class="auth-check" @checked(old('remember'))>
                    Keep me logged in for 30 days
                </label>

                <button type="submit" class="auth-btn w-full">Log in</button>
            </form>

            <p class="mt-5 text-center text-sm text-white/60">New to MetaLink Vision? <a href="{{ route('register') }}" class="auth-link">Start free trial</a></p>
        </div>
    </div>
</section>
@endsection
