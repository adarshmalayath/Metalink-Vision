@extends('layouts.app', [
    'title' => 'About MetaLink Vision — AI Sales, Marketing & Growth Platform',
    'description' => 'MetaLink Vision is an AI-driven Sales, Marketing, and Business Growth platform that unifies CRM, marketing automation, sales intelligence, SEO, LinkedIn, and reporting so businesses stop losing leads and convert more customers.',
])

@php
    use App\Data\About;
    use App\Data\Home;
    $eyebrow = 'font-display text-[13px] font-medium uppercase tracking-wide text-accent-dark';
    $h2 = 'font-display text-[30px] font-bold leading-[1.1] lg:text-[44px]';
    $card = 'rounded-[20px] border border-line bg-white p-6 shadow-[0_8px_24px_rgba(11,43,43,0.06)] transition duration-300 hover:-translate-y-1 hover:border-line-dark hover:shadow-[0_16px_40px_rgba(11,43,43,0.10)] lg:p-7';
    $btnPrimary = 'rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark';
    $btnOutline = 'rounded-full border-[1.5px] border-brand px-7 py-3.5 text-center text-[15px] font-semibold text-brand transition-colors hover:bg-mint';
    $check = '<svg class="mt-0.5 size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';
@endphp

@section('content')
    {{-- Hero --}}
    <section class="bg-hero-glow">
        <div class="mx-auto grid max-w-[1512px] items-center gap-12 px-6 pb-16 pt-14 lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:px-20 lg:pb-24 lg:pt-20">
            <div class="flex flex-col items-start gap-6">
                <p class="{{ $eyebrow }}">About MetaLink Vision</p>
                <h1 class="font-display text-[36px] font-bold leading-[1.08] lg:text-[56px]">Transforming Sales, Marketing, and Customer Growth with AI</h1>
                <p class="max-w-[620px] text-base leading-relaxed text-muted lg:text-lg">MetaLink Vision is a powerful AI-driven Sales, Marketing, and Business Growth Platform designed to help businesses attract more leads, automate customer engagement, optimize marketing performance, and increase revenue.</p>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="{{ Home::DEMO_URL }}" class="{{ $btnPrimary }}">Book a free demo</a>
                    <a href="{{ Home::SALES_URL }}" class="{{ $btnOutline }}">Talk to sales</a>
                </div>
            </div>
            <figure class="rounded-[24px] bg-brand-gradient p-8 text-white shadow-[0_24px_60px_rgba(0,56,63,0.16)] lg:p-10">
                <p class="font-display text-[13px] font-medium uppercase tracking-wide text-accent">Our mission</p>
                <blockquote class="mt-4 font-display text-2xl font-semibold leading-snug lg:text-[30px]">“{{ About::MISSION }}”</blockquote>
                <figcaption class="mt-6 text-sm opacity-80">Smarter CRM. Clearer Vision.</figcaption>
            </figure>
        </div>
    </section>

    {{-- Story --}}
    <section class="mx-auto max-w-[1100px] px-6 py-16 text-center lg:py-24" aria-labelledby="story-heading">
        <h2 id="story-heading" class="{{ $eyebrow }}">Our story</h2>
        <p class="mx-auto mt-5 max-w-[860px] font-display text-xl leading-relaxed text-ink lg:text-2xl">In today's competitive digital landscape, businesses often lose valuable leads due to delayed follow-ups, disconnected systems, and ineffective marketing processes. MetaLink Vision solves these challenges by bringing CRM, Marketing Automation, AI Sales Intelligence, SEO Analytics, LinkedIn Automation, Social Media Marketing, and Business Reporting into one integrated platform.</p>
    </section>

    {{-- Why businesses choose --}}
    <section class="bg-mint/60 py-16 lg:py-24" aria-labelledby="why-heading">
        <div class="mx-auto grid max-w-[1512px] gap-10 px-6 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-20">
            <div>
                <h2 id="why-heading" class="{{ $h2 }}">Why Businesses Choose MetaLink Vision</h2>
                <div class="mt-6 space-y-4 text-base leading-relaxed text-muted lg:text-[17px]">
                    <p>Every day, businesses invest in websites, advertising campaigns, social media marketing, LinkedIn outreach, and SEO efforts. However, many leads are lost because there is no structured system to capture, nurture, and convert them.</p>
                    <p>MetaLink Vision provides the technology and automation needed to ensure every lead is tracked, engaged, and managed throughout the customer journey.</p>
                </div>
            </div>
            <div class="{{ $card }}">
                <p class="text-[15px] leading-relaxed text-ink">Whether your leads come from Google Search, LinkedIn, Facebook, WhatsApp, email campaigns, landing pages, or paid advertising, our platform helps you capture, manage, and convert them more effectively.</p>
                <ul class="mt-5 flex flex-wrap gap-2.5">
                    @foreach (About::CHANNELS as $channel)
                        <li class="rounded-full border border-line bg-mint px-4 py-2 text-sm font-medium text-brand transition duration-300 ease-out hover:scale-110 hover:border-line-dark motion-reduce:transition-none">{{ $channel }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Core solutions --}}
    <section class="mx-auto max-w-[1512px] px-6 py-16 lg:px-20 lg:py-24" aria-labelledby="solutions-heading">
        <h2 id="solutions-heading" class="text-center {{ $h2 }}">Our Core Solutions</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:mt-14 lg:grid-cols-4">
            @foreach (About::SOLUTIONS as [$icon, $title, $text])
                <article class="{{ $card }} {{ $loop->last ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-mint text-brand">@include('partials.icon', ['name' => $icon, 'class' => 'size-6'])</span>
                    <h3 class="mt-5 font-display text-lg font-semibold leading-snug">{{ $title }}</h3>
                    <p class="mt-2 text-[15px] leading-relaxed text-muted">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Stop losing leads --}}
    <section class="bg-brand-gradient py-16 text-white lg:py-24" aria-labelledby="stop-heading">
        <div class="mx-auto grid max-w-[1512px] gap-10 px-6 lg:grid-cols-2 lg:gap-16 lg:px-20">
            <div>
                <h2 id="stop-heading" class="{{ $h2 }}">Stop Losing Leads. Start Growing Faster.</h2>
                <p class="mt-6 max-w-[560px] text-base leading-relaxed text-white/80 lg:text-[17px]">MetaLink Vision helps eliminate these challenges with intelligent automation, centralized customer management, and data-driven insights that improve conversion rates and business performance.</p>
            </div>
            <div>
                <p class="font-display text-sm font-bold uppercase tracking-wide text-accent">Many businesses lose potential customers because</p>
                <ul class="mt-5 space-y-3">
                    @foreach (About::PROBLEMS as $problem)
                        <li class="flex gap-3 rounded-[16px] border border-white/15 bg-white/5 px-5 py-4 text-[15px] transition duration-300 ease-out hover:scale-105 hover:border-accent/60 hover:bg-white/10 motion-reduce:transition-none">
                            <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-cta text-xs font-bold">!</span>{{ $problem }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Built for growth --}}
    <section class="mx-auto max-w-[1512px] px-6 py-16 lg:px-20 lg:py-24" aria-labelledby="growth-heading">
        <div class="mx-auto max-w-[860px] text-center">
            <h2 id="growth-heading" class="{{ $h2 }}">Built for Growth</h2>
            <p class="mt-5 text-base leading-relaxed text-muted lg:text-lg">Whether you are a startup, small business, sales team, marketing agency, or enterprise organization, MetaLink Vision provides the tools needed to scale operations, improve customer engagement, and drive sustainable growth.</p>
            <ul class="mt-6 flex flex-wrap justify-center gap-2.5">
                @foreach (About::AUDIENCES as $audience)
                    <li class="rounded-full border border-line bg-mint px-4 py-2 text-sm font-medium text-brand transition duration-300 ease-out hover:scale-110 hover:border-line-dark motion-reduce:transition-none">{{ $audience }}</li>
                @endforeach
            </ul>
        </div>
        <p class="mt-12 text-center font-display text-lg font-semibold">Our platform supports businesses looking to:</p>
        <ul class="mx-auto mt-6 grid max-w-[1100px] gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (About::GOALS as $goal)
                <li class="{{ $card }} flex gap-3 !p-5 text-[15px] font-medium text-ink"><span class="text-brand-light">{!! $check !!}</span>{{ $goal }}</li>
            @endforeach
        </ul>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-[1512px] px-6 pb-16 lg:px-20 lg:pb-24" aria-labelledby="cta-heading">
        <div class="bg-brand-gradient grid gap-10 rounded-[28px] px-6 py-10 text-white lg:grid-cols-[1.2fr_1fr] lg:items-center lg:px-16 lg:py-14">
            <div>
                <p class="font-display text-[13px] font-medium uppercase tracking-wide text-accent">Smarter CRM. Clearer Vision.</p>
                <h2 id="cta-heading" class="mt-3 font-display text-[28px] font-bold lg:text-[40px]">Start your MetaLink Vision journey</h2>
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
                    'Location' => 'Norwich, United Kingdom',
                    'ICO Registration' => 'ZC276671',
                    'Email' => 'info@metalink.vision',
                    'Support' => 'support@metalink.vision',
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
