@extends('layouts.master')

@section('title', 'Checkout | Heritage Leather')

@section('content')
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
                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" placeholder="Street address" type="text" />
                                        </div>
                                        <div class="md:col-span-2">
                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">APARTMENT, SUITE, ETC. (OPTIONAL)</label>
                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                        </div>
                                        <div>
                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">CITY</label>
                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">STATE</label>
                                                        <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                                </div>
                                                <div>
                                                        <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">ZIP CODE</label>
                                                        <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                                </div>
                                        </div>
                                </div>
                        </section>
                        <!-- Payment Section -->
                        <section>
                                <h2 class="font-headline-sm text-headline-sm mb-8 border-b-[0.5px] border-outline-variant pb-2">Payment Method</h2>
                                <div class="space-y-4">
                                        <div class="border-[0.5px] border-outline p-6 bg-surface-container-low flex items-center justify-between">
                                                <div class="flex items-center">
                                                        <input checked="" class="text-primary focus:ring-0 mr-4" name="payment" type="radio" />
                                                        <span class="font-body-md text-body-md">Credit Card</span>
                                                </div>
                                                <div class="flex space-x-2">
                                                        <span class="material-symbols-outlined text-on-surface-variant">credit_card</span>
                                                </div>
                                        </div>
                                        <div class="border-[0.5px] border-outline-variant p-8 space-y-6">
                                                <div>
                                                        <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">CARD NUMBER</label>
                                                        <div class="relative">
                                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" placeholder="0000 0000 0000 0000" type="text" />
                                                                <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant">lock</span>
                                                        </div>
                                                </div>
                                                <div class="grid grid-cols-2 gap-6">
                                                        <div>
                                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">EXPIRATION DATE</label>
                                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" placeholder="MM / YY" type="text" />
                                                        </div>
                                                        <div>
                                                                <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">CVV</label>
                                                                <input class="w-full bg-transparent border-[0.5px] border-outline p-4 focus:ring-0 focus:border-primary transition-colors" placeholder="123" type="text" />
                                                        </div>
                                                </div>
                                        </div>
                                        <div class="border-[0.5px] border-outline-variant p-6 flex items-center justify-between hover:bg-surface-container-low transition-colors cursor-pointer">
                                                <div class="flex items-center">
                                                        <input class="text-primary focus:ring-0 mr-4" name="payment" type="radio" />
                                                        <span class="font-body-md text-body-md">PayPal</span>
                                                </div>
                                                <span class="material-symbols-outlined text-on-surface-variant">account_balance_wallet</span>
                                        </div>
                                </div>
                        </section>
                        <!-- Craftsman Note -->
                        <div class="border-l-4 border-secondary pl-8 py-4 bg-surface-container-low">
                                <p class="font-headline-sm text-headline-sm italic">"Our leather is sourced ethically and tanned with vegetable dyes to ensure it ages with a unique character that tells your story."</p>
                                <p class="font-label-caps text-label-caps mt-4 text-secondary">— ELIAS VANCE, MASTER CRAFTSMAN</p>
                        </div>
                        <div class="pt-8">
                                <button class="w-full bg-primary text-on-primary py-6 px-12 font-label-caps text-label-caps tracking-[0.2em] hover:opacity-90 transition-opacity duration-300">
                                        COMPLETE ORDER — $1,240.00
                                </button>
                                <p class="text-center text-on-surface-variant font-label-caps text-[10px] mt-4 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-sm mr-2" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                                        SECURE ENCRYPTED TRANSACTION
                                </p>
                        </div>
                </div>
                <!-- Right Column: Summary -->
                <div class="lg:col-span-5">
                        <div class="sticky top-32 space-y-8 bg-surface-container p-8 whisper-shadow">
                                <h3 class="font-headline-sm text-headline-sm border-b-[0.5px] border-outline-variant pb-4">Order Summary</h3>
                                <!-- Items -->
                                <div class="space-y-6">
                                        <div class="flex gap-6">
                                                <div class="w-24 h-32 flex-shrink-0 bg-surface-dim overflow-hidden">
                                                        <img alt="Leather Weekender" class="w-full h-full object-cover" data-alt="Close-up photograph of a handcrafted deep mahogany leather weekender bag resting on a minimal stone surface. The lighting is soft and directional, highlighting the rich pebbled texture of the full-grain leather and the heavy-duty brass hardware. The atmosphere is luxurious and timeless, reflecting a high-end heritage aesthetic with a warm cream color palette." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCbVqN_Y7iqfI5N1rmbZO5OBYIUHEZ6laqufKTImYia873p1fxTznP96kINaTFRWDsFaeJgaQHGEn3nQMkPqXpszEL_rTCQm_UXruIM_WqjPK7i9voMv-9QB2LGXH5AAVjWHatu3E5QVEDKVnf_uey5MPBuA0w7cYDLfc-d1BGDohElvHOfxHa-ZNyg2d5zKw4bTGWprINmUj26v-flfCfMPiSzSDa1VeNBig6FbjfS9AJWFeq0jMDuHzJ6N7mvAJwct_Pshj_REAw" />
                                                </div>
                                                <div class="flex flex-col justify-between py-2">
                                                        <div>
                                                                <h4 class="font-body-lg text-body-lg font-medium">The Artisan Weekender</h4>
                                                                <p class="font-label-caps text-label-caps text-on-surface-variant mt-1">COLOR: MAHOGANY</p>
                                                                <p class="font-label-caps text-label-caps text-on-surface-variant mt-1">QTY: 1</p>
                                                        </div>
                                                        <p class="font-price-display text-price-display">$850.00</p>
                                                </div>
                                        </div>
                                        <div class="flex gap-6">
                                                <div class="w-24 h-32 flex-shrink-0 bg-surface-dim overflow-hidden">
                                                        <img alt="Leather Wallet" class="w-full h-full object-cover" data-alt="A meticulously crafted full-grain leather bifold wallet in a warm tan shade, presented on a minimalist wooden surface. High-key natural lighting reveals the fine stitching and the subtle sheen of the premium leather. The visual style is editorial and clean, emphasizing durability and exquisite high-end craftsmanship within a boutique-like environment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCLfKkk6L-0XT8N8Ry5kg62XqHSAjiG6YnqavA2CdtLOgdsxl5NcqyevD9hi6enb_cQqQGxHa9U6XGbSIgpSzXvo_O3t9K9CKef9XygHTbbvTqGu-Njt_HDJwIoOIPaz47bGrZMR3ja62S2GnYvONgyytHn3M9l9eNYiSpvBa6fJE0T5BWssMF0kI27VD_qMROMeOqtaQcK-lENuqoHev0DSvKNMykVcmTDKFu-o84cjA07mCZJ5WNO-YUcH2s4wjND9JAE8ozoE2g" />
                                                </div>
                                                <div class="flex flex-col justify-between py-2">
                                                        <div>
                                                                <h4 class="font-body-lg text-body-lg font-medium">Classic Bifold Wallet</h4>
                                                                <p class="font-label-caps text-label-caps text-on-surface-variant mt-1">COLOR: TAN</p>
                                                                <p class="font-label-caps text-label-caps text-on-surface-variant mt-1">QTY: 1</p>
                                                        </div>
                                                        <p class="font-price-display text-price-display">$390.00</p>
                                                </div>
                                        </div>
                                </div>
                                <!-- Totals -->
                                <div class="pt-8 border-t-[0.5px] border-outline-variant space-y-4">
                                        <div class="flex justify-between font-body-md text-body-md">
                                                <span class="text-on-surface-variant">Subtotal</span>
                                                <span>$1,240.00</span>
                                        </div>
                                        <div class="flex justify-between font-body-md text-body-md">
                                                <span class="text-on-surface-variant">Shipping</span>
                                                <span class="text-secondary">Complimentary</span>
                                        </div>
                                        <div class="flex justify-between font-body-md text-body-md">
                                                <span class="text-on-surface-variant">Estimated Tax</span>
                                                <span>$0.00</span>
                                        </div>
                                        <div class="flex justify-between pt-4 border-t-[0.5px] border-outline-variant font-headline-sm text-headline-sm">
                                                <span>Total</span>
                                                <span class="font-price-display text-price-display font-bold">$1,240.00</span>
                                        </div>
                                </div>
                                <!-- Promo Code -->
                                <div class="pt-4">
                                        <label class="block font-label-caps text-label-caps mb-2 text-on-surface-variant">PROMO CODE</label>
                                        <div class="flex space-x-2">
                                                <input class="flex-grow bg-transparent border-[0.5px] border-outline p-3 focus:ring-0 focus:border-primary transition-colors" type="text" />
                                                <button class="bg-primary text-on-primary px-6 font-label-caps text-label-caps hover:opacity-90">APPLY</button>
                                        </div>
                                </div>
                        </div>
                </div>
        </div>
</main>
@endsection