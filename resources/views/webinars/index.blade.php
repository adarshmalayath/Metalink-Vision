@extends('layouts.app', [
    'title' => 'Webinars | MetaLink Vision',
    'description' => 'Join our free live webinar: '.$webinar['title'].'.',
])

@php
    $eyebrow = 'font-display text-[13px] font-medium uppercase tracking-wide text-accent-dark';
    $h2 = 'font-display text-[28px] font-bold leading-[1.1] lg:text-[40px]';
    $btnPrimary = 'rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark';
@endphp

@section('content')
    {{-- Hero --}}
    <section class="bg-hero-glow">
        <div class="mx-auto flex max-w-[1512px] flex-col items-center gap-6 px-6 pb-14 pt-14 text-center lg:px-20 lg:pb-20 lg:pt-24">
            <p class="{{ $eyebrow }}">MetaLink Vision Webinars</p>
            <h1 class="max-w-[900px] font-display text-[38px] font-bold leading-[1.08] lg:text-[64px]">Join our live webinar</h1>
            <p class="max-w-[640px] text-base leading-relaxed text-muted lg:text-lg">Discover how AI-powered CRM and Marketing Automation can transform the way your business grows.</p>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                <a href="#upcoming" class="{{ $btnPrimary }}">See the live webinar</a>
            </div>
        </div>
    </section>

    {{-- Live --}}
    <section id="upcoming" class="mx-auto max-w-[1512px] scroll-mt-24 px-6 py-14 lg:px-20 lg:py-20" aria-labelledby="upcoming-heading">
        <p class="{{ $eyebrow }}">{{ $ended ? 'Past webinar' : 'Upcoming' }}</p>
        <h2 id="upcoming-heading" class="mt-2 {{ $h2 }}">Join us live</h2>
        <div class="mt-8 lg:mt-10">
            @include('partials.webinar-card')
        </div>
    </section>

    {{-- On demand --}}
    <section id="on-demand" class="scroll-mt-24 bg-mint/60 py-14 lg:py-20" aria-labelledby="ondemand-heading">
        <div class="mx-auto max-w-[1512px] px-6 lg:px-20">
            <p class="{{ $eyebrow }}">On demand</p>
            <h2 id="ondemand-heading" class="mt-2 {{ $h2 }}">Watch whenever suits you</h2>
            <div class="mt-8 flex flex-col items-center gap-4 rounded-[20px] border border-dashed border-line-dark/50 bg-white px-6 py-12 text-center lg:mt-10">
                <span class="flex size-14 items-center justify-center rounded-full bg-mint text-brand">
                    <svg class="ml-0.5 size-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z"/></svg>
                </span>
                <p class="font-display text-lg font-semibold">No recordings yet</p>
                <p class="max-w-[460px] text-[15px] text-muted">On-demand webinars will appear here once they're available.</p>
                @unless ($ended)
                    <a href="#upcoming" class="mt-1 text-sm font-semibold text-cta hover:underline">Join the live webinar instead →</a>
                @endunless
            </div>
        </div>
    </section>

@endsection
