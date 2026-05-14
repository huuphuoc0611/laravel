<nav class="bg-background/95 backdrop-blur-sm border-b-[0.5px] border-outline-variant fixed top-0 left-0 right-0 z-50">
    <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-6 max-w-container-max mx-auto">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="font-headline-md text-headline-md tracking-tighter text-primary">HERITAGE LEATHER</a>
            <div class="hidden md:flex gap-6">
                @foreach($categoryList as $category)
                    <a href="{{ route('category', $category->id) }}" class="text-on-surface-variant hover:text-primary transition-colors duration-300 font-headline-sm text-headline-sm md:font-body-md md:text-body-md uppercase tracking-widest {{ request()->routeIs('category') && request()->route('category') == $category->id ? 'text-primary' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('search') }}" class="hover:opacity-70 transition-opacity duration-300 text-on-surface-variant"><span class="material-symbols-outlined">search</span></a>
            @guest
                <a href="{{ route('login') }}" class="hover:opacity-70 transition-opacity duration-300 text-on-surface-variant"><span class="material-symbols-outlined">person</span></a>
            @endguest
            @auth
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="hover:opacity-70 transition-opacity duration-300 text-on-surface-variant">
                        <span class="material-symbols-outlined">logout</span>
                    </button>
                </form>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hover:opacity-70 transition-opacity duration-300 text-on-surface-variant">Admin</a>
                @endif
            @endauth
            @php $cartCount = count(session('cart', [])); @endphp
            <a href="{{ route('cart') }}" class="relative hover:opacity-70 transition-opacity duration-300 text-on-surface-variant">
                <span class="material-symbols-outlined">shopping_bag</span>
                @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-secondary px-1.5 text-[10px] text-on-secondary">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </div>
</nav>
