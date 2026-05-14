@extends('layouts.master')
@section('title', 'Shop | Heritage Leather')
@section('content')
<main class="min-h-screen bg-white">
    <!-- Header -->
    <section class="bg-surface-container py-16 md:py-24">
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
            <h1 class="font-display-lg text-display-lg text-on-surface mb-4">Category: {{ $category->name }}</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
                Explore our carefully curated selection of handcrafted leather goods. Each piece is made with premium materials and timeless design.
            </p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-section-gap">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($category->products as $product)
            <div class="group">
                <div class="relative overflow-hidden bg-surface-container-low aspect-square mb-6">
                    @if($product->img)
                        <img 
                            alt="{{ $product->name }}" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                            src="{{ $product->img }}" 
                        />
                    @else
                        <div class="w-full h-full bg-surface-container flex items-center justify-center">
                            <span class="text-on-surface-variant font-body-md">No Image</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300"></div>
                </div>
                
                <div class="space-y-2">
                    @if($product->category)
                        <p class="font-label-caps text-label-caps text-secondary uppercase tracking-wider">
                            {{ $product->category->name }}
                        </p>
                    @endif
                    <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">
                        {{ $product->name }}
                    </h3>
                    <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">
                        {{ $product->desc ?? 'Premium leather product' }}
                    </p>
                    <div class="pt-4 flex items-center justify-between">
                        <span class="font-display-sm text-display-sm text-primary">
                            ${{ number_format($product->price, 2) }}
                        </span>
                        <a 
                            href="{{ route('product', $product->id) }}" 
                            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary text-on-primary hover:bg-primary/90 transition-colors"
                            title="View details"
                        >
                            →
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-24">
                <div class="text-center">
                    <p class="font-headline-md text-headline-md text-on-surface-variant mb-4">No products available</p>
                    <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-primary text-on-primary font-label-caps rounded hover:bg-primary/90 transition-colors">
                        Back to Home
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </section>
</main>
@endsection