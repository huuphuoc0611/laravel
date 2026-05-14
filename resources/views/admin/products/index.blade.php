@extends('layouts.master')

@section('title', 'Admin Products')

@section('content')
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <p class="text-on-surface-variant uppercase tracking-[0.3em] text-[11px]">Product Management</p>
            <h1 class="font-display-lg text-display-lg mt-2">Products</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 text-on-primary font-label-caps text-label-caps uppercase tracking-[0.15em] hover:opacity-90 transition-opacity duration-300">Add Product</a>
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
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Name</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Category</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Price</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant bg-background">
                @forelse($products as $product)
                <tr>
                    <td class="px-6 py-4 align-top">
                        <div class="font-headline-sm text-headline-sm">{{ $product->name }}</div>
                        <div class="text-on-surface-variant text-sm">{{ $product->desc }}</div>
                    </td>
                    <td class="px-6 py-4 align-top">{{ $product->category->name ?? 'Unassigned' }}</td>
                    <td class="px-6 py-4 align-top">${{ number_format($product->price, 2) }}</td>
                    <td class="px-6 py-4 align-top space-x-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-primary hover:underline">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-error hover:underline" onclick="return confirm('Delete this product?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-on-surface-variant">No products available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
