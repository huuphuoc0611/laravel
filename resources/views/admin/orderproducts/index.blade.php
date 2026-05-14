@extends('layouts.master')

@section('title', 'Admin Order Products')

@section('content')
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <p class="text-on-surface-variant uppercase tracking-[0.3em] text-[11px]">Order Product Management</p>
            <h1 class="font-display-lg text-display-lg mt-2">Order Products</h1>
        </div>
        <a href="{{ route('admin.orderproducts.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 text-on-primary font-label-caps text-label-caps uppercase tracking-[0.15em] hover:opacity-90 transition-opacity duration-300">Add Order Product</a>
    </div>

    @if(session('success'))
    <div class="mb-6 rounded-3xl border border-secondary/20 bg-secondary/10 p-4 text-secondary">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container">
        <table class="min-w-full divide-y divide-outline-variant text-left">
            <thead class="bg-surface-container-highest">
                <tr>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Order ID</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Product</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Quantity</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Price</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Total</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant bg-background">
                @forelse($orderProducts as $orderProduct)
                <tr>
                    <td class="px-6 py-4 align-top">
                        <a href="{{ route('admin.dashboard') }}" class="text-primary hover:underline font-headline-sm text-headline-sm">
                            #{{ $orderProduct->order->id }}
                        </a>
                    </td>
                    <td class="px-6 py-4 align-top">
                        <div class="font-headline-sm text-headline-sm">{{ $orderProduct->product->name }}</div>
                        <div class="text-on-surface-variant text-sm">{{ Str::limit($orderProduct->product->desc, 50) }}</div>
                    </td>
                    <td class="px-6 py-4 align-top">{{ $orderProduct->quantity }}</td>
                    <td class="px-6 py-4 align-top">${{ number_format($orderProduct->price, 2) }}</td>
                    <td class="px-6 py-4 align-top font-semibold">${{ number_format($orderProduct->quantity * $orderProduct->price, 2) }}</td>
                    <td class="px-6 py-4 align-top space-x-3">
                        <a href="{{ route('admin.orderproducts.edit', $orderProduct) }}" class="text-primary hover:underline">Edit</a>
                        <form action="{{ route('admin.orderproducts.destroy', $orderProduct) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-error hover:underline" onclick="return confirm('Delete this order product?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-on-surface-variant">No order products available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
