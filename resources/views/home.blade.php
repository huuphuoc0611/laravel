@extends('layouts.master')
@section('title', 'Heritage Leather')
@section("content")
<!-- Cinematic Hero Section -->
<section class="relative h-screen flex items-center overflow-hidden">
  <div class="absolute inset-0 z-0">
    <img alt="Heritage Leather Craftsmanship" class="w-full h-full object-cover grayscale-[20%] brightness-[85%]" data-alt="A cinematic, extreme close-up shot of premium full-grain dark leather being meticulously stitched by hand. The lighting is low-key and dramatic, highlighting the rich textures, natural pores, and slight imperfections of the leather material. The environment feels like a high-end artisanal workshop with warm, amber light casting soft shadows. The overall aesthetic is one of quiet luxury, craftsmanship, and timeless quality, following a minimalist and sophisticated visual language." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAeufCxXj6ZvPP-AnOQkYp89cKZHhiOaddB9naglWc--BH7r9JRIKy4Z1ZbJIngBbeOUUeNzeffM54w9pCn7oA5mnf6ZfU3EGDfSGfVVjgp-1qLuxRaonSdP-5rcwXAHSfrRgGTnJkMJotkQKetCYaZtO-itXFcdzH7dWvP1PvzHIg8YFl2JM5Uh8_OnnqbTJvCqs8GgsONYRAab_V-pA6Hws5W5AYZ2JdNo_KQqHqzoikozt0w2OB9gpY_-bwavu4LpOnMb3vP6_4" />
    <div class="absolute inset-0 bg-black/10"></div>
  </div>
  <div class="relative z-10 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full text-white">
    <div class="max-w-2xl">
      <span class="font-label-caps text-label-caps uppercase tracking-[0.3em] mb-6 block">Est. 1924 • Handcrafted in Tuscany</span>
      <h2 class="font-display-lg text-display-lg-mobile md:text-display-lg mb-8">Elegance That Ages With Grace.</h2>
      <div class="flex gap-4">
        <button class="bg-primary text-on-primary px-10 py-4 font-label-caps uppercase tracking-widest hover:opacity-90 transition-all duration-300">Shop Collection</button>
        <button class="border border-white/50 text-white px-10 py-4 font-label-caps uppercase tracking-widest hover:bg-white/10 transition-all duration-300">Our Story</button>
      </div>
    </div>
  </div>
</section>
<!-- Collections: Bento Grid Layout -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
  <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter h-auto md:h-[700px]">
    <div class="md:col-span-8 relative group overflow-hidden bg-surface-container-low">
      <img alt="Classic Bifolds" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A minimalist product shot of a classic leather bifold wallet resting on a clean, warm cream stone surface. The lighting is soft and diffused, coming from a large window, creating subtle 'whisper shadows' that emphasize the wallet's thin profile. The color palette consists of rich tan leathers and muted stone backgrounds, reflecting a high-end luxury boutique feel. The composition is spacious and balanced, emphasizing the artisanal quality and fine stitching." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA-IOHN4bPPcGrhVmaaxlSXQ3cfNCt6TsF1IeyPw3UcW_BEJ1rdZ1IyEzPdZUFH2m0_XRWTCtrSAFTOaEm9CVWmA9lJgRmpqNDO84loMhCFYJHEm6gHOgden9hEZb1PX42m4XwTJlI4vF7RWfzNyg_6ZgLk8s5PSkDn8zA67urUoU6TpRwZrS-Co9QbPKcC7dY1MHnXq9eXmsUYwq_FEgAakOjfG1EYzBsHTlGvjtBy39Co0Ud_d7IgsQU_UCeANKxfM-IRFCRbR-0" />
      <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent flex flex-col justify-end p-12">
        <h3 class="font-headline-md text-white mb-2">Classic Bifolds</h3>
        <p class="text-white/80 font-body-md mb-6 max-w-xs">Timeless silhouettes engineered for the modern essentials.</p>
        <a class="text-white font-label-caps border-b border-white w-fit pb-1 hover:border-white/50 transition-colors uppercase tracking-widest" href="#">Explore</a>
      </div>
    </div>
    <div class="md:col-span-4 flex flex-col gap-gutter">
      <div class="flex-1 relative group overflow-hidden bg-surface-container-low">
        <img alt="Slim Cardholders" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A slim, dark charcoal cardholder placed elegantly on a high-texture linen fabric. The lighting is high-key and airy, creating a bright and modern look. The image captures the sleek, minimalist design of the product with absolute precision. The color palette is dominated by deep blacks and pristine whites, embodying the quiet confidence of premium leather craftsmanship. The mood is sophisticated and intentional." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC86P2NP1ulW7oGA7Bt9Pg9wMRFhVu4366xDnJcsRM0FrCuowRRskb0faJiGIs8pgm8aC0-GrSbvqBm_L0_BsG8fHcsEPqv2Y8EJ_QuTPC-_iAXsa6plrVqRmvEOhe5VJ0rwD0LnTumS-NQITsVdgb-Hlwu_bkJdCacDOQrSVj2MFAv41dZV1zTZxXgvIlypkPxaD2tu9S6XQ-mDf4rq0TjrCInxsnkHlBcE-CEppSwO5QbiWTNnKCZ4s7kwL3WOt6AKlKKaMjcGw4" />
        <div class="absolute inset-0 bg-black/20 flex flex-col justify-end p-8">
          <h3 class="font-headline-sm text-white mb-1">Slim Cardholders</h3>
          <a class="text-white font-label-caps border-b border-white w-fit pb-1 uppercase tracking-widest" href="#">Shop Now</a>
        </div>
      </div>
      <div class="flex-1 relative group overflow-hidden bg-surface-container-low">
        <img alt="Travel Accessories" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A specialized leather accessory case, such as a passport holder, shown in a travel context with a vintage map and a brass compass. The scene is illuminated by soft, golden-hour light that highlights the natural patina of the leather. The visual style is editorial, reminiscent of a luxury travel magazine. The background is slightly out of focus to draw attention to the precise leather craftsmanship and rich texture." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7kKvKhHTadVfiWwjSRhQ9ZwAVrZT6XD0WDAqG2Jl_pimjkkgGLZpHvAHngo443IpH_tt5E1DBtyfJ8mQRQzNAA5CdNwko2O0cStY6KM3adCoXLpDjE_mVP_FTbKvGgE9-5ylL6TkkHhiYxNcC4jBo7tWm0wGod_OD8XbBhTmtgxoFbPddslDQE0bC5ZGlbTh23H5ROLU-uGvw8rHtVTbnZhTWFSSVRhO2uRv84xGAmHjr6eiutARDLU4rOMXnf7uMZVER-sUntoI" />
        <div class="absolute inset-0 bg-black/20 flex flex-col justify-end p-8">
          <h3 class="font-headline-sm text-white mb-1">Travel Series</h3>
          <a class="text-white font-label-caps border-b border-white w-fit pb-1 uppercase tracking-widest" href="#">Discover</a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Craftsman Note: Featured Component -->
