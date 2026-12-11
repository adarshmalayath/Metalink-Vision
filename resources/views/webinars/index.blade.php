@extends('layouts.app', [
    'title' => 'Webinars | MetaLink Vision',
    'description' => 'Join our free live webinar: '.$webinar['title'].'.',
])

@php
    use App\Data\Home;
    $eyebrow = 'font-display text-[13px] font-medium uppercase tracking-wide text-accent-dark';
    $h2 = 'font-display text-[28px] font-bold leading-[1.1] lg:text-[40px]';
    $card = 'rounded-[20px] border border-line bg-white shadow-[0_8px_24px_rgba(11,43,43,0.06)] transition duration-300 hover:-translate-y-1 hover:border-line-dark hover:shadow-[0_16px_40px_rgba(11,43,43,0.10)]';
    $btnPrimary = 'rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark';
    $btnOutline = 'rounded-full border-[1.5px] border-brand px-7 py-3.5 text-center text-[15px] font-semibold text-brand transition-colors hover:bg-mint';
@endphp

@section('content')
    {{-- Hero --}}
    <section class="bg-hero-glow">
        <div class="mx-auto flex max-w-[1512px] flex-col items-center gap-6 px-6 pb-14 pt-14 text-center lg:px-20 lg:pb-20 lg:pt-24">
            <p class="{{ $eyebrow }}">MetaLink Vision Webinars</p>
            <h1 class="max-w-[900px] font-display text-[38px] font-bold leading-[1.08] lg:text-[64px]">Learn how AI can grow your business, live</h1>
            <p class="max-w-[640px] text-base leading-relaxed text-muted lg:text-lg">Practical insights on AI-powered CRM, sales automation and marketing for business owners, founders and sales &amp; marketing professionals.</p>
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

    {{-- Next steps --}}
    <section class="mx-auto max-w-[1512px] px-6 py-14 lg:px-20 lg:py-20" aria-labelledby="next-heading">
        <h2 id="next-heading" class="max-w-[640px] {{ $h2 }}">Turn the data you already have into your sellers’ edge.</h2>
        <div class="mt-8 grid gap-5 md:grid-cols-3 lg:mt-10">
            <a href="{{ Home::DEMO_URL }}" class="bg-brand-gradient group rounded-[20px] p-6 text-white shadow-[0_16px_40px_rgba(0,56,63,0.16)] transition duration-300 hover:-translate-y-1 lg:p-7">
                <h3 class="font-display text-xl font-semibold">Book a free demo</h3>
                <p class="mt-1.5 text-sm opacity-80">See MetaLink Vision in action.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-accent group-hover:underline">Book a demo →</span>
            </a>
            <a href="{{ Home::SALES_URL }}" class="{{ $card }} group p-6 lg:p-7">
                <h3 class="font-display text-xl font-semibold group-hover:text-brand">Talk to an expert</h3>
                <p class="mt-1.5 text-sm text-muted">No-nonsense answers.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-cta group-hover:underline">Talk to sales →</span>
            </a>
            <a href="{{ route('pricing') }}" class="{{ $card }} group p-6 lg:p-7">
                <h3 class="font-display text-xl font-semibold group-hover:text-brand">Pricing request</h3>
                <p class="mt-1.5 text-sm text-muted">Figure out the cost for you.</p>
                <span class="mt-4 inline-block text-sm font-semibold text-cta group-hover:underline">See pricing →</span>
            </a>
        </div>
    </section>
@endsection
