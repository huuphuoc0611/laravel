@extends('layouts.master')

@section('title', 'Admin Dashboard')

@section('content')
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-on-surface-variant uppercase tracking-[0.3em] text-[11px]">Admin Dashboard</p>
            <h1 class="font-display-lg text-display-lg mt-2">Welcome back, administrator.</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 text-on-primary font-label-caps text-label-caps uppercase tracking-[0.15em] hover:opacity-90 transition-opacity duration-300">
            New Product
        </a>
    </div>

    <div class="grid gap-6 md:grid-cols-3 lg:grid-cols-5">
        <div class="rounded-3xl border border-outline-variant bg-surface-container p-8 shadow-sm">
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-[0.2em] mb-3">Products</p>
            <p class="font-display-lg text-display-lg">{{ $productCount }}</p>
            <p class="mt-4 text-body-md text-on-surface-variant">Total products available in the catalog.</p>
            <a href="{{ route('admin.products.index') }}" class="mt-4 inline-block text-primary hover:underline text-sm font-semibold">Manage →</a>
        </div>
        <div class="rounded-3xl border border-outline-variant bg-surface-container p-8 shadow-sm">
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-[0.2em] mb-3">Categories</p>
            <p class="font-display-lg text-display-lg">{{ $categoryCount }}</p>
            <p class="mt-4 text-body-md text-on-surface-variant">Categories used to organize products.</p>
        </div>
        <div class="rounded-3xl border border-outline-variant bg-surface-container p-8 shadow-sm">
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-[0.2em] mb-3">Orders</p>
            <p class="font-display-lg text-display-lg">{{ $orderCount }}</p>
            <p class="mt-4 text-body-md text-on-surface-variant">Orders placed by customers.</p>
        </div>
        <div class="rounded-3xl border border-outline-variant bg-surface-container p-8 shadow-sm">
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-[0.2em] mb-3">Users</p>
            <p class="font-display-lg text-display-lg">{{ $userCount }}</p>
            <p class="mt-4 text-body-md text-on-surface-variant">Total registered users.</p>
            <a href="{{ route('admin.users.index') }}" class="mt-4 inline-block text-primary hover:underline text-sm font-semibold">Manage →</a>
        </div>
        <div class="rounded-3xl border border-outline-variant bg-surface-container p-8 shadow-sm">
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-[0.2em] mb-3">Order Products</p>
            <p class="font-display-lg text-display-lg">{{ $orderProductCount }}</p>
            <p class="mt-4 text-body-md text-on-surface-variant">Products in orders.</p>
            <a href="{{ route('admin.orderproducts.index') }}" class="mt-4 inline-block text-primary hover:underline text-sm font-semibold">Manage →</a>
        </div>
    </div>

    <section class="mt-14">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h2 class="font-headline-md text-headline-md">Latest Products</h2>
                <p class="text-on-surface-variant">Manage the newest product listings on the platform.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-primary font-semibold">View all products</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container">
            <table class="min-w-full divide-y divide-outline-variant text-left">
                <thead class="bg-surface-container-highest">
                    <tr>
                        <th class="px-6 py-4 font-label-caps text-label-caps uppercase text-on-surface-variant tracking-[0.15em]">Product</th>
                        <th class="px-6 py-4 font-label-caps text-label-caps uppercase text-on-surface-variant tracking-[0.15em]">Category</th>
                        <th class="px-6 py-4 font-label-caps text-label-caps uppercase text-on-surface-variant tracking-[0.15em]">Price</th>
                        <th class="px-6 py-4 font-label-caps text-label-caps uppercase text-on-surface-variant tracking-[0.15em]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant bg-background">
                    @forelse($latestProducts as $product)
                    <tr>
                        <td class="px-6 py-4 align-top">
                            <div class="font-headline-sm text-headline-sm">{{ $product->name }}</div>
                            <div class="text-on-surface-variant text-sm">{{ \Illuminate\Support\Str::limit($product->desc, 80) }}</div>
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
                        <td colspan="4" class="px-6 py-8 text-center text-on-surface-variant">No products found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
