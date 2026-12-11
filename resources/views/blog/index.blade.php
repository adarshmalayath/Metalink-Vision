@extends('layouts.app', ['title' => 'Blog | MetaLink Vision'])

@section('content')
    {{-- Header --}}
    <section class="bg-hero-glow">
        <div class="mx-auto flex max-w-[1512px] flex-col items-center gap-12 px-6 pb-7 pt-12 text-center lg:gap-16 lg:px-20 lg:pb-8 lg:pt-16">
            <div class="flex flex-col items-center gap-4">
                <p class="font-display text-[13px] font-medium tracking-wide text-accent-dark">METALINK VISION BLOG</p>
                <h1 class="font-display text-[40px] font-bold leading-[1.05] lg:text-[68px]">Ideas for growing B2B teams</h1>
                <p class="max-w-[640px] text-base leading-relaxed text-muted lg:text-lg">Practical playbooks on AI, sales and marketing for UK SMEs. Fresh every week from the MetaLink Vision team.</p>
            </div>

            <div class="flex w-full flex-col items-center gap-8">
                <form action="{{ route('blog.index') }}" method="get" class="flex h-14 w-full max-w-[560px] items-center gap-3 rounded-full border border-line bg-white focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/30 py-2 pl-5 pr-2 lg:h-[60px]">
                    @if ($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
                    @include('partials.icon', ['name' => 'search', 'class' => 'size-5 shrink-0 text-muted'])
                    <input type="search" name="q" value="{{ $q }}" aria-label="Search articles" placeholder="Search articles, guides and stories" class="min-w-0 flex-1 bg-transparent text-[15px] placeholder:text-muted focus:outline-none">
                    <button class="h-full rounded-full px-5 text-[15px] font-semibold text-white bg-cta hover:bg-cta-dark shadow-[0_6px_8px_rgba(194,65,44,0.25)] lg:px-6">Search</button>
                </form>

                <div class="-mx-6 flex w-[calc(100%+3rem)] gap-2.5 overflow-x-auto px-6 pb-1 lg:mx-0 lg:w-auto lg:flex-wrap lg:justify-center lg:overflow-visible lg:px-0 lg:pb-0">
                    <a href="{{ route('blog.index') }}" class="shrink-0 rounded-full px-[18px] py-2.5 text-sm font-medium {{ ! $activeCategory ? 'bg-brand-gradient text-white' : 'border border-line bg-white text-ink hover:border-brand' }}">All posts</a>
                    @foreach ($categories as $key => $label)
                        <a href="{{ route('blog.index', ['category' => $key]) }}" class="shrink-0 rounded-full px-[18px] py-2.5 text-sm font-medium {{ $activeCategory === $key ? 'bg-brand-gradient text-white' : 'border border-line bg-white text-ink hover:border-brand' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Featured post --}}
    @if (! $activeCategory && $q === '')
        <section class="mx-auto max-w-[1512px] px-6 pb-12 lg:px-20 lg:pb-16">
            <a href="{{ route('blog.show', $featured['slug']) }}" class="group flex flex-col overflow-hidden rounded-[28px] border border-line bg-white transition-colors duration-300 hover:border-line-dark shadow-[0_16px_40px_rgba(11,43,43,0.08)] lg:flex-row">
                @include('partials.cover', ['post' => $featured, 'size' => 'featured', 'class' => 'h-60 shrink-0 lg:h-auto lg:min-h-[500px] lg:w-[52%]'])
                <div class="flex flex-col items-start justify-center gap-4 p-6 lg:gap-[18px] lg:px-14 lg:py-12">
                    <div class="flex items-center gap-2">
                        <span class="bg-brand-gradient rounded-full px-3 py-1.5 text-xs font-semibold tracking-wide text-white">FEATURED</span>
                        @include('partials.tag', ['label' => $categories[$featured['category']]])
                    </div>
                    <h2 class="font-display text-[26px] font-bold leading-[1.15] group-hover:text-brand lg:text-4xl">{{ $featured['title'] }}</h2>
                    <p class="text-[15px] leading-relaxed text-muted lg:text-base">{{ $featured['excerpt'] }}</p>
                    <div class="flex items-center gap-3">
                        <span class="flex size-10 items-center justify-center rounded-full bg-mint text-[13px] font-semibold text-brand">{{ \App\Data\Posts::initials($featured['author']) }}</span>
                        <div>
                            <p class="text-sm font-semibold">{{ $featured['author'] }}, {{ $featured['role'] }}</p>
                            <p class="text-[13px] text-muted">{{ \Carbon\Carbon::parse($featured['date'])->format('j M Y') }} &nbsp;·&nbsp; {{ $featured['read_time'] }} min read</p>
                        </div>
                    </div>
                    <span class="mt-1 rounded-full px-6 py-3.5 text-[15px] font-semibold text-white bg-cta hover:bg-cta-dark shadow-[0_6px_8px_rgba(194,65,44,0.25)]">Read the article</span>
                </div>
            </a>
        </section>
    @endif

    {{-- Latest articles --}}
    <section class="mx-auto flex max-w-[1512px] flex-col gap-8 px-6 pb-12 lg:px-20 lg:pb-16">
        <div class="flex items-end justify-between gap-4">
            <div class="flex flex-col gap-2">
                <p class="font-display text-[13px] font-medium tracking-wide text-accent-dark">{{ $activeCategory ? strtoupper($categories[$activeCategory] ?? 'Articles') : ($q !== '' ? 'SEARCH RESULTS' : 'LATEST ARTICLES') }}</p>
                <h2 class="font-display text-[28px] font-bold lg:text-[40px]">{{ $q !== '' ? 'Results for “'.$q.'”' : 'Fresh from the blog' }}</h2>
            </div>
            <span class="hidden shrink-0 items-center gap-2 rounded-xl border border-line px-4 py-2.5 text-sm sm:flex"><span class="font-medium">Sort: Newest first</span><span class="text-muted">▾</span></span>
        </div>

        @if ($posts->isEmpty())
            <div class="rounded-[20px] border border-dashed border-line p-12 text-center text-muted">
                No articles found. <a href="{{ route('blog.index') }}" class="font-semibold text-brand">See all posts</a>
            </div>
        @else
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                @foreach ($posts as $post)
                    @include('partials.card', ['post' => $post])
                @endforeach
            </div>
            <div class="mt-4 flex justify-center lg:mt-8">
                <button type="button" class="rounded-full border-[1.5px] border-brand bg-white px-6 py-3.5 text-[15px] font-semibold text-brand hover:bg-mint">Load more articles</button>
            </div>
        @endif
    </section>

    @include('partials.newsletter')
@endsection
