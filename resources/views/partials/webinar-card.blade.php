{{-- The live webinar, shown on /events and /webinars. Vars: $webinar, $ended --}}
@php $d = \Carbon\Carbon::parse($webinar['date']); @endphp
<article class="group grid overflow-hidden rounded-[28px] border border-line bg-white shadow-[0_16px_40px_rgba(11,43,43,0.08)] transition-colors duration-300 hover:border-line-dark lg:grid-cols-[0.9fr_1.1fr]">
    <div class="bg-brand-gradient relative flex flex-col justify-between gap-8 overflow-hidden p-6 text-white lg:p-10">
        <div class="pointer-events-none absolute -right-20 -top-20 size-64 rounded-full bg-white/[0.08] transition duration-500 group-hover:scale-110" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-12 size-44 rounded-full bg-white/[0.06]" aria-hidden="true"></div>
        <div class="relative flex items-center gap-4">
            <div class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-white text-brand">
                <span class="text-[11px] font-semibold uppercase tracking-wide">{{ $d->format('M') }}</span>
                <span class="font-display text-2xl font-bold leading-none">{{ $d->format('j') }}</span>
            </div>
            <div>
                <p class="flex items-center gap-1.5 text-[13px] font-semibold uppercase tracking-wide {{ $ended ? 'text-white/70' : 'text-accent' }}">
                    <span class="size-1.5 rounded-full {{ $ended ? 'bg-white/70' : 'bg-accent' }}"></span>{{ $ended ? 'Webinar ended' : $webinar['format'] }}
                </p>
                <p class="mt-1 text-sm opacity-85">{{ $d->format('l j F Y') }}</p>
                <p class="text-sm opacity-85">{{ $webinar['time'] }}</p>
            </div>
        </div>
        <h3 class="relative font-display text-[26px] font-bold leading-[1.15] lg:text-[34px]">{{ $webinar['title'] }}</h3>
        <p class="relative text-sm font-medium opacity-85">MetaLink Vision – Smarter CRM. Clearer Vision.</p>
    </div>
    <div class="flex flex-col items-start gap-5 p-6 lg:p-10">
        <p class="text-base leading-relaxed text-ink lg:text-[17px]">{{ $webinar['intro'] }}</p>
        <p class="text-[15px] leading-relaxed text-muted">{{ $webinar['audience'] }}</p>
        <div>
            <h4 class="font-display text-[13px] font-medium uppercase tracking-wide text-accent-dark">What will you discover?</h4>
            <ul class="mt-3 space-y-2.5">
                @foreach ($webinar['discover'] as $point)
                    <li class="flex gap-2.5 text-[15px] leading-snug text-ink"><svg class="mt-0.5 size-5 shrink-0 text-brand-light" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>{{ $point }}</li>
                @endforeach
            </ul>
        </div>
        @if ($ended)
            <p class="rounded-full bg-[#eef2f2] px-4 py-2 text-sm font-semibold text-muted">This webinar has ended.</p>
        @else
            <div class="mt-1 flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center sm:gap-5">
                <a href="{{ $webinar['register_url'] }}" target="_blank" rel="noopener" class="rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark">Reserve your free place</a>
                <span class="text-sm font-medium text-cta-dark">{{ $webinar['seats'] }}</span>
            </div>
        @endif
    </div>
</article>
