<div class="flex items-center gap-2">
    <span class="mr-1 text-[13px] {{ ($dark ?? false) ? 'text-white/70' : 'text-muted' }}">Share</span>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $url }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn" class="flex size-9 items-center justify-center rounded-full border {{ ($dark ?? false) ? 'border-white/25 text-white hover:border-accent hover:text-accent' : 'border-line text-ink hover:border-brand hover:text-brand' }}">
        <svg class="size-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.5h4V21H3V9.5Zm7 0h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.1c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4V9.5Z"/></svg>
    </a>
    <a href="https://x.com/intent/post?url={{ $url }}&text={{ $title }}" target="_blank" rel="noopener" aria-label="Share on X" class="flex size-9 items-center justify-center rounded-full border {{ ($dark ?? false) ? 'border-white/25 text-white hover:border-accent hover:text-accent' : 'border-line text-ink hover:border-brand hover:text-brand' }}">
        <svg class="size-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5Z"/></svg>
    </a>
    <a href="mailto:?subject={{ $title }}&body={{ $url }}" aria-label="Share by email" class="flex size-9 items-center justify-center rounded-full border {{ ($dark ?? false) ? 'border-white/25 text-white hover:border-accent hover:text-accent' : 'border-line text-ink hover:border-brand hover:text-brand' }}">
        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
    </a>
</div>
