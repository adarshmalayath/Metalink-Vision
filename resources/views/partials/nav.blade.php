@php
    $links = ['Home' => '#', 'Services' => '#', 'About' => '#'];
    $after = ['Pricing' => '#'];
    // Resources mega-menu. Events and Webinars pages don't exist yet, so they point at '#'.
    $resources = [
        'Insights' => [
            ['label' => 'Blog', 'desc' => 'The latest sales trends', 'href' => route('blog.index'), 'icon' => 'newspaper', 'active' => request()->routeIs('blog.*')],
        ],
        'Events and community' => [
            ['label' => 'Events', 'desc' => 'Connect with us', 'href' => '#', 'icon' => 'calendar', 'active' => false],
            ['label' => 'Webinars', 'desc' => 'Learn from experts', 'href' => '#', 'icon' => 'monitor', 'active' => false],
        ],
    ];
    $resourcesActive = collect($resources)->flatten(1)->contains('active', true);
@endphp
<header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur">
    <div class="relative mx-auto flex h-[72px] max-w-[1512px] items-center justify-between px-6 lg:h-[84px] lg:px-20">
        <a href="{{ route('blog.index') }}" class="shrink-0"><img src="{{ asset('images/metalink-vision-logo.webp') }}" alt="MetaLink Vision — Smarter CRM. Clearer Vision." width="492" height="80" class="h-7 w-auto lg:h-8"></a>

        <nav class="hidden h-full items-center gap-9 text-[15px] font-medium lg:flex" aria-label="Main">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="text-muted hover:text-ink">{{ $label }}</a>
            @endforeach

            <div class="group flex h-full items-center" data-dropdown>
                <button type="button" class="flex h-full cursor-pointer items-center border-b-2 border-transparent pt-0.5 group-data-open:border-accent {{ $resourcesActive ? 'font-semibold text-brand' : 'text-muted hover:text-ink group-data-open:text-ink' }}" aria-expanded="false" aria-controls="resources-menu" data-dropdown-trigger>Resources</button>

                <div id="resources-menu" class="invisible absolute left-1/2 top-full w-[min(860px,calc(100vw-48px))] -translate-x-1/2 translate-y-2 opacity-0 transition duration-150 group-data-open:visible group-data-open:translate-y-0 group-data-open:opacity-100" data-dropdown-panel>
                    <div class="grid grid-cols-[1fr_1fr_260px] divide-x divide-line overflow-hidden rounded-b-2xl border border-t-0 border-line bg-mint shadow-[0_24px_48px_rgba(0,56,63,0.18)]">
                        @foreach ($resources as $group => $items)
                            <div class="px-9 py-9">
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent-dark">{{ $group }}</p>
                                <ul class="mt-6 space-y-2">
                                    @foreach ($items as $item)
                                        <li>
                                            <a href="{{ $item['href'] }}" class="-mx-3 flex gap-4 rounded-xl px-3 py-3 text-ink transition-colors hover:bg-white hover:text-brand focus-visible:bg-white focus-visible:text-brand focus-visible:outline-none" @if ($item['active']) aria-current="page" @endif>
                                                @include('partials.icon', ['name' => $item['icon'], 'class' => 'mt-0.5 size-6 shrink-0 text-brand-light'])
                                                <span>
                                                    <span class="block font-display text-base font-medium">{{ $item['label'] }}</span>
                                                    <span class="mt-0.5 block text-sm font-normal text-muted">{{ $item['desc'] }}</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                        <div class="px-8 py-9">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent-dark">Featured read</p>
                            <a href="{{ route('blog.show', 'ai-sales-crm') }}" class="group/feat mt-6 block">
                                <span class="block font-display text-base font-semibold leading-snug text-ink group-hover/feat:text-brand">AI Sales CRM: how AI is transforming B2B sales</span>
                                <span class="mt-3 inline-block text-sm font-semibold text-cta group-hover/feat:underline">Read the article</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @foreach ($after as $label => $href)
                <a href="{{ $href }}" class="text-muted hover:text-ink">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="#" class="rounded-full border-[1.5px] border-transparent px-6 py-3 text-[15px] font-semibold text-ink transition-colors duration-150 hover:border-brand hover:bg-mint hover:text-brand focus-visible:border-brand focus-visible:bg-mint focus-visible:text-brand focus-visible:outline-none">Log in</a>
            <a href="#" class="rounded-full px-6 py-3.5 text-[15px] font-semibold text-white bg-cta hover:bg-cta-dark shadow-[0_6px_8px_rgba(194,65,44,0.25)]">Start free trial</a>
        </div>

        <details class="group lg:hidden">
            <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded-full border border-line [&::-webkit-details-marker]:hidden" aria-label="Menu">
                <svg class="size-5 text-ink" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </summary>
            <div class="absolute inset-x-0 top-[72px] max-h-[calc(100dvh-72px)] overflow-y-auto border-b border-line bg-white px-6 pb-6 pt-2 shadow-lg">
                @foreach ($links as $label => $href)
                    <a href="{{ $href }}" class="block border-b border-line py-3 text-base font-medium text-ink">{{ $label }}</a>
                @endforeach
                <details class="group/res border-b border-line" @if ($resourcesActive) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between py-3 text-base [&::-webkit-details-marker]:hidden {{ $resourcesActive ? 'font-semibold text-brand' : 'font-medium text-ink' }}">
                        Resources
                        <span class="text-xl leading-none text-muted group-open/res:hidden" aria-hidden="true">+</span>
                        <span class="hidden text-xl leading-none text-muted group-open/res:inline" aria-hidden="true">&minus;</span>
                    </summary>
                    <div class="space-y-4 pb-4">
                        @foreach ($resources as $group => $items)
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-accent-dark">{{ $group }}</p>
                                <ul class="mt-1">
                                    @foreach ($items as $item)
                                        <li>
                                            <a href="{{ $item['href'] }}" class="flex gap-3 rounded-xl py-2.5" @if ($item['active']) aria-current="page" @endif>
                                                @include('partials.icon', ['name' => $item['icon'], 'class' => 'mt-0.5 size-5 shrink-0 text-brand-light'])
                                                <span>
                                                    <span class="block text-[15px] {{ $item['active'] ? 'font-semibold text-brand' : 'font-medium text-ink' }}">{{ $item['label'] }}</span>
                                                    <span class="block text-sm text-muted">{{ $item['desc'] }}</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </details>
                @foreach ($after as $label => $href)
                    <a href="{{ $href }}" class="block border-b border-line py-3 text-base font-medium text-ink">{{ $label }}</a>
                @endforeach
                <div class="mt-5 flex gap-3">
                    <a href="#" class="flex-1 rounded-full border-[1.5px] border-brand py-3 text-center font-semibold text-brand transition-colors hover:bg-mint active:bg-mint">Log in</a>
                    <a href="#" class="flex-1 rounded-full bg-cta py-3 text-center font-semibold text-white">Start free trial</a>
                </div>
            </div>
        </details>
    </div>
</header>
