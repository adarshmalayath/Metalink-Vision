<section class="mx-auto max-w-[1512px] px-6 pb-12 lg:px-20 lg:pb-16">
    <div class="bg-brand-gradient flex flex-col gap-6 rounded-[28px] px-6 py-10 text-white lg:flex-row lg:items-center lg:gap-12 lg:px-16 lg:py-14">
        <div class="flex flex-1 flex-col gap-3">
            <h2 class="font-display text-[28px] font-bold lg:text-[40px]">Get the Growth Brief</h2>
            <p class="max-w-[560px] text-base leading-relaxed opacity-85 lg:text-[17px]">One short email every Thursday with the best ideas on AI, sales and marketing for SMEs. No spam, unsubscribe any time.</p>
        </div>
        <form onsubmit="event.preventDefault(); this.querySelector('button').textContent = 'Subscribed ✓';" class="flex h-14 w-full items-center gap-2 rounded-full focus-within:ring-2 focus-within:ring-white/70 bg-white py-2 pl-5 pr-2 lg:h-16 lg:w-[500px] lg:pl-[22px]">
            <input type="email" required aria-label="Your work email" placeholder="Your work email" class="min-w-0 flex-1 bg-transparent text-[15px] text-ink placeholder:text-muted focus:outline-none">
            <button class="h-full rounded-full bg-cta hover:bg-cta-dark px-5 text-[15px] font-semibold text-white lg:px-6">Subscribe</button>
        </form>
    </div>
</section>
