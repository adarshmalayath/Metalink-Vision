@php
    $date = \Carbon\Carbon::parse($post['date'])->format('j M Y');
    $toc = $post['toc'] ?? ['the-challenge' => 'The challenge', 'the-approach' => 'The approach', 'next-steps' => 'Next steps'];
    $url = urlencode(route('blog.show', $post['slug']));
@endphp
@extends('layouts.app', ['title' => $post['meta_title'] ?? $post['title'].' | MetaLink Vision', 'description' => $post['excerpt']])

@section('content')
    {{-- Post header --}}
    <section class="bg-hero-glow">
        <div class="mx-auto max-w-[1352px] px-6 pb-10 pt-8 lg:px-20 lg:pb-14 lg:pt-14"><div class="max-w-[980px]">
            <nav class="flex items-center gap-2 text-[13px] text-muted" aria-label="Breadcrumb">
                <a href="{{ route('blog.index') }}" class="hover:text-brand">Blog</a>
                <span>/</span>
                <a href="{{ route('blog.index', ['category' => $post['category']]) }}" class="hover:text-brand">{{ $categories[$post['category']] }}</a>
            </nav>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                @include('partials.tag', ['label' => $categories[$post['category']]])
                <span class="text-[13px] text-muted">{{ $post['read_time'] }} min read</span>
            </div>
            <h1 class="mt-4 font-display text-[32px] font-bold leading-[1.1] lg:text-[54px]">{{ $post['title'] }}</h1>
            <p class="mt-5 max-w-[820px] text-base leading-relaxed text-muted lg:text-lg">{{ $post['excerpt'] }}</p>
            <div class="mt-8 flex flex-col gap-5 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-full bg-mint text-sm font-semibold text-brand">{{ \App\Data\Posts::initials($post['author']) }}</span>
                    <div>
                        <p class="text-sm font-semibold">{{ $post['author'] }}</p>
                        <p class="text-[13px] text-muted">{{ $post['role'] }} &nbsp;·&nbsp; Published {{ $date }}</p>
                    </div>
                </div>
                @include('partials.share', ['url' => $url, 'title' => urlencode($post['title'])])
            </div>
        </div>
    </div>
    </section>

    {{-- Cover --}}
    <div class="mx-auto max-w-[1352px] px-6 lg:px-20">
        @include('partials.cover', ['post' => $post, 'size' => 'hero', 'class' => 'h-56 rounded-[28px] sm:h-80 lg:h-[460px]'])
    </div>

    {{-- Body with table of contents --}}
    <div class="mx-auto grid max-w-[1352px] gap-10 px-6 py-12 lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-16 lg:px-20 lg:py-16">
        <aside class="lg:sticky lg:top-[110px] lg:self-start">
            <details class="group rounded-2xl border border-line bg-white p-5 transition-colors duration-300 hover:border-line-dark " open>
                <summary class="flex cursor-pointer list-none items-center justify-between font-display text-xs font-bold tracking-[0.08em] text-accent-dark lg:pointer-events-none [&::-webkit-details-marker]:hidden">
                    ON THIS PAGE <span class="text-muted transition group-open:rotate-180 lg:hidden">▾</span>
                </summary>
                <ol class="mt-4 flex flex-col gap-1 border-l border-line">
                    @foreach ($toc as $id => $label)
                        <li><a href="#{{ $id }}" class="-ml-px block border-l-2 border-transparent py-1.5 pl-4 text-sm text-muted hover:border-brand hover:text-brand">{{ $label }}</a></li>
                    @endforeach
                </ol>
            </details>
            <div class="bg-brand-gradient mt-5 hidden rounded-2xl p-5 text-white lg:block">
                <p class="font-display text-lg font-bold leading-snug">See MetaLink Vision in action</p>
                <p class="mt-2 text-sm opacity-85">AI-powered CRM, marketing automation and business intelligence in one platform.</p>
                <a href="#" class="mt-4 inline-block rounded-full bg-cta px-5 py-2.5 text-sm font-semibold text-white hover:bg-cta-dark">Book a free demo</a>
            </div>
        </aside>

        <article class="article-body min-w-0 max-w-[760px]">
            @include($post['body'] ?? 'blog.content.placeholder', ['post' => $post])

            {{-- End-of-article CTA --}}
            <div class="bg-brand-gradient !mt-12 rounded-[28px] p-8 text-white lg:p-10">
                <p class="font-display text-sm font-medium tracking-wide !text-accent">READY TO TRANSFORM YOUR SALES PROCESS?</p>
                <p class="mt-2 font-display text-[28px] font-bold leading-tight !text-white lg:text-[34px]">Capture. Qualify. Engage. Convert. Grow.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#" class="rounded-full bg-cta px-6 py-3.5 text-[15px] font-semibold text-white hover:bg-cta-dark">Book a free CRM demo</a>
                    <a href="{{ route('register') }}" class="rounded-full border-[1.5px] border-white/70 px-6 py-3.5 text-[15px] font-semibold text-white">Start free trial</a>
                </div>
            </div>

            {{-- Author box --}}
            <div class="!mt-10 flex items-start gap-4 rounded-2xl border border-line bg-white p-6 transition-colors duration-300 hover:border-line-dark">
                <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-mint font-semibold text-brand">{{ \App\Data\Posts::initials($post['author']) }}</span>
                <div>
                    <p class="text-xs font-medium tracking-wide text-muted">WRITTEN BY</p>
                    <p class="font-display text-lg font-bold">{{ $post['author'] }}</p>
                    <p class="!mt-1 text-[15px] text-muted">{{ $post['role'] }} at MetaLink Vision, sharing practical ideas on AI, sales and marketing for growing B2B teams.</p>
                </div>
            </div>

            <div class="!mt-8 flex items-center justify-between border-t border-line pt-6">
                <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-brand">← Back to all articles</a>
                @include('partials.share', ['url' => $url, 'title' => urlencode($post['title'])])
            </div>
        </article>
    </div>

    {{-- Related --}}
    <section class="bg-[#f6faf9]">
        <div class="mx-auto flex max-w-[1512px] flex-col gap-8 px-6 py-16 lg:px-20 lg:py-20">
            <div class="flex items-end justify-between">
                <div class="flex flex-col gap-2">
                    <p class="font-display text-[13px] font-medium tracking-wide text-accent-dark">KEEP READING</p>
                    <h2 class="font-display text-[28px] font-bold lg:text-[40px]">Related articles</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="hidden text-sm font-semibold text-brand sm:block">View all →</a>
            </div>
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                @foreach ($related as $item)
                    @include('partials.card', ['post' => $item])
                @endforeach
            </div>
        </div>
    </section>

    <div class="pt-16 lg:pt-24">
        @include('partials.newsletter')
    </div>
@endsection
