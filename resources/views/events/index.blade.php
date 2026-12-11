@extends('layouts.app', [
    'title' => 'Events | MetaLink Vision',
    'description' => 'Meetups, live sessions and workshops for UK SME teams using AI to sell and market better. Free to join, in person and online.',
])

@php
    $eyebrow = 'font-display text-[13px] font-medium uppercase tracking-wide';
    $card = 'rounded-[20px] border border-line bg-white shadow-[0_8px_24px_rgba(11,43,43,0.06)] transition duration-300 hover:border-line-dark hover:shadow-[0_16px_40px_rgba(11,43,43,0.10)]';
    $chip = fn ($on) => 'shrink-0 rounded-full px-4 py-2 text-sm font-medium transition-colors '.($on ? 'bg-brand-gradient text-white' : 'border border-line bg-white text-ink hover:border-brand');
    $tones = ['mint' => 'bg-mint text-brand', 'warn' => 'bg-[#fdeee9] text-cta-dark', 'muted' => 'bg-[#eef2f2] text-muted'];
    $query = fn (array $over) => array_filter(array_merge(['when' => $when === 'past' ? 'past' : null, 'type' => $type], $over));
    $pin = '<svg class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>';
@endphp

@section('content')
    {{-- Hero --}}
    <section class="mx-auto max-w-[1512px] px-6 pt-8 lg:px-20 lg:pt-12">
        <div class="bg-brand-gradient relative grid gap-10 overflow-hidden rounded-[28px] px-6 py-10 text-white shadow-[0_24px_60px_rgba(0,56,63,0.16)] lg:grid-cols-[1.5fr_1fr] lg:items-center lg:px-16 lg:py-16">
            <div class="pointer-events-none absolute -right-24 -top-24 size-80 rounded-full bg-white/[0.07] lg:size-[460px]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-16 size-60 rounded-full bg-white/[0.05]" aria-hidden="true"></div>
            <div class="relative flex flex-col items-start gap-5">
                <p class="{{ $eyebrow }} text-accent">MetaLink Vision Events</p>
                <h1 class="font-display text-[36px] font-bold leading-[1.08] lg:text-[56px]">Meet the people building smarter growth</h1>
                <p class="max-w-[560px] text-base leading-relaxed opacity-85 lg:text-lg">Meetups, live sessions and workshops for UK SME teams using AI to sell and market better. Free to join, in person and online.</p>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <a href="#event-list" class="rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark">See upcoming events</a>
                    <a href="{{ route('webinars') }}" class="rounded-full border-[1.5px] border-white px-7 py-3.5 text-center text-[15px] font-semibold text-white transition-colors hover:bg-white hover:text-brand">Browse webinars</a>
                </div>
            </div>
            <dl class="relative grid grid-cols-3 gap-3 lg:grid-cols-1">
                @foreach ($stats as [$value, $label])
                    <div class="flex flex-col gap-1 rounded-2xl border border-white/15 bg-white/[0.08] px-4 py-4 transition duration-300 hover:border-accent/60 hover:bg-white/[0.12] lg:flex-row lg:items-center lg:gap-4 lg:px-6 lg:py-5">
                        <dt class="order-2 text-xs opacity-80 lg:text-sm">{{ $label }}</dt>
                        <dd class="order-1 font-display text-2xl font-bold lg:min-w-12 lg:text-[32px]">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- List + sidebar --}}
    <section id="event-list" class="mx-auto grid max-w-[1512px] scroll-mt-24 gap-10 px-6 py-12 lg:grid-cols-[1fr_380px] lg:gap-12 lg:px-20 lg:py-16">
        <div class="flex min-w-0 flex-col gap-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="inline-flex w-fit rounded-full bg-mint p-1" role="tablist" aria-label="Event time">
                    @foreach (['upcoming' => 'Upcoming', 'past' => 'Past events'] as $key => $label)
                        <a href="{{ route('events', array_filter(['when' => $key === 'past' ? 'past' : null, 'type' => $type])) }}#event-list" role="tab" aria-selected="{{ $when === $key ? 'true' : 'false' }}" class="rounded-full px-5 py-2 text-sm font-medium transition-colors {{ $when === $key ? 'bg-white font-semibold text-brand shadow-[0_2px_8px_rgba(11,43,43,0.08)]' : 'text-muted hover:text-ink' }}">{{ $label }}</a>
                    @endforeach
                </div>
                <div class="-mx-6 flex gap-2 overflow-x-auto px-6 pb-1 sm:mx-0 sm:overflow-visible sm:px-0 sm:pb-0">
                    <a href="{{ route('events', $query(['type' => null])) }}#event-list" class="{{ $chip(! $type) }}">All</a>
                    @foreach ($types as $key => $label)
                        <a href="{{ route('events', $query(['type' => $key])) }}#event-list" class="{{ $chip($type === $key) }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            @forelse ($events as $date => $group)
                @php $d = \Carbon\Carbon::parse($date); @endphp
                <div class="flex flex-col gap-3 md:flex-row md:gap-6">
                    <div class="flex items-baseline gap-2 md:w-32 md:shrink-0 md:flex-col md:gap-0.5 md:pt-5">
                        <p class="flex items-center gap-2 font-display text-base font-semibold"><span class="size-2 rounded-full {{ $d->isToday() ? 'bg-cta' : 'bg-brand-light' }}"></span>{{ $d->isToday() ? 'Today' : $d->format('D j M') }}</p>
                        <p class="text-[13px] text-muted md:pl-4">{{ $d->isToday() ? $d->format('D j M') : ($d->year !== $today->year ? $d->year : $d->format('l')) }}</p>
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col gap-4">
                        @foreach ($group as $event)
                            <article class="{{ $card }} group flex flex-col-reverse gap-5 p-5 sm:flex-row sm:items-center sm:justify-between lg:p-6">
                                <div class="flex min-w-0 flex-col gap-1.5">
                                    <p class="text-[13px] font-semibold text-accent-dark">{{ $event['time'] }}</p>
                                    <h3 class="font-display text-lg font-bold leading-snug group-hover:text-brand lg:text-xl">{{ $event['title'] }}</h3>
                                    <p class="text-sm text-muted">{{ $event['host'] }}</p>
                                    <p class="flex items-center gap-1.5 text-sm text-muted">{!! $pin !!}{{ $event['location'] }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-3">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $tones[$event['tone']] }}">{{ $event['badge'] }}</span>
                                        <span class="text-[13px] text-muted">{{ $event['meta'] }}</span>
                                    </div>
                                </div>
                                @include('partials.cover', ['post' => $event, 'size' => 'card', 'class' => 'h-36 w-full shrink-0 rounded-2xl sm:size-32 lg:size-36'])
                            </article>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="{{ $card }} p-10 text-center">
                    <p class="font-display text-lg font-semibold">No {{ $when === 'past' ? 'past' : 'upcoming' }} events{{ $type ? ' in '.strtolower($types[$type]) : '' }} right now.</p>
                    <a href="{{ route('events') }}#event-list" class="mt-3 inline-block text-sm font-semibold text-cta hover:underline">Show all upcoming events</a>
                </div>
            @endforelse
        </div>

        <aside class="flex flex-col gap-6">
            {{-- Mini calendar --}}
            @php
                $start = $month->startOfMonth();
                $blanks = $start->dayOfWeekIso - 1;
            @endphp
            <div class="{{ $card }} p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold">{{ $month->format('F Y') }}</h2>
                    <div class="flex gap-1">
                        <a href="{{ route('events', $query(['month' => $month->subMonth()->format('Y-m')])) }}" class="flex size-8 items-center justify-center rounded-full text-muted hover:bg-mint hover:text-brand" aria-label="Previous month"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg></a>
                        <a href="{{ route('events', $query(['month' => $month->addMonth()->format('Y-m')])) }}" class="flex size-8 items-center justify-center rounded-full text-muted hover:bg-mint hover:text-brand" aria-label="Next month"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></a>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-7 gap-y-1.5 text-center text-[13px]">
                    @foreach (['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $dow)
                        <span class="pb-1 text-xs font-medium text-muted">{{ $dow }}</span>
                    @endforeach
                    @for ($i = 0; $i < $blanks; $i++)<span></span>@endfor
                    @for ($day = 1; $day <= $start->daysInMonth; $day++)
                        @php
                            $cur = $start->setDay($day);
                            $isToday = $cur->isSameDay($today);
                            $hasEvent = in_array($cur->toDateString(), $eventDays, true);
                        @endphp
                        <span class="mx-auto flex size-9 items-center justify-center rounded-full {{ $isToday ? 'bg-brand-gradient font-semibold text-white' : ($hasEvent ? 'bg-mint font-semibold text-brand ring-1 ring-line-dark/40' : ($cur->lt($today) ? 'text-muted/50' : 'text-ink')) }}">{{ $day }}</span>
                    @endfor
                </div>
                <div class="mt-4 flex gap-5 text-xs text-muted">
                    <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-mint ring-1 ring-line-dark/60"></span>Event day</span>
                    <span class="flex items-center gap-1.5"><span class="bg-brand-gradient size-2.5 rounded-full"></span>Today</span>
                </div>
            </div>

            {{-- Where we meet --}}
            <div class="{{ $card }} p-6">
                <h2 class="font-display text-lg font-semibold">Where we meet</h2>
                <div class="relative mt-4 h-44 overflow-hidden rounded-2xl bg-mint" aria-hidden="true">
                    <div class="absolute inset-0 bg-[linear-gradient(rgba(92,151,158,.18)_1px,transparent_1px),linear-gradient(90deg,rgba(92,151,158,.18)_1px,transparent_1px)] bg-[size:28px_28px]"></div>
                    @foreach ([['Edinburgh', '46%', '12%'], ['Leeds', '58%', '38%'], ['Manchester', '40%', '44%'], ['Birmingham', '50%', '62%'], ['Bristol', '30%', '78%'], ['London', '68%', '80%']] as [$city, $x, $y])
                        <span class="absolute flex -translate-x-1/2 -translate-y-1/2 items-center gap-1.5 text-[11px] font-semibold text-ink transition duration-300 hover:scale-110" style="left: {{ $x }}; top: {{ $y }}"><span class="size-2.5 rounded-full bg-brand ring-4 ring-white/70"></span>{{ $city }}</span>
                    @endforeach
                </div>
                <p class="mt-4 text-sm leading-relaxed text-muted">{{ implode(' · ', $cities) }}</p>
            </div>

            {{-- Host --}}
            <div class="bg-brand-gradient rounded-[20px] p-6 text-white shadow-[0_16px_40px_rgba(0,56,63,0.16)] lg:p-7">
                <h2 class="font-display text-xl font-semibold">Host a MetaLink Vision meetup</h2>
                <p class="mt-2 text-sm leading-relaxed opacity-85">Run a local event for SME founders in your city. We bring the speakers, snacks and swag.</p>
                <a href="mailto:info@metalink.vision?subject=Host%20a%20MetaLink%20Vision%20meetup" class="mt-5 inline-block rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-brand transition-colors hover:bg-mint">Apply to host</a>
            </div>
        </aside>
    </section>

    {{-- On demand CTA --}}
    <section class="mx-auto max-w-[1512px] px-6 pb-16 lg:px-20 lg:pb-24">
        <div class="flex flex-col gap-6 rounded-[28px] bg-mint px-6 py-10 sm:flex-row sm:items-center sm:justify-between lg:px-14 lg:py-12">
            <div>
                <h2 class="font-display text-2xl font-bold lg:text-[32px]">Missed a session? Watch it on demand.</h2>
                <p class="mt-2 text-[15px] text-muted">Every webinar is recorded, with slides and templates you can use the same day.</p>
            </div>
            <a href="{{ route('webinars') }}#on-demand" class="shrink-0 rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark">Browse recordings</a>
        </div>
    </section>
@endsection
