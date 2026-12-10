<a href="{{ route('blog.show', $post['slug']) }}" class="group flex flex-col overflow-hidden rounded-[20px] border border-line bg-white shadow-[0_8px_24px_rgba(11,43,43,0.06)] transition hover:-translate-y-1 hover:border-line-dark hover:shadow-[0_16px_40px_rgba(11,43,43,0.10)]">
    @include('partials.cover', ['post' => $post, 'size' => 'card', 'class' => 'h-[200px] lg:h-[220px]'])
    <div class="flex flex-1 flex-col items-start gap-3 p-6">
        @include('partials.tag', ['label' => $categories[$post['category']]])
        <h3 class="font-display text-xl font-bold leading-tight group-hover:text-brand lg:text-[22px]">{{ $post['title'] }}</h3>
        <p class="text-[15px] leading-[1.55] text-muted">{{ $post['excerpt'] }}</p>
        <div class="mt-auto flex items-center gap-2.5 pt-2">
            <span class="flex size-8 items-center justify-center rounded-full bg-mint text-xs font-semibold text-brand">{{ \App\Data\Posts::initials($post['author']) }}</span>
            <span class="text-[13px] text-muted">{{ $post['author'] }} &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($post['date'])->format('j M Y') }} &nbsp;·&nbsp; {{ $post['read_time'] }} min read</span>
        </div>
    </div>
</a>
