@extends('layouts.app', [
    'title' => 'Pricing | MetaLink Vision',
    'description' => 'Starter, Growth and Scale plans for growing revenue teams. Tell us how you work and we will recommend the right fit. Price on request.',
])

@php
    use App\Data\Pricing;
    $features = Pricing::FEATURES;
    $plans = Pricing::plans();
    $check = '<svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';
@endphp

@section('content')
    {{-- Header --}}
    <section class="bg-hero-glow">
        <div class="mx-auto flex max-w-[1512px] flex-col items-center gap-7 px-6 pb-12 pt-14 text-center lg:px-20 lg:pb-16 lg:pt-24">
            <div class="flex flex-col items-center gap-4">
                <p class="font-display text-[13px] font-medium tracking-wide text-accent-dark">PRICING</p>
                <h1 class="max-w-[820px] font-display text-[40px] font-bold leading-[1.05] lg:text-[64px]">Plans built for growing revenue teams</h1>
                <p class="max-w-[640px] text-base leading-relaxed text-muted lg:text-lg">Starter, Growth, and Scale. Tell us how you work and we will recommend the right fit. Price on request.</p>
            </div>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                <a href="{{ Pricing::DEMO_URL }}" class="rounded-full bg-cta px-7 py-3.5 text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(194,65,44,0.25)] transition-colors hover:bg-cta-dark">Book a free demo</a>
                <a href="{{ Pricing::SALES_URL }}" class="rounded-full border-[1.5px] border-brand px-7 py-3.5 text-[15px] font-semibold text-brand transition-colors hover:bg-mint">Talk to sales</a>
            </div>
        </div>
    </section>

    {{-- Plan cards --}}
    <section class="mx-auto max-w-[1512px] px-6 pb-16 lg:px-20 lg:pb-24" aria-labelledby="plans-heading">
        <h2 id="plans-heading" class="sr-only">Plans</h2>
        <div class="mx-auto grid max-w-[1200px] gap-6 lg:grid-cols-3 lg:items-stretch">
            @foreach ($plans as $i => $plan)
                @php
                    $hl = (bool) $plan['highlight'];
                    $prev = $i > 0 ? $plans[$i - 1]['includes'] : [];
                    $shown = array_values(array_diff($plan['includes'], $prev));
                @endphp
                <article class="relative flex flex-col rounded-[24px] p-7 transition duration-300 hover:-translate-y-1 lg:p-9 {{ $hl ? 'bg-brand-gradient text-white shadow-[0_24px_48px_rgba(0,56,63,0.28)] lg:-my-4 lg:py-12' : 'border border-line bg-white shadow-[0_8px_24px_rgba(11,43,43,0.06)] hover:border-line-dark hover:shadow-[0_16px_40px_rgba(11,43,43,0.10)]' }}">
                    @if ($hl)
                        <p class="absolute -top-3.5 left-7 rounded-full bg-accent px-3.5 py-1.5 text-xs font-semibold tracking-wide text-ink lg:left-9">{{ $plan['highlight'] }}</p>
                    @endif
                    <h3 class="font-display text-2xl font-bold">{{ $plan['name'] }}</h3>
                    <p class="mt-4 font-display text-[28px] font-semibold leading-tight lg:text-[32px] {{ $hl ? 'text-white' : 'text-brand' }}">Price on request</p>
                    <p class="mt-3 text-[15px] leading-relaxed {{ $hl ? 'text-white/80' : 'text-muted' }}">{{ $plan['desc'] }}</p>

                    <a href="{{ Pricing::SALES_URL }}" class="mt-7 rounded-full py-3.5 text-center text-[15px] font-semibold transition-colors {{ $hl ? 'bg-cta text-white shadow-[0_6px_8px_rgba(0,0,0,0.2)] hover:bg-cta-dark' : 'border-[1.5px] border-brand text-brand hover:bg-mint' }}">Talk to sales<span class="sr-only"> about {{ $plan['name'] }}</span></a>

                    <div class="mt-8 border-t pt-7 {{ $hl ? 'border-white/20' : 'border-line' }}">
                        <p class="text-sm font-semibold {{ $hl ? 'text-accent' : 'text-ink' }}">{{ $plan['lead'] }}</p>
                        <ul class="mt-4 space-y-3 text-[15px]">
                            @foreach ($shown as $key)
                                <li class="flex gap-3"><span class="{{ $hl ? 'text-accent' : 'text-brand-light' }}">{!! $check !!}</span>{{ $features[$key] }}</li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Comparison --}}
    <section class="bg-mint/60 py-16 lg:py-24" aria-labelledby="compare-heading">
        <div class="mx-auto max-w-[1200px] px-6 lg:px-0">
            <div class="text-center">
                <p class="font-display text-[13px] font-medium tracking-wide text-accent-dark">COMPARE PLANS</p>
                <h2 id="compare-heading" class="mt-3 font-display text-[30px] font-bold lg:text-[44px]">What's in each plan</h2>
            </div>
            <div class="relative mt-10 overflow-x-auto rounded-[20px] border border-line bg-white">
                <table class="w-full text-left text-sm sm:text-[15px]">
                    <caption class="sr-only">Features included in Starter, Growth and Scale</caption>
                    <thead>
                        <tr class="border-b border-line">
                            <th scope="col" class="px-4 py-5 font-semibold text-muted sm:px-5 lg:px-8">Feature</th>
                            @foreach ($plans as $plan)
                                <th scope="col" class="w-[20%] px-1 py-5 text-center font-display text-sm sm:px-3 sm:text-base font-bold {{ $plan['highlight'] ? 'bg-mint text-brand' : '' }}">{{ $plan['name'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($features as $key => $label)
                            <tr class="border-b border-line last:border-0 transition-colors hover:bg-mint/40">
                                <th scope="row" class="px-4 py-4 font-medium sm:px-5 lg:px-8">{{ $label }}</th>
                                @foreach ($plans as $plan)
                                    <td class="px-1 py-4 text-center sm:px-3 {{ $plan['highlight'] ? 'bg-mint/60' : '' }}">
                                        @if (in_array($key, $plan['includes']))
                                            <span class="inline-flex text-brand-light">{!! $check !!}</span><span class="sr-only">Included</span>
                                        @else
                                            <span class="text-line-dark" aria-hidden="true">&ndash;</span><span class="sr-only">Not included</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- FAQ: answers only restate what the live pricing page says --}}
    <section class="mx-auto max-w-[860px] px-6 py-16 lg:py-24" aria-labelledby="faq-heading">
        <h2 id="faq-heading" class="text-center font-display text-[30px] font-bold lg:text-[44px]">Pricing questions</h2>
        <div class="mt-10 divide-y divide-line rounded-[20px] border border-line">
            @foreach ([
                ['Why is pricing on request?', 'Every plan is priced around how your team works. Tell us how you work and we will recommend the right fit.'],
                ['Which plan do most teams choose?', 'Most teams start on Growth. It adds AI lead qualification, email, WhatsApp and SMS follow-up, and marketing journeys to everything in Starter.'],
                ['Is onboarding included?', 'Yes. Guided onboarding is part of every plan: Starter, Growth and Scale.'],
                ['Which plan includes integrations and forecasting?', 'Scale. It adds sales intelligence and forecasting, plus integrations agreed with our team at setup.'],
            ] as [$q, $a])
                <details class="group px-6 lg:px-8">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 font-display text-[17px] font-semibold [&::-webkit-details-marker]:hidden hover:text-brand">
                        {{ $q }}
                        <span class="text-2xl font-normal leading-none text-brand-light group-open:hidden" aria-hidden="true">+</span>
                        <span class="hidden text-2xl font-normal leading-none text-brand-light group-open:inline" aria-hidden="true">&minus;</span>
                    </summary>
                    <p class="pb-5 text-[15px] leading-relaxed text-muted">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </section>

    {{-- Closing CTA --}}
    <section class="mx-auto max-w-[1512px] px-6 pb-16 lg:px-20 lg:pb-24">
        <div class="bg-brand-gradient flex flex-col items-start gap-6 rounded-[28px] px-6 py-10 text-white lg:flex-row lg:items-center lg:justify-between lg:px-16 lg:py-14">
            <div class="flex flex-col gap-3">
                <h2 class="font-display text-[28px] font-bold lg:text-[40px]">Not sure which plan fits?</h2>
                <p class="max-w-[560px] text-base leading-relaxed opacity-85 lg:text-[17px]">Tell us how you work and we will recommend the right fit.</p>
            </div>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                <a href="{{ Pricing::DEMO_URL }}" class="rounded-full bg-cta px-7 py-3.5 text-center text-[15px] font-semibold text-white transition-colors hover:bg-cta-dark">Book a free demo</a>
                <a href="{{ Pricing::SALES_URL }}" class="rounded-full border-[1.5px] border-white px-7 py-3.5 text-center text-[15px] font-semibold text-white transition-colors hover:bg-white hover:text-brand">Talk to sales</a>
            </div>
        </div>
    </section>
@endsection
