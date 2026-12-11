@php
    $blogActive = request()->routeIs('blog.*');

    // Dropdown menus. Features copy mirrors metalink.vision but stays on this site: its pages don't exist here yet ('#').
    $menus = [
        'features' => [
            'label' => 'Features',
            'groups' => [
                'Products' => [
                    ['label' => 'AI Sales CRM', 'desc' => 'Capture, qualify, and convert leads in one CRM', 'href' => '#', 'icon' => 'inbox'],
                    ['label' => 'AI Sales Intelligence', 'desc' => 'Predictive scoring, forecasting, and analytics', 'href' => '#', 'icon' => 'chart'],
                    ['label' => 'Marketing AI', 'desc' => 'Automation, SEO, content, and LinkedIn outreach', 'href' => '#', 'icon' => 'megaphone'],
                ],
                'Explore' => [
                    ['label' => 'Solutions', 'desc' => 'Marketing problems we solve for growth teams', 'href' => '#', 'icon' => 'lightbulb'],
                    ['label' => 'Platform Overview', 'desc' => 'CRM, marketing, and sales intelligence together', 'href' => '#', 'icon' => 'grid'],
                    ['label' => 'About MetaLink Vision', 'desc' => 'Mission, story, and why teams choose us', 'href' => route('about'), 'icon' => 'info'],
                ],
            ],
            'aside' => [
                'eyebrow' => 'The MetaLink Vision Platform',
                'text' => 'AI-powered CRM, sales intelligence, and marketing automation in one connected system.',
                'links' => [
                    ['label' => 'Overview of all features', 'href' => '#'],
                    ['label' => 'Book a free demo', 'href' => '#'],
                ],
            ],
        ],
        'resources' => [
            'label' => 'Resources',
            'groups' => [
                'Insights' => [
                    ['label' => 'Blog', 'desc' => 'The latest sales trends', 'href' => route('blog.index'), 'icon' => 'newspaper', 'active' => $blogActive],
                ],
                'Events and community' => [
                    ['label' => 'Events', 'desc' => 'Connect with us', 'href' => route('events'), 'icon' => 'calendar', 'active' => request()->routeIs('events')],
                    ['label' => 'Webinars', 'desc' => 'Learn from experts', 'href' => route('webinars'), 'icon' => 'monitor', 'active' => request()->routeIs('webinars')],
                ],
            ],
            'aside' => [
                'eyebrow' => 'Featured read',
                'title' => 'AI Sales CRM: how AI is transforming B2B sales',
                'links' => [
                    ['label' => 'Read the article', 'href' => route('blog.show', 'ai-sales-crm')],
                ],
            ],
        ],
    ];
    foreach ($menus as &$menu) {
        $menu['active'] = collect($menu['groups'])->flatten(1)->contains('active', true);
    }
    unset($menu);

    // Top-level order: a string is a plain link, an array key refers to a dropdown above.
    $nav = [['Home', route('home'), request()->routeIs('home')], 'features', 'resources', ['Pricing', route('pricing'), request()->routeIs('pricing')], ['About', route('about'), request()->routeIs('about')]];
