@extends('layouts.master')
@section('title', 'Heritage Leather | Product')
@section("content")
@if(session('success'))
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-8">
    <div class="rounded-2xl border border-secondary/20 bg-secondary/10 p-4 text-secondary font-body-md">
        {{ session('success') }}
    </div>
</div>
@endif
<!-- Product Section -->
<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter lg:gap-16">
        <!-- Image Gallery -->
        <div class="lg:col-span-7 flex flex-col gap-6">
                <div class="aspect-[4/5] bg-surface-container overflow-hidden">
                        <img class="w-full h-full object-cover" data-alt="{{ $product->name }}" src="{{ $product->img }}" />
                </div>
                <div class="grid grid-cols-2 gap-6">
                        <div class="aspect-square bg-surface-container overflow-hidden">
                                <img class="w-full h-full object-cover" data-alt="{{ $product->name }}" src="{{ $product->img }}" />
                        </div>
                        <div class="aspect-square bg-surface-container overflow-hidden">
                                <img class="w-full h-full object-cover" data-alt="{{ $product->name }}" src="{{ $product->img }}" />
                        </div>
                </div>
        </div>
        <!-- Product Info -->
        <div class="lg:col-span-5 flex flex-col">
                <div class="sticky top-40">
                        <nav class="flex gap-2 mb-8 items-center text-on-surface-variant">
                                <span class="font-label-caps text-label-caps uppercase">Leather Goods</span>
                                <span class="material-symbols-outlined text-[14px]" data-icon="chevron_right">chevron_right</span>
                                <span class="font-label-caps text-label-caps uppercase">Wallets</span>
                        </nav>
                        <h1 class="font-display-lg text-display-lg mb-4">{{ $product->name }}</h1>
                        <div class="flex items-center gap-4 mb-8">
                                <p class="font-price-display text-price-display text-primary">{{ number_format($product->price) }}VND</p>
                                <span class="h-4 w-[0.5px] bg-outline-variant"></span>
                                <div class="flex gap-1">
                                        <span class="bg-secondary/10 text-secondary px-3 py-1 font-label-caps text-label-caps rounded-[2px] uppercase">Full Grain</span>
                                        <span class="bg-secondary/10 text-secondary px-3 py-1 font-label-caps text-label-caps rounded-[2px] uppercase">Vegetable Tanned</span>
                                </div>
                        </div>
                        <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 leading-relaxed">
                                {{ $product->description }}
                        </p>
                        <!-- Add to Bag -->
                        <div class="flex flex-col gap-4 mb-12">
                                <form method="POST" action="{{ route('cart.add') }}" class="grid gap-4">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product?->id ?? 0 }}" />
                                        <input type="hidden" name="quantity" value="1" />
                                        <button type="submit" class="w-full bg-primary text-on-primary py-5 font-body-md text-body-md uppercase tracking-[0.2em] hover:opacity-90 transition-opacity duration-300">
                                                Add to Bag
                                        </button>
                                </form>
                                <button class="w-full border border-primary text-primary py-5 font-body-md text-body-md uppercase tracking-[0.2em] hover:bg-surface-container transition-colors duration-300">
                                        Personalize with Initials
                                </button>
                        </div>
                        <!-- Specifications Accordion-style -->
                        <div class="border-t border-outline-variant py-6 flex flex-col gap-6">
                                <div class="flex flex-col gap-2">
                                        <h3 class="font-label-caps text-label-caps uppercase text-primary">Dimensions</h3>
                                        <p class="font-body-md text-body-md text-on-surface-variant">H: 3.5" x W: 4.25" x D: 0.4" (closed)</p>
                                </div>
                                <div class="flex flex-col gap-2">
                                        <h3 class="font-label-caps text-label-caps uppercase text-primary">Capacity</h3>
                                        <p class="font-body-md text-body-md text-on-surface-variant">8 Card Slots, 2 Slip Pockets, 1 Main Billfold Compartment</p>
                                </div>
                                <div class="flex flex-col gap-2">
                                        <h3 class="font-label-caps text-label-caps uppercase text-primary">Materials</h3>
                                        <p class="font-body-md text-body-md text-on-surface-variant">Full-grain vegetable tanned Vachetta leather from Tuscany. Linthread waxed linen thread.</p>
                                </div>
                        </div>
                        <!-- Craftsman Note -->
                        <div class="mt-10 border-l-4 border-secondary/40 pl-6 py-2 bg-surface-container-low">
                                <span class="material-symbols-outlined text-secondary mb-2" data-icon="verified">verified</span>
                                <p class="font-headline-sm text-headline-sm italic text-on-surface">"The beauty of this leather lies in its honesty. It hides nothing and remembers everything."</p>
                                <p class="font-label-caps text-label-caps uppercase mt-2 text-on-surface-variant">— Marco, Head Craftsman</p>
                        </div>
                </div>
        </div>
