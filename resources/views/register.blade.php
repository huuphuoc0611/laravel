@extends('layouts.master')

@section('title', 'Register | Heritage Leather')

@section('content')
<main class="flex-grow flex items-center justify-center px-margin-mobile py-section-gap pt-40">
        <div class="grid grid-cols-1 md:grid-cols-2 max-w-[1000px] w-full bg-surface-container-lowest overflow-hidden border border-surface-variant whisper-shadow">
                <div class="hidden md:block relative h-full min-h-[600px]">
                        <img alt="Craftsman at work" class="absolute inset-0 w-full h-full object-cover" data-alt="A close-up, high-resolution shot of a master craftsman's hands carefully stitching a piece of premium dark brown leather using a traditional needle and waxed thread. The setting is a sun-drenched, minimalist atelier with soft morning light illuminating the fine textures and natural grains of the material. The aesthetic is clean and editorial, featuring a warm cream background and muted earthy tones. The mood is serene and focused, emphasizing heritage and buy-it-for-life quality." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBaiQ6JmBetutZ1kJqg2_IyC8OAFANB8rhnFFXOsA5QQAece_7n1VrU28fH-rjWKDgvUp32lLkT2PNBsXh5XmoGYSpZTREwu5CJIHyvTYgfpLKw_cRTYrn40XeCrM6bU-FIDa73JHfLIf6fuRFvBQjjuno_-gByuZI6OggUZkM662sZpTrLVhp43EgOXCopkkzACKTirubBwo_GyVfeNstRvLPmv7OuARxRT51ixiIBoH_0S1SllbVXAXP4_c6VmLdjHD_DiEK9Uus" />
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
                        <form class="space-y-8">
                                <div class="relative">
                                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block">Full Name</label>
                                        <input class="w-full bg-transparent border-b border-outline-variant focus:border-primary py-3 outline-none transition-colors font-body-md text-body-md placeholder:text-outline-variant/50" placeholder="Elias Thorne" type="text" />
                                </div>
                                <div class="relative">
                                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block">Email Address</label>
                                        <input class="w-full bg-transparent border-b border-outline-variant focus:border-primary py-3 outline-none transition-colors font-body-md text-body-md placeholder:text-outline-variant/50" placeholder="elias@heritage.com" type="email" />
                                </div>
                                <div class="relative">
                                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-2 block">Password</label>
                                        <input class="w-full bg-transparent border-b border-outline-variant focus:border-primary py-3 outline-none transition-colors font-body-md text-body-md placeholder:text-outline-variant/50" placeholder="••••••••" type="password" />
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
                                        <a class="text-primary font-semibold underline underline-offset-4 decoration-1 hover:text-secondary transition-colors" href="#">Login here</a>
                                </p>
                        </div>
                </div>
        </div>
</main>
@endsection