@php($cols = [
    'PRODUCT' => ['AI Sales CRM', 'Sales intelligence', 'Marketing AI', 'Omnichannel'],
    'COMPANY' => ['About', 'Careers', 'Blog', 'Events'],
    'SUPPORT' => ['Help centre', 'API docs', 'Status', 'Security'],
])
<footer class="bg-footer-gradient text-white">
    <div class="mx-auto flex max-w-[1512px] flex-col gap-12 px-6 pb-10 pt-14 lg:px-20 lg:pt-[72px]">
        <div class="flex flex-col gap-10 lg:flex-row lg:justify-between">
            <div class="flex flex-col gap-3.5">
                <a href="{{ route('blog.index') }}" class="inline-flex w-fit rounded-xl bg-white px-4 py-3"><img src="{{ asset('images/metalink-vision-logo.webp') }}" alt="MetaLink Vision" width="492" height="80" class="h-10 w-auto"></a>
                <p class="max-w-[320px] text-sm leading-relaxed opacity-80">The AI-powered CRM for lead capture, engagement, sales and revenue growth.</p>
            </div>
            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:flex lg:gap-[72px]">
                @foreach ($cols as $heading => $items)
                    <div class="flex flex-col gap-2.5">
                        <p class="font-display text-xs font-medium tracking-[0.08em] opacity-70">{{ $heading }}</p>
                        @foreach ($items as $item)
                            <a href="{{ $item === 'Blog' ? route('blog.index') : '#' }}" class="text-sm opacity-90 hover:text-accent hover:opacity-100">{{ $item }}</a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
        <div class="h-px w-full bg-white/20"></div>
        <p class="text-[13px] opacity-70">© {{ date('Y') }} MetaLink Vision. All rights reserved.</p>
    </div>
</footer>
