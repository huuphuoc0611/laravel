@extends('layouts.master')

@section('title', 'Login | Heritage Leather')

@section('content')
<main class="min-h-screen flex items-center justify-center px-margin-mobile pt-24 pb-12">
    <!-- Auth Container -->
    <div class="w-full max-w-[480px] space-y-12">
        <!-- Hero Image / Visual Anchor -->
        <div class="relative w-full aspect-[16/9] overflow-hidden rounded-lg">
            <img alt="Heritage Leather Workshop" class="w-full h-full object-cover" data-alt="A high-end, close-up photograph of a master craftsman's workbench featuring aged brown leather pieces, brass tools, and rolls of waxed thread. The lighting is soft, warm, and cinematic, creating a quiet atmosphere of luxury and heritage. The background is a minimalist studio with creamy beige walls, perfectly matching the light-mode aesthetic of the brand's quiet confidence and premium craftsmanship." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDTD6eOanaXPyOqpU38ja_2r24cL2TSgOXP8uhMM0YIHamu6PpraalvoGu-raYpRSUe9PcVD_Hl6XgmWyNmEnLTwy_VxBBn-gNu3r_nR0YISvyzO8HAkcRHe4V44VTenHis52VjcEUzN2596Cw-s0lVBkrzzruvM0w-g-1lDyYLylYaz0voory54fT_Dn7dm1GmpblfEsZURn9zIXj6-a7-dbs2OJ-DgZtp6ZE3lPdjJTYzeiOzGQ40GLfX_TMSEz2kzfoqkNHYJU8" />
        </div>
        <!-- Login Card -->
        <div class="bg-surface-container-lowest border border-surface-variant p-8 md:p-12 whisper-shadow">
            <div class="text-center mb-10">
                <h2 class="font-headline-sm text-headline-sm mb-2">Welcome Back</h2>
                <p class="text-on-surface-variant font-body-md">Enter your credentials to access your atelier.</p>
            </div>
            @guest
            <form class="space-y-6" method="POST" action="{{ route('login.submit') }}">
                @csrf

                @if($errors->any())
                    <div class="rounded-lg border border-danger/20 bg-danger/10 p-4 text-sm text-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Email Field -->
                <div class="space-y-2">
                    <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="email">Email Address</label>
                    <div class="relative">
                        <input class="w-full bg-transparent border-b border-outline-variant py-3 focus:outline-none focus:border-primary transition-colors font-body-md placeholder:text-outline/50" id="email" name="email" placeholder="atelier@heritage.com" required type="email" value="{{ old('email') }}" />
                    </div>
                </div>
                <!-- Password Field -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase" for="password">Password</label>
                        <a class="font-label-caps text-[10px] text-secondary hover:text-primary transition-colors uppercase tracking-widest" href="#">Forgot Password?</a>
                    </div>
                    <div class="relative">
                        <input class="w-full bg-transparent border-b border-outline-variant py-3 focus:outline-none focus:border-primary transition-colors font-body-md placeholder:text-outline/50" id="password" name="password" placeholder="••••••••" required type="password" />
                    </div>
                </div>
                <!-- Actions -->
                <div class="pt-6 space-y-6">
                    <button class="w-full bg-primary text-on-primary py-4 font-label-caps text-label-caps uppercase tracking-[0.2em] hover:opacity-90 transition-all duration-300 ease-out" type="submit">
                        Sign In
                    </button>
                    <div class="flex items-center justify-center space-x-4">
                        <div class="h-[0.5px] flex-grow bg-outline-variant"></div>
                        <span class="font-label-caps text-label-caps text-outline uppercase">or</span>
                        <div class="h-[0.5px] flex-grow bg-outline-variant"></div>
                    </div>
                    <a href="{{ route('register') }}" class="block w-full border border-primary text-primary py-4 font-label-caps text-label-caps uppercase tracking-[0.2em] text-center hover:bg-primary hover:text-on-primary transition-all duration-300 ease-out">
                        Register Account
                    </a>
                </div>
            </form>
            @endguest

            @auth
            <div class="space-y-6">
                <div class="rounded-lg border border-secondary/20 bg-secondary/10 p-8 text-center">
                    <p class="font-body-md text-on-surface-variant">Bạn đang đăng nhập với tài khoản <strong>{{ auth()->user()->name }}</strong>.</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full bg-primary text-on-primary py-4 font-label-caps text-label-caps uppercase tracking-[0.2em] hover:opacity-90 transition-all duration-300 ease-out" type="submit">
                        Logout
                    </button>
                </form>
            </div>
            @endauth
        </div>
        <!-- Craftsman Note -->
        <div class="border-l-[3px] border-secondary pl-6 py-2">
            <p class="font-headline-sm text-[18px] italic text-on-surface-variant leading-relaxed">
                "A journey of a thousand miles begins with a single step, and a lifetime of quality begins with the finest grain."
            </p>
            <p class="mt-2 font-label-caps text-label-caps text-secondary">— THE MASTER CRAFTSMAN</p>
        </div>
    </div>
</main>
@endsection