@endphp
<header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur">
    <div class="relative mx-auto flex h-[72px] max-w-[1512px] items-center justify-between px-6 lg:h-[84px] lg:px-20">
        <a href="{{ route('home') }}" class="shrink-0"><img src="{{ asset('images/metalink-vision-logo.webp') }}" alt="MetaLink Vision — Smarter CRM. Clearer Vision." width="492" height="80" class="h-7 w-auto lg:h-8"></a>

        <nav class="hidden h-full items-center gap-9 text-[15px] font-medium lg:flex" aria-label="Main">
            @foreach ($nav as $entry)
                @if (is_array($entry))
                    <a href="{{ $entry[1] }}" class="{{ ($entry[2] ?? false) ? 'font-semibold text-brand' : 'text-muted hover:text-ink' }}" @if ($entry[2] ?? false) aria-current="page" @endif>{{ $entry[0] }}</a>
                @else
                    @php($menu = $menus[$entry])
                    <div class="group flex h-full items-center" data-dropdown>
                        <button type="button" class="flex h-full cursor-pointer items-center border-b-2 border-transparent pt-0.5 group-data-open:border-accent {{ $menu['active'] ? 'font-semibold text-brand' : 'text-muted hover:text-ink group-data-open:text-ink' }}" aria-expanded="false" aria-controls="{{ $entry }}-menu" data-dropdown-trigger>{{ $menu['label'] }}</button>

                        <div id="{{ $entry }}-menu" class="invisible absolute left-1/2 top-full w-[min(920px,calc(100vw-48px))] -translate-x-1/2 translate-y-2 opacity-0 transition duration-150 group-data-open:visible group-data-open:translate-y-0 group-data-open:opacity-100" data-dropdown-panel>
                            <div class="grid grid-cols-[1fr_1fr_260px] divide-x divide-line overflow-hidden rounded-b-2xl border border-t-0 border-line bg-mint shadow-[0_24px_48px_rgba(0,56,63,0.18)]">
                                @foreach ($menu['groups'] as $group => $items)
                                    <div class="px-8 py-9">
                                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent-dark">{{ $group }}</p>
                                        <ul class="mt-6 space-y-2">
                                            @foreach ($items as $item)
                                                <li>
                                                    <a href="{{ $item['href'] }}" class="-mx-3 flex gap-4 rounded-xl px-3 py-3 text-ink transition-colors hover:bg-white hover:text-brand focus-visible:bg-white focus-visible:text-brand focus-visible:outline-none" @if ($item['active'] ?? false) aria-current="page" @endif>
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
                                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent-dark">{{ $menu['aside']['eyebrow'] }}</p>
                                    @isset($menu['aside']['title'])
                                        <p class="mt-6 font-display text-base font-semibold leading-snug text-ink">{{ $menu['aside']['title'] }}</p>
                                    @endisset
                                    @isset($menu['aside']['text'])
                                        <p class="mt-6 text-sm leading-relaxed text-muted">{{ $menu['aside']['text'] }}</p>
                                    @endisset
                                    <ul class="mt-3 space-y-2">
                                        @foreach ($menu['aside']['links'] as $link)
                                            <li><a href="{{ $link['href'] }}" class="text-sm font-semibold text-cta hover:underline focus-visible:underline focus-visible:outline-none">{{ $link['label'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ route('login') }}" class="rounded-full border-[1.5px] border-transparent px-6 py-3 text-[15px] font-semibold text-ink transition-colors duration-150 hover:border-brand hover:bg-mint hover:text-brand focus-visible:border-brand focus-visible:bg-mint focus-visible:text-brand focus-visible:outline-none">Log in</a>
            <a href="{{ route('register') }}" class="rounded-full px-6 py-3.5 text-[15px] font-semibold text-white bg-cta hover:bg-cta-dark shadow-[0_6px_8px_rgba(194,65,44,0.25)]">Start free trial</a>
        </div>

        <details class="group lg:hidden">
            <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded-full border border-line [&::-webkit-details-marker]:hidden" aria-label="Menu">
                <svg class="size-5 text-ink" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </summary>
            <div class="absolute inset-x-0 top-[72px] max-h-[calc(100dvh-72px)] overflow-y-auto border-b border-line bg-white px-6 pb-6 pt-2 shadow-lg">
                @foreach ($nav as $entry)
                    @if (is_array($entry))
                        <a href="{{ $entry[1] }}" class="block border-b border-line py-3 text-base {{ ($entry[2] ?? false) ? 'font-semibold text-brand' : 'font-medium text-ink' }}" @if ($entry[2] ?? false) aria-current="page" @endif>{{ $entry[0] }}</a>
                    @else
                        @php($menu = $menus[$entry])
                        <details class="group/acc border-b border-line" @if ($menu['active']) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between py-3 text-base [&::-webkit-details-marker]:hidden {{ $menu['active'] ? 'font-semibold text-brand' : 'font-medium text-ink' }}">
                                {{ $menu['label'] }}
                                <span class="text-xl leading-none text-muted group-open/acc:hidden" aria-hidden="true">+</span>
                                <span class="hidden text-xl leading-none text-muted group-open/acc:inline" aria-hidden="true">&minus;</span>
                            </summary>
                            <div class="space-y-4 pb-4">
                                @foreach ($menu['groups'] as $group => $items)
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-accent-dark">{{ $group }}</p>
                                        <ul class="mt-1">
                                            @foreach ($items as $item)
                                                <li>
                                                    <a href="{{ $item['href'] }}" class="flex gap-3 rounded-xl py-2.5" @if ($item['active'] ?? false) aria-current="page" @endif>
                                                        @include('partials.icon', ['name' => $item['icon'], 'class' => 'mt-0.5 size-5 shrink-0 text-brand-light'])
                                                        <span>
                                                            <span class="block text-[15px] {{ ($item['active'] ?? false) ? 'font-semibold text-brand' : 'font-medium text-ink' }}">{{ $item['label'] }}</span>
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
                    @endif
                @endforeach
                <div class="mt-5 flex gap-3">
                    <a href="{{ route('login') }}" class="flex-1 rounded-full border-[1.5px] border-brand py-3 text-center font-semibold text-brand transition-colors hover:bg-mint active:bg-mint">Log in</a>
                    <a href="{{ route('register') }}" class="flex-1 rounded-full bg-cta py-3 text-center font-semibold text-white">Start free trial</a>
                </div>
            </div>
        </details>
    </div>
</header>
