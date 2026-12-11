@extends('layouts.auth', ['title' => 'Start your free trial | MetaLink Vision'])

@section('content')
<section class="mx-auto grid w-full max-w-7xl items-center gap-10 px-5 pb-10 pt-2 sm:px-8 lg:grid-cols-[1fr_minmax(0,520px)] lg:gap-14 lg:pb-6">
    {{-- Left: headline + illustration --}}
    <div class="auth-rise">
        <p class="auth-eyebrow">Free trial</p>
        <h1 class="mt-3 font-display text-4xl font-bold leading-[1.08] sm:text-5xl">
            Start your <span class="auth-gradient-text">free trial</span>
        </h1>
        <p class="mt-4 max-w-md text-base text-white/65 lg:text-lg">Create your MetaLink Vision account to explore AI-powered CRM, sales intelligence and marketing automation in one connected system.</p>

        <div class="auth-hero-wrap mt-6 hidden mx-auto max-w-[420px] lg:block lg:translate-x-7">
            @include('auth.partials.laptop-hero')
        </div>
    </div>

    {{-- Right: glass form card --}}
    <div class="auth-card auth-rise [animation-delay:120ms]">
        <div class="auth-card-inner">
            <h2 class="font-display text-2xl font-semibold">Create your account</h2>
            <p class="mt-1 text-sm text-white/55">It takes less than a minute.</p>

            <form method="POST" action="{{ route('register') }}" class="mt-5 grid gap-4 sm:grid-cols-2" novalidate>
                @csrf
                <div>@include('auth.partials.field', ['name' => 'full_name', 'label' => 'Full name', 'autocomplete' => 'name', 'placeholder' => 'Jane Cooper', 'required' => true, 'autofocus' => true])</div>
                <div>@include('auth.partials.field', ['name' => 'company', 'label' => 'Company', 'autocomplete' => 'organization', 'placeholder' => 'Company Ltd', 'optional' => true])</div>
                <div class="sm:col-span-2">@include('auth.partials.field', ['name' => 'email', 'label' => 'Work email', 'type' => 'email', 'autocomplete' => 'email', 'placeholder' => 'jane@company.co.uk', 'required' => true])</div>

                <div>
                    @include('auth.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'new-password', 'placeholder' => '8+ characters', 'required' => true, 'minlength' => 8, 'toggle' => true, 'meter' => true])
                    <div class="mt-2" data-strength-meter>
                        <div class="flex gap-1.5">
                            @for ($i = 0; $i < 4; $i++)<span class="auth-meter-bar"></span>@endfor
                        </div>
                        <p class="mt-1.5 text-xs text-white/50" data-strength-label>8+ characters, upper and lower case, a number.</p>
                    </div>
                </div>

                <div>@include('auth.partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password', 'autocomplete' => 'new-password', 'placeholder' => 'Repeat password', 'required' => true, 'toggle' => true])</div>

                <div class="sm:col-span-2">
                    <label class="flex cursor-pointer items-start gap-3 text-sm text-white/70">
                        <input type="checkbox" name="terms" value="1" class="auth-check mt-0.5" @checked(old('terms'))>
                        <span>I agree to the Terms of Service and Privacy Policy.</span>
                    </label>
                    @error('terms')<p class="mt-2 text-sm text-[#ff9b8a]">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="auth-btn w-full sm:col-span-2">Start free trial</button>
            </form>

            <p class="mt-5 text-center text-sm text-white/60">Already have an account? <a href="{{ route('login') }}" class="auth-link">Log in</a></p>
        </div>
    </div>
</section>
@endsection
