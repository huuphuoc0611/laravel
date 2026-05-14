@extends('layouts.master')

@section('title', 'Admin Users')

@section('content')
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <p class="text-on-surface-variant uppercase tracking-[0.3em] text-[11px]">User Management</p>
            <h1 class="font-display-lg text-display-lg mt-2">Users</h1>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 text-on-primary font-label-caps text-label-caps uppercase tracking-[0.15em] hover:opacity-90 transition-opacity duration-300">Add User</a>
    </div>

    @if(session('success'))
    <div class="mb-6 rounded-3xl border border-secondary/20 bg-secondary/10 p-4 text-secondary">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 rounded-3xl border border-error/20 bg-error/10 p-4 text-error">
        {{ session('error') }}
    </div>
    @endif

    <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container">
        <table class="min-w-full divide-y divide-outline-variant text-left">
            <thead class="bg-surface-container-highest">
                <tr>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Name</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Email</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Role</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Joined</th>
                    <th class="px-6 py-4 font-label-caps text-label-caps uppercase tracking-[0.15em] text-on-surface-variant">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant bg-background">
                @forelse($users as $user)
                <tr>
                    <td class="px-6 py-4 align-top font-headline-sm text-headline-sm">{{ $user->name }}</td>
                    <td class="px-6 py-4 align-top text-on-surface-variant">{{ $user->email }}</td>
                    <td class="px-6 py-4 align-top">
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-label-caps font-label-caps {{ $user->is_admin ? 'bg-secondary-container text-secondary' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ $user->is_admin ? 'Admin' : 'User' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 align-top text-on-surface-variant text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 align-top space-x-3">
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-primary hover:underline">Edit</a>
                        @if(auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-error hover:underline" onclick="return confirm('Delete this user?')">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-on-surface-variant">No users available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