<section class="bg-surface-container py-section-gap">
  <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto grid grid-cols-1 md:grid-cols-2 gap-section-gap items-center">
    <div class="order-2 md:order-1">
      <div class="border-l-4 border-secondary pl-8 py-4">
        <span class="font-label-caps text-secondary uppercase tracking-[0.2em] mb-4 block">The Craftsman's Promise</span>
        <blockquote class="font-headline-md text-headline-md text-on-surface italic mb-6">
          "We don't build for a season. We build for a lifetime. Every stitch is a commitment to the person who will carry this legacy in their pocket for decades."
        </blockquote>
        <p class="font-body-md text-on-surface-variant max-w-lg mb-8">
          Based in the heart of our Florence atelier, our master craftsmen select only the finest vegetable-tanned hides. The process is slow, deliberate, and entirely focused on structural integrity.
        </p>
        <cite class="font-label-caps text-on-surface not-italic uppercase tracking-widest">— Alessandro V., Head Craftsman</cite>
      </div>
    </div>
    <div class="order-1 md:order-2">
      <img alt="Artisan at work" class="w-full aspect-square object-cover whisper-shadow" data-alt="A portrait of a master leather craftsman at work in a bright, sun-drenched workshop. He is focused on hand-polishing the edge of a mahogany-colored wallet. The environment is filled with rolls of premium leather, traditional brass tools, and a warm cream architectural background. The lighting is soft and natural, emphasizing the tactile quality of the materials and the patience of the craft. The overall mood is one of prestige and heritage." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAzv2MHfW9Gyh1s9WfceNO-Ze3MkwKPF56JeM9JhvWzjJdTsCzJljfB8VCDO_tqQKXjpSm1_R78svNKyqA5evRaMi917T_9-iQQSv-LGSOQAio1xns6U-uzCRvUldXF-H7g1euePwtoRvNAjPLAzhZnTSvSGKcHWSa69Rw6nQaCZ7ga5r0RYj-fuxLaG6tsFqKh16IB1B_PdVvGvk7p-lXx7TFnYs7DZ2ImjA3Q6Eys0nUsfERxH9fJ-eziyQtjwfhQDyPZjgWBxxY" />
    </div>
  </div>
</section>
<!-- Best Sellers: Product Grid -->
<section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
  <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-4">
    <div>
      <span class="font-label-caps text-on-surface-variant uppercase tracking-[0.3em] mb-2 block">Curated Selection</span>
      <h2 class="font-headline-md text-headline-md">Best Sellers</h2>
    </div>
    <a class="font-label-caps border-b border-primary pb-1 uppercase tracking-widest hover:opacity-70 transition-opacity" href="#">View All Products</a>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-gutter gap-y-16">
    <!-- Product Card 1 -->
    @foreach($products as $product)
    <a href="{{ route('product', $product->id) }}" class="flex flex-col items-center text-center">
      <div class="w-full aspect-[4/5] bg-surface-container-low mb-6 overflow-hidden">
        <img alt="The Legacy Bifold" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" data-alt="A high-end cognac leather bifold wallet centered on a light beige background. The wallet is partially open to reveal internal card slots and a sleek, unlined interior. The lighting is clean and professional, creating minimal soft shadows. The focus is sharp, highlighting the premium grain and even stitching. The aesthetic is clean, minimalist, and editorial, suitable for a high-end luxury brand website."
          src="{{ $product->img }}" />
      </div>
      <h4 class="font-headline-sm mb-1">{{ $product->name }}</h4>
      <p class="font-label-caps text-secondary mb-3">Full Grain Cognac</p>
      <span class="font-price-display text-price-display">{{ number_format($product->price) }}VND</span>
    </a>
    @endforeach
  </div>
</section>
@endsection