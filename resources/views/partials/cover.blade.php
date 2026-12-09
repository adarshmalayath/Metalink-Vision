{{-- Teal gradient placeholder cover. Vars: $post, $size ('card'|'featured'|'hero') --}}
@php($size = $size ?? 'card')
<div class="relative overflow-hidden bg-gradient-to-br {{ $post['gradient'] }} {{ $class ?? '' }}">
    @if (! empty($post['image']))
        <img src="{{ asset($post['image']) }}" alt="" loading="{{ $size === 'card' ? 'lazy' : 'eager' }}" class="absolute inset-0 size-full object-cover {{ $size === 'card' ? 'transition duration-500 group-hover:scale-105' : '' }}">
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
