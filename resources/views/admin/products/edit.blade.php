@extends('layouts.master')

@section('title', 'Edit Product')

@section('content')
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-on-surface-variant uppercase tracking-[0.3em] text-[11px]">Edit Product</p>
            <h1 class="font-display-lg text-display-lg mt-2">{{ $product->name }}</h1>
        </div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center rounded-full border border-outline-variant px-6 py-3 text-on-surface hover:bg-surface-container-highest transition-colors duration-300">Back to Products</a>
    </div>

    @if($errors->any())
    <div class="mb-6 rounded-3xl border border-danger/20 bg-danger/10 p-4 text-danger">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-6 rounded-3xl border border-outline-variant bg-surface-container p-8">
        @csrf
        @method('PUT')
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="font-label-caps text-label-caps uppercase text-on-surface-variant mb-2 block" for="name">Product Name</label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" class="w-full bg-transparent border border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="text" required />
            </div>
            <div>
                <label class="font-label-caps text-label-caps uppercase text-on-surface-variant mb-2 block" for="price">Price</label>
                <input id="price" name="price" value="{{ old('price', $product->price) }}" class="w-full bg-transparent border border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="number" step="0.01" min="0" required />
            </div>
        </div>
        <div>
            <label class="font-label-caps text-label-caps uppercase text-on-surface-variant mb-2 block" for="category_id">Category</label>
            <select id="category_id" name="category_id" class="w-full bg-transparent border border-outline p-4 focus:ring-0 focus:border-primary transition-colors" required>
                <option value="">Choose category</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="font-label-caps text-label-caps uppercase text-on-surface-variant mb-2 block" for="img">Image URL</label>
            <input id="img" name="img" value="{{ old('img', $product->img) }}" class="w-full bg-transparent border border-outline p-4 focus:ring-0 focus:border-primary transition-colors" type="url" required />
        </div>
        <div>
            <label class="font-label-caps text-label-caps uppercase text-on-surface-variant mb-2 block" for="desc">Description</label>
            <textarea id="desc" name="desc" rows="6" class="w-full bg-transparent border border-outline p-4 focus:ring-0 focus:border-primary transition-colors" required>{{ old('desc', $product->desc) }}</textarea>
        </div>
        <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-primary px-6 py-4 text-on-primary font-label-caps text-label-caps uppercase tracking-[0.15em] hover:opacity-90 transition-opacity duration-300">Update Product</button>
    </form>
</main>
@endsection
