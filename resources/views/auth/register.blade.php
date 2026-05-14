<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500;600&amp;family=Hanken+Grotesk:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "surface-variant": "#e5e2de",
                    "primary-fixed": "#e5e2e1",
                    "primary-fixed-dim": "#c8c6c5",
                    "inverse-surface": "#31302e",
                    "tertiary": "#000000",
                    "on-secondary": "#ffffff",
                    "on-secondary-container": "#79542d",
                    "on-primary-fixed-variant": "#474746",
                    "tertiary-fixed": "#e4e2dd",
                    "surface-tint": "#5f5e5e",
                    "surface-container": "#f0ede9",
                    "surface-container-low": "#f6f3ef",
                    "surface-container-high": "#eae8e4",
                    "outline-variant": "#c4c7c7",
                    "on-tertiary-fixed-variant": "#474744",
                    "on-secondary-fixed": "#2c1600",
                    "on-primary-container": "#858383",
                    "surface-container-lowest": "#ffffff",
                    "on-error-container": "#93000a",
                    "inverse-primary": "#c8c6c5",
                    "on-error": "#ffffff",
                    "secondary-container": "#fdcb9b",
                    "primary": "#000000",
                    "on-tertiary-container": "#848480",
                    "on-tertiary-fixed": "#1b1c19",
                    "secondary-fixed": "#ffdcbd",
                    "secondary-fixed-dim": "#eebd8e",
                    "secondary": "#7c5730",
                    "error-container": "#ffdad6",
                    "inverse-on-surface": "#f3f0ec",
                    "on-primary": "#ffffff",
                    "tertiary-fixed-dim": "#c8c6c2",
                    "outline": "#747878",
                    "on-surface-variant": "#444748",
                    "surface-container-highest": "#e5e2de",
                    "background": "#fcf9f5",
                    "on-background": "#1c1c1a",
                    "primary-container": "#1c1b1b",
                    "on-primary-fixed": "#1c1b1b",
                    "surface": "#fcf9f5",
                    "on-secondary-fixed-variant": "#61401b",
                    "error": "#ba1a1a",
                    "on-tertiary": "#ffffff",
                    "tertiary-container": "#1b1c19",
                    "surface-bright": "#fcf9f5",
                    "surface-dim": "#dcdad6",
                    "on-surface": "#1c1c1a"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "spacing": {
                    "margin-mobile": "20px",
                    "container-max": "1280px",
                    "gutter": "24px",
                    "margin-desktop": "64px",
                    "unit": "8px",
                    "section-gap": "120px"
            },
            "fontFamily": {
                    "body-md": ["Hanken Grotesk"],
                    "label-caps": ["Hanken Grotesk"],
                    "body-lg": ["Hanken Grotesk"],
                    "headline-sm": ["EB Garamond"],
                    "headline-md": ["EB Garamond"],
                    "price-display": ["Hanken Grotesk"],
                    "display-lg": ["EB Garamond"],
                    "display-lg-mobile": ["EB Garamond"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "600"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "headline-sm": ["24px", {"lineHeight": "1.4", "fontWeight": "400"}],
                    "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "400"}],
                    "price-display": ["20px", {"lineHeight": "1", "fontWeight": "500"}],
                    "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "500"}],
                    "display-lg-mobile": ["36px", {"lineHeight": "1.2", "fontWeight": "500"}]
            }
          },
        },
      }
    </script>
