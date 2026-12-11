@extends('layouts.auth', ['title' => 'Start your free trial | MetaLink Vision'])

@section('content')
<section class="mx-auto grid max-w-7xl items-center gap-12 px-5 pb-20 pt-4 sm:px-8 lg:grid-cols-[1fr_minmax(0,480px)] lg:gap-16 lg:pt-10">
    {{-- Left: headline + holographic orbit --}}
    <div class="auth-rise">
        <p class="auth-eyebrow">// Free trial</p>
        <h1 class="mt-4 font-display text-4xl font-bold leading-[1.08] sm:text-5xl lg:text-6xl">
            Start your <span class="auth-gradient-text">free trial</span>
        </h1>
        <p class="mt-5 max-w-md text-lg text-white/65">Create your MetaLink Vision account to explore AI-powered CRM, sales intelligence and marketing automation in one connected system.</p>

        <div class="auth-orbit mt-12 hidden lg:block" aria-hidden="true">
            <div class="auth-orbit-ring r1"><span></span></div>
            <div class="auth-orbit-ring r2"><span></span></div>
            <div class="auth-orbit-ring r3"><span></span></div>
            <div class="auth-orbit-core">MV</div>
        </div>

        <ul class="mt-10 flex flex-wrap gap-3 lg:mt-12">
            @foreach (['AES-256 encrypted password', 'JWT-secured session', 'Secure MySQL storage'] as $chip)
                <li class="auth-chip"><span class="auth-chip-dot"></span>{{ $chip }}</li>
            @endforeach
        </ul>
    </div>

    {{-- Right: glass form card --}}
    <div class="auth-card auth-rise [animation-delay:120ms]">
        <div class="auth-card-inner">
            <h2 class="font-display text-2xl font-semibold">Create your account</h2>
            <p class="mt-1.5 text-sm text-white/55">It takes less than a minute.</p>

            <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-5" novalidate>
                @csrf
                @include('auth.partials.field', ['name' => 'full_name', 'label' => 'Full name', 'autocomplete' => 'name', 'placeholder' => 'Jane Cooper', 'required' => true, 'autofocus' => true])
                @include('auth.partials.field', ['name' => 'email', 'label' => 'Work email', 'type' => 'email', 'autocomplete' => 'email', 'placeholder' => 'jane@company.co.uk', 'required' => true])
                @include('auth.partials.field', ['name' => 'company', 'label' => 'Company', 'autocomplete' => 'organization', 'placeholder' => 'Company Ltd', 'optional' => true])

                <div>
                    @include('auth.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'new-password', 'placeholder' => 'At least 8 characters', 'required' => true, 'minlength' => 8, 'toggle' => true, 'meter' => true])
                    <div class="mt-3" data-strength-meter>
                        <div class="flex gap-1.5">
                            @for ($i = 0; $i < 4; $i++)<span class="auth-meter-bar"></span>@endfor
                        </div>
                        <p class="mt-2 text-xs text-white/50" data-strength-label>Use 8+ characters with upper and lower case letters and a number.</p>
                    </div>
                </div>

                @include('auth.partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password', 'autocomplete' => 'new-password', 'placeholder' => 'Repeat your password', 'required' => true, 'toggle' => true])

                <div>
                    <label class="flex cursor-pointer items-start gap-3 text-sm text-white/70">
                        <input type="checkbox" name="terms" value="1" class="auth-check mt-0.5" @checked(old('terms'))>
                        <span>I agree to the Terms of Service and Privacy Policy.</span>
                    </label>
                    @error('terms')<p class="mt-2 text-sm text-[#ff9b8a]">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="auth-btn w-full">Start free trial</button>
            </form>

            <p class="mt-6 text-center text-sm text-white/60">Already have an account? <a href="{{ route('login') }}" class="auth-link">Log in</a></p>
        </div>
    </div>
</section>
@endsection
