@php($links = ['Home' => '#', 'Services' => '#', 'About' => '#', 'Pricing' => '#', 'Blog' => route('blog.index'), 'Events' => '#', 'Webinars' => '#'])
<header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-[72px] max-w-[1512px] items-center justify-between px-6 lg:h-[84px] lg:px-20">
        <a href="{{ route('blog.index') }}" class="font-display text-lg font-bold tracking-[0.1em] text-brand lg:text-[22px]">METALINK VISION</a>

        <nav class="hidden items-center gap-9 text-[15px] font-medium lg:flex">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="{{ $label === 'Blog' ? 'font-semibold text-brand' : 'text-muted hover:text-ink' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-5 lg:flex">
            <a href="#" class="text-[15px] font-semibold text-ink">Log in</a>
            <a href="#" class="bg-brand-gradient rounded-full px-6 py-3.5 text-[15px] font-semibold text-white shadow-[0_6px_8px_rgba(15,107,102,0.25)]">Start free trial</a>
        </div>

        <details class="group lg:hidden">
            <summary class="flex size-10 cursor-pointer list-none items-center justify-center rounded-full border border-line [&::-webkit-details-marker]:hidden" aria-label="Menu">
                <svg class="size-5 text-ink" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </summary>
            <div class="absolute inset-x-0 top-[72px] border-b border-line bg-white px-6 pb-6 pt-2 shadow-lg">
                @foreach ($links as $label => $href)
                    <a href="{{ $href }}" class="block border-b border-line py-3 text-base {{ $label === 'Blog' ? 'font-semibold text-brand' : 'font-medium text-ink' }}">{{ $label }}</a>
                @endforeach
                <div class="mt-5 flex gap-3">
                    <a href="#" class="flex-1 rounded-full border-[1.5px] border-brand py-3 text-center font-semibold text-brand">Log in</a>
                    <a href="#" class="bg-brand-gradient flex-1 rounded-full py-3 text-center font-semibold text-white">Start free trial</a>
                </div>
            </div>
        </details>
    </div>
</header>