</section>
<!-- Craftsmanship Detail Section -->
<section class="mt-section-gap bg-surface-container py-section-gap overflow-hidden">
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-2 items-center gap-16">
                <div>
                        <h2 class="font-display-lg text-display-lg mb-8">Built for a Lifetime</h2>
                        <p class="font-body-lg text-body-lg text-on-surface-variant mb-6">Our leather is sourced exclusively from tanneries certified by the Leather Working Group. We use the traditional saddle-stitch method—a technique that cannot be replicated by machines—ensuring that even if a thread breaks, the rest of the seam remains intact.</p>
                        <div class="flex gap-8 mt-12">
                                <div class="flex flex-col gap-1">
                                        <span class="font-headline-md text-headline-md text-primary">100%</span>
                                        <span class="font-label-caps text-label-caps uppercase text-on-surface-variant">Hand-Stitched</span>
                                </div>
                                <div class="flex flex-col gap-1">
                                        <span class="font-headline-md text-headline-md text-primary">Lifetime</span>
                                        <span class="font-label-caps text-label-caps uppercase text-on-surface-variant">Repair Guarantee</span>
                                </div>
                        </div>
                </div>
                <div class="relative">
                        <img class="whisper-shadow relative z-10" data-alt="A cinematic, detailed view of thick, hand-waxed linen thread being pulled through pre-punched holes in a dark leather component. The background is a blurred artisan workshop with natural sunlight streaming through a window. The focus is sharp on the tension of the thread and the clean, rhythmic pattern of the saddle stitch. The aesthetic is grounded, high-end, and celebrates the raw materials." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCH-xoO7D-fkdRE5dMvaEZy1ZVI_A3bKWQGjd5q2uRm8K8jmXteezV_ZYe4PbkSVyAmMoH0CUKZgKG-1R13bapemuq3KEFY-svbNl7asaF58mFlUQGLcXSkxc9TFMHg3TPGYYOnZEy631j5sywUTUA_puxBs5aPhKnKZO1o_LzPT8Us3zukG0ot7g85trajmx-S_feHEV9jjtkhjfMqvlRYEBoOvNBXJyryxDMRdqHzDmTZFYV_KlOGrqa0Es6epe_fv8UQ7avfMD4" />
                        <div class="absolute -top-10 -right-10 w-64 h-64 border border-outline-variant hidden lg:block"></div>
                </div>
        </div>