<style>
        .whisper-shadow {
            box-shadow: 0 10px 30px -5px rgba(124, 87, 48, 0.06);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen flex flex-col">
<header class="fixed top-0 left-0 right-0 z-50 bg-background/80 backdrop-blur-sm border-b-[0.5px] border-outline-variant">
<nav class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-6 max-w-container-max mx-auto">
<div class="font-headline-md text-headline-md tracking-tighter text-primary">HERITAGE LEATHER</div>
<div class="hidden md:flex items-center gap-8">
<a class="font-body-md text-body-md uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors duration-300" href="{{ route('category') }}">Men</a>
<a class="font-body-md text-body-md uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors duration-300" href="{{ route('product') }}">Women</a>
<a class="font-body-md text-body-md uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors duration-300" href="{{ route('search') }}">Collections</a>
</div>
<div class="flex items-center gap-6">
<a href="{{ route('search') }}" class="material-symbols-outlined cursor-pointer text-primary hover:opacity-70 transition-opacity">search</a>
<a href="{{ route('cart') }}" class="material-symbols-outlined cursor-pointer text-primary hover:opacity-70 transition-opacity">shopping_bag</a>
<a href="{{ route('login') }}" class="material-symbols-outlined cursor-pointer text-primary hover:opacity-70 transition-opacity">person</a>
</div>
</nav>
</header>
<main class="flex-grow flex items-center justify-center px-margin-mobile py-section-gap pt-40">
<div class="grid grid-cols-1 md:grid-cols-2 max-w-[1000px] w-full bg-surface-container-lowest overflow-hidden border border-surface-variant whisper-shadow">
<div class="hidden md:block relative h-full min-h-[600px]">
<img alt="Craftsman at work" class="absolute inset-0 w-full h-full object-cover" data-alt="A close-up, high-resolution shot of a master craftsman's hands carefully stitching a piece of premium dark brown leather using a traditional needle and waxed thread. The setting is a sun-drenched, minimalist atelier with soft morning light illuminating the fine textures and natural grains of the material. The aesthetic is clean and editorial, featuring a warm cream background and muted earthy tones. The mood is serene and focused, emphasizing heritage and buy-it-for-life quality." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBaiQ6JmBetutZ1kJqg2_IyC8OAFANB8rhnFFXOsA5QQAece_7n1VrU28fH-rjWKDgvUp32lLkT2PNBsXh5XmoGYSpZTREwu5CJIHyvTYgfpLKw_cRTYrn40XeCrM6bU-FIDa73JHfLIf6fuRFvBQjjuno_-gByuZI6OggUZkM662sZpTrLVhp43EgOXCopkkzACKTirubBwo_GyVfeNstRvLPmv7OuARxRT51ixiIBoH_0S1SllbVXAXP4_c6VmLdjHD_DiEK9Uus"/>
<div class="absolute inset-0 bg-primary/5"></div>
<div class="absolute bottom-12 left-12 right-12">
<div class="border-l-2 border-secondary pl-6 py-2">
<p class="font-headline-sm text-headline-sm text-on-background italic mb-2">"Quality is never an accident; it is always the result of intelligent effort."</p>
<p class="font-label-caps text-label-caps text-secondary uppercase">The Craftsman's Note</p>
</div>
</div>
</div>
<div class="p-8 md:p-16 flex flex-col justify-center">
<div class="mb-10 text-center md:text-left">
<h1 class="font-headline-md text-headline-md text-primary mb-2">Begin Your Journey</h1>
<p class="font-body-md text-body-md text-on-surface-variant">Create an account to join our legacy of craftsmanship.</p>
</div>
<form class="space-y-8" method="POST" action="{{ route('register.submit') }}">
@csrf
@if($errors->any())
<div class="rounded-lg border border-danger/20 bg-danger/10 p-4 text-sm text-danger">
<ul class="list-disc list-inside space-y-1">
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif
<div class="relative">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block" for="name">Full Name</label>
<input id="name" name="name" value="{{ old('name') }}" class="w-full bg-transparent border-b border-outline-variant focus:border-primary py-3 outline-none transition-colors font-body-md text-body-md placeholder:text-outline-variant/50" placeholder="Elias Thorne" type="text" required />
</div>
<div class="relative">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block" for="email">Email Address</label>
<input id="email" name="email" value="{{ old('email') }}" class="w-full bg-transparent border-b border-outline-variant focus:border-primary py-3 outline-none transition-colors font-body-md text-body-md placeholder:text-outline-variant/50" placeholder="elias@heritage.com" type="email" required />
</div>
<div class="relative">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block" for="password">Password</label>
<input id="password" name="password" class="w-full bg-transparent border-b border-outline-variant focus:border-primary py-3 outline-none transition-colors font-body-md text-body-md placeholder:text-outline-variant/50" placeholder="••••••••" type="password" required />
</div>
<div class="relative">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block" for="password_confirmation">Confirm Password</label>
<input id="password_confirmation" name="password_confirmation" class="w-full bg-transparent border-b border-outline-variant focus:border-primary py-3 outline-none transition-colors font-body-md text-body-md placeholder:text-outline-variant/50" placeholder="••••••••" type="password" required />
</div>
<div class="pt-4">
<button class="w-full bg-primary text-on-primary py-4 px-8 font-label-caps text-label-caps uppercase tracking-widest hover:opacity-90 transition-opacity duration-300" type="submit">
Create Account
</button>
</div>
</form>
<div class="mt-12 pt-8 border-t-[0.5px] border-outline-variant text-center">
<p class="font-body-md text-body-md text-on-surface-variant">
Already have an account?
<a class="text-primary font-semibold underline underline-offset-4 decoration-1 hover:text-secondary transition-colors" href="{{ route('login') }}">Login here</a>
</p>
</div>
</div>
</div>
</main>
<footer class="bg-surface-container border-t-[0.5px] border-outline-variant">
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter px-margin-mobile md:px-margin-desktop py-section-gap max-w-container-max mx-auto">
<div>
<div class="font-headline-sm text-headline-sm text-primary mb-6">HERITAGE LEATHER</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xs">Crafting leather goods with a commitment to permanence, precision, and the quiet confidence of heritage quality.</p>
</div>
<div class="grid grid-cols-2 gap-8 md:col-span-2">
<div class="flex flex-col gap-4">
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="{{ route('home') }}">Our Story</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="{{ route('category') }}">Craftsmanship</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="{{ route('product') }}">Care Guide</a>
</div>
<div class="flex flex-col gap-4">
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="{{ route('search') }}">Journal</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="/contact">Privacy Policy</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="/contact">Shipping &amp; Returns</a>
</div>
</div>
</div>
<div class="px-margin-mobile md:px-margin-desktop pb-12 max-w-container-max mx-auto border-t-[0.5px] border-outline-variant pt-8">
<p class="font-body-md text-body-md text-on-surface-variant/60 text-center md:text-left">© 2024 Heritage Leather Craftsmen. Built for a Lifetime.</p>
</div>
</footer>
</body>
</html>
