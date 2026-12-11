{{-- Teal gradient placeholder cover. Vars: $post, $size ('card'|'featured'|'hero') --}}
@php($size = $size ?? 'card')
<div class="relative overflow-hidden bg-gradient-to-br {{ $post['gradient'] }} {{ $class ?? '' }}">
    @if (! empty($post['image']))
        @if ($size === 'card')
            <img src="{{ asset($post['image']) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover transition duration-500 group-hover:scale-105">
        @else
            {{-- Scale the illustration so its artwork (the middle ~70% of the 16:9 image) fills the box at any size; only empty background is trimmed, and the image edges fade into the card gradient --}}
            <div class="absolute inset-0 flex items-center justify-center [container-type:size]">
                <img src="{{ asset($post['image']) }}" alt="" loading="eager" class="aspect-video w-[min(142.86cqw,242.4cqh)] max-w-none shrink-0 translate-x-[3.75%] [mask-composite:intersect] [mask-image:linear-gradient(to_bottom,transparent_0,#000_12%,#000_88%,transparent_100%),linear-gradient(to_right,transparent_0,#000_6%,#000_94%,transparent_100%)] [-webkit-mask-composite:source-in]">
            </div>
        @endif
    @else
    <div class="absolute -right-20 -top-20 size-60 rounded-full bg-white/10 {{ $size !== 'card' ? 'lg:size-[420px] lg:-top-28' : '' }}"></div>
    <div class="absolute -bottom-20 -left-11 size-40 rounded-full bg-white/[0.08] {{ $size !== 'card' ? 'lg:size-[300px]' : '' }}"></div>
    @if ($size !== 'card')
        <div class="absolute left-[58%] top-[58%] size-28 rounded-full bg-white/[0.06] lg:size-40"></div>
    @endif
    <div class="absolute left-1/2 top-1/2 flex -translate-x-1/2 -translate-y-1/2 items-center justify-center bg-white/[0.18] text-white {{ $size === 'card' ? 'size-14 rounded-2xl' : 'size-20 rounded-3xl lg:size-24 lg:rounded-[28px]' }}">
        @include('partials.icon', ['name' => $post['icon'], 'class' => $size === 'card' ? 'size-7' : 'size-10 lg:size-12'])
    </div>
    @endif
    {{ $slot ?? '' }}
</div>