</section>
<!-- Related Products -->
<section class="mt-section-gap max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="flex justify-between items-end mb-12">
                <h2 class="font-display-lg text-display-lg">Complete the Set</h2>
                <a class="font-label-caps text-label-caps uppercase border-b border-primary pb-1" href="#">View Collection</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <!-- Card 1 -->
                <div class="flex flex-col group cursor-pointer">
                        <div class="aspect-[3/4] bg-surface-container mb-6 overflow-hidden">
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" data-alt="A minimalist presentation of a matching leather cardholder in dark espresso brown leather, positioned vertically against a soft cream background. The lighting is even and soft, showcasing the slim profile and the impeccable edge finishing. The design is modern and high-end, fitting a luxury editorial look." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBE78L-3Yuunu0MAYZhz3bCgAnxuCMvrCe_LWElVh81YadJm7SAulDCJGUD3QaUtitCBb-XweW1JztUU5kJTD_0YE-gLwtx6sYD9glvIthby3_KVcN2sWUgLmbOumW18nwmjHJntxgfjxz7xpCYPSUc5nftKJWPvOM80XOhcqAp9lCqomxhL004yxV4k-weXhTCw-c_aQiVkX8dp_0-hvdMmUuffxMBznXeflzQ6qgk3JOOtxJ2kcYFIlTEMlq4EX8u8QSx4nTG0o0" />
                        </div>
                        <div class="text-center">
                                <h3 class="font-headline-sm text-headline-sm mb-1">Slim Card Case</h3>
                                <p class="font-price-display text-price-display text-on-surface-variant">$115.00</p>
                        </div>
                </div>
                <!-- Card 2 -->
                <div class="flex flex-col group cursor-pointer">
                        <div class="aspect-[3/4] bg-surface-container mb-6 overflow-hidden">
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" data-alt="A high-end designer leather tote bag in a deep chocolate brown hue, draped over a minimalist concrete plinth. The lighting is dramatic yet soft, creating elegant highlights on the polished leather surface. The environment is spacious and clean, emphasizing the luxury and sculptural form of the bag. The colors are muted and warm neutrals." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4gv309hAUtYpSQcpZOB1WJRgprBVfsP46UNQKEuKWgt0_eLK8PqH3yj9Bfg_x0hJAIpuaOv-p0dmdQIABzUU6kEspAqgl_YxFgsj0DGxWj_JCzP4E83LfUGBP4eFDLd-isYXtBTAOLXIQArzWaUQnjlsHJTOtckuFNjwBrCDRV4X7tjtPStXp81IiSRrX7b-_j6BvT7fIwAWDOUx8mVU55-FjOdWPWccH3EKfac8bJ0rPWf3-VqC8ea2ocKIwbrJQBtR8zqgAHKE" />
                        </div>
                        <div class="text-center">
                                <h3 class="font-headline-sm text-headline-sm mb-1">Weekender Tote</h3>
                                <p class="font-price-display text-price-display text-on-surface-variant">$850.00</p>
                        </div>
                </div>
                <!-- Card 3 -->
                <div class="flex flex-col group cursor-pointer">
                        <div class="aspect-[3/4] bg-surface-container mb-6 overflow-hidden">
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" data-alt="A premium leather belt in rich dark brown, coiled elegantly on a textured linen fabric. The solid brass buckle is polished and reflects the soft studio lighting. The overall composition is tight and focused on the tactile quality of the heavy leather and the golden metallic accent. The mood is classic, heritage-focused, and premium." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBC0TgUgSyk6d-NMhQGM80ZNQHQxTVXzbybomg5ksXS0x24SCgcNQXURqh5h-Nu8Ni-4jGY4nb9MQRksscQnLGJ5JiLpCaxZrVDJt7BmIV1mDoPTWWLK1cp1DP8VUNgvd1iPgfs3HU_OCl0DzVy88QIRKNo5wxooKTiP5dh_Ss8vaJMjRUoVyXYfeYVbsuXQ1kA6vtFXkdM-za2pPS_3jQS7v8J4KyyCYFjZluisP0JRoqdlWuliwNWbMcDlcz7F0nmBEe4r8To-O4" />
                        </div>
                        <div class="text-center">
                                <h3 class="font-headline-sm text-headline-sm mb-1">Classic Stitch Belt</h3>
                                <p class="font-price-display text-price-display text-on-surface-variant">$145.00</p>
                        </div>
                </div>
        </div>
</section>
@endsection