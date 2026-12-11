@extends('layouts.app', [
    'title' => 'Events | MetaLink Vision',
    'description' => 'Join our free live webinar: '.$webinar['title'].'.',
])

@php
    $eyebrow = 'font-display text-[13px] font-medium uppercase tracking-wide text-accent-dark';
@endphp

@section('content')
    {{-- Header --}}
    <section class="bg-hero-glow">
        <div class="mx-auto flex max-w-[1512px] flex-col items-center gap-5 px-6 pb-10 pt-14 text-center lg:px-20 lg:pb-14 lg:pt-24">
            <p class="{{ $eyebrow }}">MetaLink Vision Events</p>
            <h1 class="max-w-[900px] font-display text-[38px] font-bold leading-[1.08] lg:text-[64px]">Be part of the future of B2B sales</h1>
            <p class="max-w-[640px] text-base leading-relaxed text-muted lg:text-lg">Join our live webinar and discover how AI-powered CRM and Marketing Automation can transform the way your business grows.</p>
        </div>
    </section>

    {{-- The event --}}
    <section class="mx-auto max-w-[1512px] px-6 pb-12 lg:px-20 lg:pb-16" aria-labelledby="upcoming-heading">
        <h2 id="upcoming-heading" class="{{ $eyebrow }} mb-5">{{ $ended ? 'Past event' : 'Upcoming event' }}</h2>
        @include('partials.webinar-card')
    </section>

    {{-- More coming --}}
    <section class="mx-auto max-w-[1512px] px-6 pb-16 lg:px-20 lg:pb-24">
        <div class="flex flex-col gap-6 rounded-[28px] bg-mint px-6 py-10 sm:flex-row sm:items-center sm:justify-between lg:px-14 lg:py-12">
            <div>
                <h2 class="font-display text-2xl font-bold lg:text-[32px]">{{ $ended ? 'No upcoming events right now.' : 'More events coming soon.' }}</h2>
                <p class="mt-2 text-[15px] text-muted">New events will be listed here. Questions in the meantime? Email <a href="mailto:info@metalink.vision" class="font-semibold text-brand hover:underline">info@metalink.vision</a>.</p>
            </div>
            <a href="{{ route('webinars') }}" class="shrink-0 rounded-full border-[1.5px] border-brand px-7 py-3.5 text-center text-[15px] font-semibold text-brand transition-colors hover:bg-white">See webinars</a>
        </div>
    </section>
@endsection
