@extends('layouts.app', [
    'title' => 'METALINK VISION — AI-Powered CRM, Sales & Marketing Automation',
    'description' => 'METALINK VISION helps businesses capture leads, automate engagement, streamline sales, and optimize marketing with one AI-powered CRM platform for revenue growth.',
])

@php
    use App\Data\Home;
    $eyebrow = 'font-display text-[13px] font-medium uppercase tracking-wide text-accent-dark';
    $h2 = 'font-display text-[30px] font-bold leading-[1.1] lg:text-[44px]';
    $card = 'rounded-[20px] border border-line bg-white p-6 shadow-[0_8px_24px_rgba(11,43,43,0.06)] transition duration-300 hover:-translate-y-1 hover:border-line-dark hover:shadow-[0_16px_40px_rgba(11,43,43,0.10)] lg:p-7';
    $btnPrimary = 'rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark';
    $btnOutline = 'rounded-full border-[1.5px] border-brand px-7 py-3.5 text-center text-[15px] font-semibold text-brand transition-colors hover:bg-mint';
@endphp

@section('content')
    {{-- Hero --}}
    <section class="bg-hero-glow">
        <div class="mx-auto grid max-w-[1512px] items-center gap-12 px-6 pb-16 pt-14 lg:grid-cols-[1.05fr_1fr] lg:gap-16 lg:px-20 lg:pb-24 lg:pt-20">
            <div class="flex flex-col items-start gap-6">
                <p class="{{ $eyebrow }}">Smarter CRM. Clearer Vision.</p>
                <h1 class="font-display text-[36px] font-bold leading-[1.08] lg:text-[56px]">AI-Powered CRM, Sales &amp; Marketing Automation Platform for Revenue Growth</h1>
                <p class="max-w-[620px] text-base leading-relaxed text-muted lg:text-lg">METALINK VISION helps businesses capture leads, automate customer engagement, streamline sales, and optimize marketing through one AI-powered platform. Increase conversions, improve productivity, and accelerate revenue growth with intelligent automation.</p>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="{{ Home::DEMO_URL }}" class="{{ $btnPrimary }}">Book a free demo</a>
                    <a href="{{ Home::SALES_URL }}" class="{{ $btnOutline }}">Talk to sales</a>
                </div>
            </div>
            <figure class="overflow-hidden rounded-[24px] border border-line bg-white shadow-[0_24px_60px_rgba(0,56,63,0.16)]">
                <figcaption class="flex items-center gap-2 border-b border-line px-5 py-3 text-xs font-medium text-muted">
                    <span class="size-2.5 rounded-full bg-cta"></span><span class="size-2.5 rounded-full bg-accent"></span><span class="size-2.5 rounded-full bg-brand-light"></span>
                    <span class="ml-2">METALINK VISION CRM · Dashboard</span>
                </figcaption>
                <img src="{{ asset('images/blog/ai-sales-crm.svg') }}" alt="METALINK VISION CRM pipeline with leads moving from new to won" class="aspect-[16/10] w-full object-cover">
            </figure>
        </div>
    </section>

    {{-- Trusted growth platform --}}
    <section class="mx-auto max-w-[1100px] px-6 py-16 text-center lg:py-24" aria-labelledby="trusted-heading">
        <p class="{{ $eyebrow }}">Trusted Growth Platform</p>
        <h2 id="trusted-heading" class="mt-3 {{ $h2 }}">Powering Smarter Growth with AI-Driven Automation</h2>
        <div class="mx-auto mt-6 max-w-[860px] space-y-4 text-base leading-relaxed text-muted lg:text-[17px]">
            <p>METALINK VISION empowers businesses to streamline operations, eliminate manual workloads, and transform every customer interaction into a growth opportunity. From lead generation and customer engagement to sales intelligence and revenue optimization, our platform connects the entire customer journey in one unified ecosystem.</p>
            <p>By combining AI-powered CRM, marketing automation, omnichannel communication, advanced analytics, and intelligent decision-making, METALINK VISION enables teams to work faster, sell smarter, and scale with confidence. Gain complete visibility, automate repetitive tasks, and unlock sustainable growth through a platform designed for the future of business.</p>
        </div>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ Home::START_URL }}" class="{{ $btnPrimary }}">Get Started Free</a>
            <a href="{{ Home::VIEW_DEMO_URL }}" class="{{ $btnOutline }}">View Demo</a>
            <a href="{{ Home::SALES_URL }}" class="{{ $btnOutline }}">Talk to Sales</a>
        </div>
    </section>

    {{-- Why choose --}}
    <section class="bg-mint/60 py-16 lg:py-24" aria-labelledby="why-heading">
        <div class="mx-auto max-w-[1512px] px-6 lg:px-20">
            <h2 id="why-heading" class="text-center {{ $h2 }}">Why Choose METALINK VISION?</h2>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-4">
                @foreach (Home::WHY as [$icon, $title, $text])
                    <article class="{{ $card }} {{ $loop->last ? 'lg:col-span-2 sm:col-span-2' : '' }}">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-mint text-brand">@include('partials.icon', ['name' => $icon, 'class' => 'size-6'])</span>
                        <h3 class="mt-5 font-display text-lg font-semibold leading-snug">{{ $title }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-muted">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
            <p class="mt-10 text-center font-display text-lg font-semibold text-brand lg:text-xl">METALINK VISION — One Platform. Intelligent Automation. Unlimited Growth.</p>
        </div>
    </section>

    {{-- Ecosystem --}}
    <section class="mx-auto max-w-[1512px] px-6 py-16 lg:px-20 lg:py-24" aria-labelledby="eco-heading">
        <h2 id="eco-heading" class="text-center {{ $h2 }}">Complete Revenue Growth Ecosystem</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-5">
            @foreach (Home::ECOSYSTEM as [$icon, $title, $text])
                <article class="{{ $card }}">
                    <span class="text-brand-light">@include('partials.icon', ['name' => $icon, 'class' => 'size-8'])</span>
                    <h3 class="mt-4 font-display text-[17px] font-semibold leading-snug">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- How it works --}}
    <section class="bg-brand-gradient py-16 text-white lg:py-24" aria-labelledby="how-heading">
        <div class="mx-auto max-w-[1512px] px-6 lg:px-20">
            <h2 id="how-heading" class="text-center {{ $h2 }}">How METALINK VISION Works</h2>
            <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-3">
                @foreach (Home::STEPS as $i => [$title, $text])
                    <li class="rounded-[20px] border border-white/15 bg-white/5 p-6 transition duration-300 ease-out hover:scale-105 hover:border-accent/60 hover:bg-white/10 motion-reduce:transition-none lg:p-7">
                        <span class="font-display text-sm font-bold tracking-wide text-accent">STEP {{ $i + 1 }}</span>
                        <h3 class="mt-2 font-display text-xl font-semibold">{{ $title }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-white/80">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Industries --}}
    <section class="mx-auto max-w-[1512px] px-6 py-16 lg:px-20 lg:py-24" aria-labelledby="ind-heading">
        <h2 id="ind-heading" class="text-center {{ $h2 }}">Industries We Serve</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-4">
            @foreach (Home::INDUSTRIES as [$icon, $title, $text])
                <article class="{{ $card }} flex gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-mint text-brand">@include('partials.icon', ['name' => $icon, 'class' => 'size-6'])</span>
                    <div>
                        <h3 class="font-display text-[17px] font-semibold leading-snug">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $text }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Results --}}
    <section class="bg-mint/60 py-16 lg:py-24" aria-labelledby="results-heading">
        <div class="mx-auto max-w-[1512px] px-6 lg:px-20">
            <div class="mx-auto max-w-[760px] text-center">
                <h2 id="results-heading" class="{{ $h2 }}">Results That Drive Business Growth</h2>
                <p class="mt-4 text-base leading-relaxed text-muted lg:text-lg">Unlock measurable outcomes with AI-powered automation, intelligent sales processes, and data-driven decision making.</p>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-4">
                @foreach (Home::RESULTS as [$title, $text])
                    <article class="{{ $card }}">
                        <span class="text-brand-light"><svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 17 9.5 11.5l3.5 3.5L20 8"/><path d="M15 8h5v5"/></svg></span>
                        <h3 class="mt-4 font-display text-[17px] font-semibold leading-snug">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
            <p class="mx-auto mt-10 max-w-[820px] text-center text-base leading-relaxed text-ink lg:text-lg">METALINK VISION empowers businesses to accelerate growth, improve efficiency, and achieve sustainable success through AI, automation, and intelligent customer engagement.</p>
        </div>
    </section>

    {{-- Start your journey --}}
    <section class="mx-auto max-w-[1512px] px-6 py-16 lg:px-20 lg:py-24" aria-labelledby="start-heading">
        <div class="bg-brand-gradient grid gap-10 rounded-[28px] px-6 py-10 text-white lg:grid-cols-[1.2fr_1fr] lg:items-center lg:px-16 lg:py-14">
            <div>
                <p class="font-display text-[13px] font-medium uppercase tracking-wide text-accent">Contact Registration</p>
                <h2 id="start-heading" class="mt-3 font-display text-[28px] font-bold lg:text-[40px]">Start your MetaLink Vision journey</h2>
                <p class="mt-3 max-w-[560px] text-base leading-relaxed opacity-85 lg:text-[17px]">Share your details once. We create a lead in MetaLink Vision CRM, qualify it with AI, assign a specialist, and follow up with next steps.</p>
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ Home::DEMO_URL }}" class="rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white transition-colors hover:bg-cta-dark">Book a free demo</a>
                    <a href="{{ Home::SALES_URL }}" class="rounded-full border-[1.5px] border-white px-7 py-3.5 text-center text-[15px] font-semibold text-white transition-colors hover:bg-white hover:text-brand">Talk to sales</a>
                </div>
            </div>
            <dl class="grid grid-cols-1 gap-x-6 gap-y-4 rounded-2xl bg-white/10 p-6 text-sm sm:grid-cols-2">
                @foreach ([
                    'Company' => 'MetaLink Vision Limited',
                    'Company Number' => '17330389',
                    'Email' => 'info@metalink.vision',
                    'Support' => 'support@metalink.vision',
                    'Location' => 'Norwich, United Kingdom',
                    'ICO Registration' => 'ZC276671',
                ] as $k => $v)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-accent">{{ $k }}</dt>
                        <dd class="mt-1">@if (str_contains($v, '@'))<a href="mailto:{{ $v }}" class="hover:underline">{{ $v }}</a>@else{{ $v }}@endif</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
@endsection
