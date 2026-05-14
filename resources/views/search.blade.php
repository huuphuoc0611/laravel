@extends('layouts.master')

@section('title', 'Search | Heritage Leather')

@section('content')
<div class="pt-[120px] pb-section-gap max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
    <!-- Search Header & Input -->
    <section class="mb-section-gap text-center md:text-left">
        <h1 class="font-display-lg text-display-lg mb-8">
            @if($query)
                Search results for "{{ $query }}"
            @else
                Search our collection
            @endif
        </h1>
        <div class="max-w-2xl mx-auto md:mx-0">
            <form action="{{ route('search') }}" method="GET" class="relative group">
                <input name="q" class="w-full bg-transparent border-b border-outline py-4 pl-0 pr-10 focus:outline-none focus:border-primary transition-colors font-body-lg text-body-lg" placeholder="Search our collection..." type="text" value="{{ $query ?? '' }}" />
                <button type="submit" class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-on-surface-variant">search</button>
            </form>
            <div class="mt-4 flex gap-4 overflow-x-auto pb-2">
                <span class="whitespace-nowrap font-label-caps text-label-caps text-on-surface-variant">Quick filters:</span>
                <button class="whitespace-nowrap font-label-caps text-label-caps text-secondary bg-secondary-container px-3 py-1 rounded">Full Grain</button>
                <button class="whitespace-nowrap font-label-caps text-label-caps text-on-surface-variant border border-outline-variant px-3 py-1 rounded hover:border-primary transition-colors">Cognac</button>
                <button class="whitespace-nowrap font-label-caps text-label-caps text-on-surface-variant border border-outline-variant px-3 py-1 rounded hover:border-primary transition-colors">Minimalist</button>
            </div>
        </div>
    </section>

    <!-- Product Grid -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-y-16 gap-x-gutter">
        @forelse($products as $product)
            <div class="group cursor-pointer">
                <div class="aspect-[4/5] overflow-hidden bg-surface-container mb-6 relative">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $product->name }}" src="{{ $product->img }}" />
                </div>
                <div class="text-center">
                    <h3 class="font-headline-sm text-headline-sm mb-2">{{ $product->name }}</h3>
                    <p class="font-label-caps text-label-caps text-on-surface-variant mb-2 uppercase tracking-widest">{{ $product->category->name ?? 'Uncategorized' }}</p>
                    <p class="font-price-display text-price-display text-primary">${{ number_format($product->price, 2) }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16">
                <p class="font-body-lg text-body-lg text-on-surface-variant">No products found matching your search.</p>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">Try adjusting your search terms or browse our full collection.</p>
            </div>
        @endforelse
    </section>
</div>
@endsection
