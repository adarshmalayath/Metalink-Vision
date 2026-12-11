@extends('layouts.app', [
    'title' => 'Webinars | MetaLink Vision',
    'description' => 'Short, practical sessions on sales performance, marketing-to-sales alignment and AI insights, built for UK SME teams. Join live or watch on demand.',
])

@php
    use App\Data\Home;
    $eyebrow = 'font-display text-[13px] font-medium uppercase tracking-wide text-accent-dark';
    $h2 = 'font-display text-[28px] font-bold leading-[1.1] lg:text-[40px]';
    $card = 'rounded-[20px] border border-line bg-white shadow-[0_8px_24px_rgba(11,43,43,0.06)] transition duration-300 hover:-translate-y-1 hover:border-line-dark hover:shadow-[0_16px_40px_rgba(11,43,43,0.10)]';
    $btnPrimary = 'rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark';
    $btnOutline = 'rounded-full border-[1.5px] border-brand px-7 py-3.5 text-center text-[15px] font-semibold text-brand transition-colors hover:bg-mint';
    $chip = fn ($on) => 'shrink-0 rounded-full px-4 py-2 text-sm font-medium transition-colors '.($on ? 'bg-brand-gradient text-white' : 'border border-line bg-white text-ink hover:border-brand');
@endphp

@section('content')
    {{-- Hero --}}
    <section class="bg-hero-glow">
        <div class="mx-auto flex max-w-[1512px] flex-col items-center gap-6 px-6 pb-14 pt-14 text-center lg:px-20 lg:pb-20 lg:pt-24">
            <p class="{{ $eyebrow }}">MetaLink Vision Webinars</p>
            <h1 class="max-w-[900px] font-display text-[38px] font-bold leading-[1.08] lg:text-[64px]">Learn how to grow faster, live or on demand</h1>
            <p class="max-w-[640px] text-base leading-relaxed text-muted lg:text-lg">Short, practical sessions on sales performance, marketing-to-sales alignment and AI insights, built for UK SME teams.</p>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                <a href="#upcoming" class="{{ $btnPrimary }}">See upcoming webinars</a>
                <a href="#on-demand" class="{{ $btnOutline }}">Browse on demand</a>
            </div>
        </div>
    </section>

    {{-- Upcoming --}}
    <section id="upcoming" class="mx-auto max-w-[1512px] scroll-mt-24 px-6 py-14 lg:px-20 lg:py-20" aria-labelledby="upcoming-heading">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="{{ $eyebrow }}">Upcoming</p>
                <h2 id="upcoming-heading" class="mt-2 {{ $h2 }}">Join us live</h2>
            </div>
            <a href="{{ route('events', ['type' => 'webinar']) }}" class="w-fit {{ $btnOutline }} px-6 py-3 text-sm">See all events</a>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:mt-10 lg:grid-cols-3">
            @foreach ($upcoming as $w)
                @php($d = \Carbon\Carbon::parse($w['date']))
                <article class="{{ $card }} group flex flex-col gap-4 p-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-brand-gradient flex size-14 shrink-0 flex-col items-center justify-center rounded-2xl text-white">
                            <span class="text-[10px] font-semibold uppercase tracking-wide opacity-80">{{ $d->format('M') }}</span>
                            <span class="font-display text-xl font-bold leading-none">{{ $d->format('j') }}</span>
                        </div>
                        <div class="text-[13px]">
                            <p class="flex items-center gap-1.5 font-semibold uppercase tracking-wide text-cta"><span class="size-1.5 rounded-full bg-cta"></span>Live webinar</p>
                            <p class="mt-0.5 text-muted">{{ $d->format('D') }} · {{ $w['time'] }}</p>
                        </div>
                    </div>
                    <h3 class="font-display text-lg font-bold leading-snug group-hover:text-brand">{{ $w['title'] }}</h3>
                    <p class="text-[15px] leading-relaxed text-muted">{{ $w['excerpt'] }}</p>
                    <div class="mt-auto flex items-center justify-between gap-3 pt-2">
                        <div class="flex items-center gap-2.5">
                            <span class="flex size-9 items-center justify-center rounded-full bg-mint text-xs font-semibold text-brand">MV</span>
                            <span class="text-[13px] leading-tight"><span class="block font-semibold">{{ $w['host'] }}</span><span class="text-muted">{{ $w['role'] }}</span></span>
                        </div>
                        <a href="#" class="shrink-0 rounded-full bg-cta px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-cta-dark">Register free</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- On demand --}}
    <section id="on-demand" class="scroll-mt-24 bg-mint/60 py-14 lg:py-20" aria-labelledby="ondemand-heading">
        <div class="mx-auto max-w-[1512px] px-6 lg:px-20">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="{{ $eyebrow }}">On demand</p>
                    <h2 id="ondemand-heading" class="mt-2 {{ $h2 }}">Watch whenever suits you</h2>
                </div>
                <div class="-mx-6 flex gap-2 overflow-x-auto px-6 pb-1 lg:mx-0 lg:flex-wrap lg:overflow-visible lg:px-0 lg:pb-0">
                    <a href="{{ route('webinars') }}#on-demand" class="{{ $chip(! $topic) }}">All</a>
                    @foreach ($topics as $key => $label)
                        <a href="{{ route('webinars', ['topic' => $key]) }}#on-demand" class="{{ $chip($topic === $key) }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:mt-10 lg:grid-cols-3 lg:gap-6">
                @forelse ($videos as $v)
                    <a href="#" class="{{ $card }} group flex flex-col overflow-hidden">
                        <div class="relative h-48 overflow-hidden bg-gradient-to-br {{ $v['gradient'] }} lg:h-52">
                            <div class="absolute -right-16 -top-16 size-52 rounded-full bg-white/10 transition duration-500 group-hover:scale-110"></div>
                            <div class="absolute -bottom-16 -left-10 size-36 rounded-full bg-white/[0.08]"></div>
                            <span class="absolute left-4 top-4 rounded-full bg-white/20 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-white">On demand</span>
                            <span class="absolute left-1/2 top-1/2 flex size-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-brand shadow-lg transition duration-300 group-hover:scale-110">
                                <svg class="ml-0.5 size-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z"/></svg>
                            </span>
                            <span class="absolute bottom-4 right-4 rounded-full bg-ink/70 px-2.5 py-1 text-xs font-semibold text-white">{{ $v['minutes'] }} min</span>
                        </div>
                        <div class="flex flex-1 flex-col items-start gap-3 p-6">
                            @include('partials.tag', ['label' => $topics[$v['topic']]])
                            <h3 class="font-display text-lg font-bold leading-snug group-hover:text-brand">{{ $v['title'] }}</h3>
                            <p class="mt-auto text-[13px] text-muted">{{ \Carbon\Carbon::parse($v['date'])->format('j M Y') }} &nbsp;·&nbsp; MetaLink Vision team</p>
                        </div>
                    </a>
                @empty
                    <p class="text-muted">No recordings in this topic yet.</p>
                @endforelse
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
