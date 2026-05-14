@extends('layouts.master')
@section('title', 'Heritage Leather | Cart')
@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12 md:py-24">
        <!-- Progress Indicator -->
        <div class="flex items-center justify-center mb-16 space-x-4">
                <div class="flex items-center text-primary">
                        <span class="font-label-caps text-label-caps">01 CART</span>
                </div>
                <div class="w-12 h-[0.5px] bg-outline-variant"></div>
                <div class="flex items-center text-primary font-bold">
                        <span class="font-label-caps text-label-caps">02 CHECKOUT</span>
                </div>
                <div class="w-12 h-[0.5px] bg-outline-variant"></div>
                <div class="flex items-center text-on-surface-variant">
                        <span class="font-label-caps text-label-caps">03 REVIEW</span>
                </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
                <!-- Left Column: Information -->
                <div class="lg:col-span-7 space-y-16">
                        <!-- Contact Section -->
                        <section>
                                <div class="flex justify-between items-end mb-8 border-b-[0.5px] border-outline-variant pb-2">
                                        <h2 class="font-headline-sm text-headline-sm">Contact Information</h2>
                                        <span class="font-label-caps text-label-caps text-on-surface-variant">ALREADY HAVE AN ACCOUNT? <a class="text-primary underline" href="#">LOG IN</a></span>
                                </div>
                                <div class="space-y-6">
                                        <div>
                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">EMAIL ADDRESS</label>
                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" placeholder="email@example.com" type="email" />
                                        </div>
                                </div>
                        </section>
                        <!-- Shipping Section -->
                        <section>
                                <h2 class="font-headline-sm text-headline-sm mb-8 border-b-[0.5px] border-outline-variant pb-2">Shipping Address</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">FIRST NAME</label>
                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                        </div>
                                        <div>
                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">LAST NAME</label>
                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                        </div>
                                        <div class="md:col-span-2">
                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">ADDRESS</label>
                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                        </div>
                                </div>
                        </section>
                <!-- Cart Header -->
                <div class="mb-12 border-b-[0.5px] border-outline-variant pb-8">
                        <h1 class="font-display-lg text-display-lg-mobile md:text-display-lg mb-2">Your Selection</h1>
                        <p class="font-body-md text-on-surface-variant italic">2 items crafted for life</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                        <!-- Cart Items List -->
                        <div class="lg:col-span-8">
                                <div class="space-y-12">
                                        @forelse($cartItems as $item)
                                        <!-- Item -->
                                        <div class="flex flex-col md:flex-row gap-8 items-start pb-12 border-b-[0.5px] border-outline-variant">
                                                <div class="w-full md:w-48 aspect-[4/5] bg-surface-container overflow-hidden">
                                                        <img alt="{{ $item['name'] }}" class="w-full h-full object-cover grayscale-[20%] hover:scale-105 transition-transform duration-700" src="{{ $item['img'] ?? 'https://via.placeholder.com/200x250' }}" />
                                                </div>
                                                <div class="flex-grow">
                                                        <div class="flex justify-between items-start mb-4">
                                                                <div>
                                                                        <h3 class="font-headline-sm text-headline-sm mb-1 uppercase tracking-wider">{{ $item['name'] }}</h3>
                                                                        <p class="font-label-caps text-label-caps text-on-surface-variant uppercase">{{ $item['desc'] ?? 'Premium Leather' }}</p>
                                                                </div>
                                                                <span class="font-price-display text-price-display">${{ number_format($item['price'], 2) }}</span>
                                                        </div>
                                                        <div class="flex items-center gap-12 mt-8">
                                                                <div class="flex items-center border border-outline-variant">
                                                                        <button class="px-3 py-1 hover:bg-surface-variant transition-colors decrease-qty" data-product-id="{{ $item['id'] }}"><span class="material-symbols-outlined text-sm">remove</span></button>
                                                                        <span class="px-4 font-body-md py-1 border-x border-outline-variant qty-display">{{ $item['quantity'] }}</span>
                                                                        <button class="px-3 py-1 hover:bg-surface-variant transition-colors increase-qty" data-product-id="{{ $item['id'] }}"><span class="material-symbols-outlined text-sm">add</span></button>
                                                                </div>
                                                                <button class="text-on-surface-variant hover:text-error transition-colors font-label-caps text-label-caps uppercase underline underline-offset-4 remove-item" data-product-id="{{ $item['id'] }}">Remove</button>
                                                        </div>
                                                </div>
                                        </div>
                                        @empty
                                        <div class="py-16 text-center">
                                                <p class="font-headline-md text-headline-md text-on-surface-variant mb-6">Giỏ hàng của bạn trống</p>
                                                <a href="{{ route('category') }}" class="inline-block bg-primary text-on-primary px-8 py-3 font-label-caps text-label-caps uppercase tracking-widest hover:opacity-90 transition-opacity">Tiếp tục mua sắm</a>
                                        </div>
                                        @endforelse
                                </div>
                                <!-- Craftsman Note -->
                                <div class="mt-16 p-8 border-l-4 border-secondary bg-surface-container-low whisper-shadow">
                                        <p class="font-headline-sm text-headline-sm italic mb-2">"Each piece is hand-finished in our studio. We use traditional saddle-stitching techniques that ensure your leather goods will endure for decades, gaining character with every year."</p>
                                        <p class="font-label-caps text-label-caps tracking-widest text-on-surface-variant">— ARTHUR GRAHAM, HEAD CRAFTSMAN</p>
                                </div>
                        </div>
                        <!-- Order Summary -->
                        <div class="lg:col-span-4">
                                <div class="bg-surface-container p-8 md:p-10 whisper-shadow">
                                        <h2 class="font-headline-sm text-headline-sm mb-8 uppercase tracking-widest border-b border-outline-variant pb-4">Summary</h2>
                                        <div class="space-y-4 mb-8">
                                                <div class="flex justify-between items-center font-body-md">
                                                        <span class="text-on-surface-variant">Subtotal</span>
                                                        <span>${{ number_format($total, 2) }}</span>
                                                </div>
                                                <div class="flex justify-between items-center font-body-md">
                                                        <span class="text-on-surface-variant">Carbon Neutral Shipping</span>
                                                        <span class="text-secondary">Complimentary</span>
                                                </div>
                                                <div class="flex justify-between items-center font-body-md">
                                                        <span class="text-on-surface-variant">Estimated Tax</span>
                                                        <span>${{ number_format($total * 0.08, 2) }}</span>
                                                </div>
                                        </div>
                                        <!-- Promo Code -->
                                        <div class="mb-10">
                                                <label class="block font-label-caps text-label-caps uppercase mb-3 text-on-surface-variant" for="promo">Promotional Code</label>
                                                <div class="flex">
                                                        <input class="flex-grow bg-transparent border-outline-variant border-r-0 focus:ring-0 focus:border-primary px-4 py-3 font-body-md placeholder:text-outline text-sm" id="promo" placeholder="ENTER CODE" type="text" />
                                                        <button class="bg-primary text-on-primary px-6 py-3 font-label-caps text-label-caps uppercase hover:opacity-90 transition-opacity">Apply</button>
                                                </div>
                                        </div>
                                        <div class="border-t border-outline-variant pt-6 mb-10">
                                                <div class="flex justify-between items-end">
                                                        <span class="font-headline-sm text-headline-sm uppercase tracking-widest">Total</span>
                                                        <span class="font-display-lg text-headline-md">${{ number_format($total * 1.08, 2) }}</span>
                                                </div>
                                        </div>
                                        @if(count($cartItems) > 0)
                                        <a href="{{ route('checkout') }}" class="w-full bg-primary text-on-primary py-5 font-label-caps text-label-caps text-lg uppercase tracking-[0.2em] hover:bg-neutral-800 transition-colors duration-300 mb-4 inline-block text-center">
                                                Proceed to Checkout
                                        </a>
                                        <form method="POST" action="{{ route('cart.clear') }}" class="mb-6">
                                                @csrf
                                                <button type="submit" class="w-full border border-outline-variant text-on-surface py-4 font-label-caps text-label-caps uppercase tracking-[0.2em] hover:bg-surface-variant transition-colors duration-300">
                                                        Clear Cart
                                                </button>
                                        </form>
                                        @else
                                        <button disabled class="w-full bg-outline-variant text-on-surface-variant py-5 font-label-caps text-label-caps text-lg uppercase tracking-[0.2em] cursor-not-allowed mb-6">
                                                Proceed to Checkout
                                        </button>
                                        @endif
                                        <div class="flex items-center justify-center gap-2 text-on-surface-variant opacity-60">
                                                <span class="material-symbols-outlined text-sm">lock</span>
                                                <span class="font-label-caps text-[10px] uppercase tracking-widest">Secure Checkout</span>
                                        </div>
                                </div>
                                <!-- Assistance -->
                                <div class="mt-8 px-4 text-center">
                                        <p class="font-body-md text-sm text-on-surface-variant">Need assistance? Contact an Atelier specialist.</p>
                                        <a class="font-label-caps text-[11px] uppercase tracking-widest border-b border-on-surface-variant pb-0.5 mt-2 inline-block" href="#">Client Services</a>
                                </div>
                        </div>
                </div>
        </main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Increase quantity
    document.querySelectorAll('.increase-qty').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            const currentQty = parseInt(this.closest('.flex').querySelector('.qty-display').textContent);
            updateCartQuantity(productId, currentQty + 1);
        });
    });

    // Decrease quantity
    document.querySelectorAll('.decrease-qty').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            const currentQty = parseInt(this.closest('.flex').querySelector('.qty-display').textContent);
            if (currentQty > 1) {
                updateCartQuantity(productId, currentQty - 1);
            } else {
                removeFromCart(productId);
            }
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            removeFromCart(productId);
        });
    });
});

function updateCartQuantity(productId, quantity) {
    fetch(`/cart/update/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ quantity: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function removeFromCart(productId) {
    fetch(`/cart/remove/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection