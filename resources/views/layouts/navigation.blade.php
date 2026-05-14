<nav class="bg-surface-container-lowest border-b border-outline-variant">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="font-headline-sm text-headline-sm text-primary">
                    HERITAGE LEATHER
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('home') ? 'text-primary' : '' }}">
                    Home
                </a>
                <a href="{{ route('category') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('category') ? 'text-primary' : '' }}">
                    Shop
                </a>
                <a href="{{ route('search') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('search') ? 'text-primary' : '' }}">
                    Search
                </a>
            </div>

            <!-- Auth Links -->
            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('login') ? 'text-primary' : '' }}">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('register') ? 'text-primary' : '' }}">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
