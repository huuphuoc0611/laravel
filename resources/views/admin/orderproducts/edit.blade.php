@extends('layouts.master')

@section('title', 'Edit Order Product')

@section('content')
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <div class="mb-8">
        <a href="{{ route('admin.orderproducts.index') }}" class="text-primary hover:underline">← Back to Order Products</a>
        <h1 class="font-display-lg text-display-lg mt-4">Edit Order Product</h1>
    </div>

    <div class="max-w-2xl rounded-3xl border border-outline-variant bg-surface-container p-8">
        <form action="{{ route('admin.orderproducts.update', $orderProduct) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="order_id" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Order</label>
                <select id="order_id" name="order_id" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary @error('order_id') border-error @enderror" required>
                    <option value="">Select an order</option>
                    @foreach($orders as $order)
                    <option value="{{ $order->id }}" @selected(old('order_id', $orderProduct->order_id) == $order->id)>Order #{{ $order->id }} - {{ $order->user->name ?? 'Unknown' }}</option>
                    @endforeach
                </select>
                @error('order_id')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="product_id" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Product</label>
                <select id="product_id" name="product_id" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary @error('product_id') border-error @enderror" required>
                    <option value="">Select a product</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id', $orderProduct->product_id) == $product->id)>{{ $product->name }} - ${{ number_format($product->price, 2) }}</option>
                    @endforeach
                </select>
                @error('product_id')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="quantity" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $orderProduct->quantity) }}" min="1" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary @error('quantity') border-error @enderror" required>
                @error('quantity')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="price" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Price</label>
                <input type="number" id="price" name="price" value="{{ old('price', $orderProduct->price) }}" step="0.01" min="0" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary @error('price') border-error @enderror" required>
                @error('price')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-3 text-on-primary font-label-caps text-label-caps uppercase tracking-[0.15em] hover:opacity-90 transition-opacity duration-300">Update Order Product</button>
                <a href="{{ route('admin.orderproducts.index') }}" class="inline-flex items-center justify-center rounded-full border border-outline px-8 py-3 font-label-caps text-label-caps uppercase tracking-[0.15em] hover:bg-surface-container transition-colors duration-300">Cancel</a>
            </div>
        </form>
    </div>
</main>
@endsection
