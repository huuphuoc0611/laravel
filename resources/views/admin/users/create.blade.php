@extends('layouts.master')

@section('title', 'Create User')

@section('content')
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="text-primary hover:underline">← Back to Users</a>
        <h1 class="font-display-lg text-display-lg mt-4">Create New User</h1>
    </div>

    <div class="max-w-2xl rounded-3xl border border-outline-variant bg-surface-container p-8">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary @error('name') border-error @enderror" required>
                @error('name')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="email" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary @error('email') border-error @enderror" required>
                @error('email')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary @error('password') border-error @enderror" required>
                @error('password')
                <span class="text-error text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant mb-2">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full rounded-lg border border-outline bg-background px-4 py-3 font-body-md text-body-md focus:outline-none focus:border-primary" required>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="is_admin" name="is_admin" value="1" class="rounded">
                <label for="is_admin" class="ml-2 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Make this user an administrator</label>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-3 text-on-primary font-label-caps text-label-caps uppercase tracking-[0.15em] hover:opacity-90 transition-opacity duration-300">Create User</button>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-full border border-outline px-8 py-3 font-label-caps text-label-caps uppercase tracking-[0.15em] hover:bg-surface-container transition-colors duration-300">Cancel</a>
            </div>
        </form>
    </div>
</main>
@endsection
