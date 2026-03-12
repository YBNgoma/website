<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Victory College — An Oasis of Innovation & Excellence')</title>
    <meta name="description" content="Victory College — Zimbabwe's premier institution of innovation, character, and academic excellence.">

    <!-- Google Fonts: Inter + Syne -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Syne:wght@500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Syne:wght@500;600;700;800&display=swap" rel="stylesheet"></noscript>

    <!-- Styles & Scripts -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-vc-off-white text-vc-grey-mid font-sans antialiased">

    <!-- ── Navigation ──────────────────────────────────────────── -->
    <nav class="fixed top-0 inset-x-0 z-50 glass" x-data="{ open: false }">
        <div class="container flex items-center justify-between py-4">

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2">
                <span class="w-8 h-8 bg-vc-red rounded-lg flex items-center justify-center">
                    <span class="text-white font-serif font-bold text-sm">V</span>
                </span>
                <span class="font-serif font-bold text-xl text-vc-grey tracking-tight">Victory<span class="text-vc-red">College</span></span>
            </a>

            <!-- Desktop Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold uppercase tracking-widest text-vc-grey-mid">
                <a href="/about"      class="hover:text-vc-red transition-colors duration-200">About</a>
                <a href="/academics"  class="hover:text-vc-red transition-colors duration-200">Academics</a>
                <a href="/campus"     class="hover:text-vc-red transition-colors duration-200">Campus</a>
                <a href="/admissions" class="hover:text-vc-red transition-colors duration-200">Admissions</a>
                <a href="/clubs"      class="hover:text-vc-red transition-colors duration-200">Clubs</a>
            </div>

            <!-- Portal CTA -->
            <div class="flex items-center gap-3">
                <a href="/portal" class="btn-red text-sm px-6 py-2.5">
                    Portal
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>

                <!-- Hamburger (mobile) -->
                <button @click="open = !open" class="md:hidden p-2 rounded-lg hover:bg-vc-silver/60 transition-colors" aria-label="Menu">
                    <svg class="w-5 h-5 text-vc-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="open"  stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="open" x-transition class="md:hidden border-t border-vc-silver/60 bg-white">
            <div class="container py-4 flex flex-col gap-4 text-sm font-semibold uppercase tracking-widest text-vc-grey-mid">
                <a href="/about"      class="hover:text-vc-red transition-colors" @click="open=false">About</a>
                <a href="/academics"  class="hover:text-vc-red transition-colors" @click="open=false">Academics</a>
                <a href="/campus"     class="hover:text-vc-red transition-colors" @click="open=false">Campus</a>
                <a href="/admissions" class="hover:text-vc-red transition-colors" @click="open=false">Admissions</a>
                <a href="/clubs"      class="hover:text-vc-red transition-colors" @click="open=false">Clubs</a>
            </div>
        </div>
    </nav>

    <!-- ── Content ─────────────────────────────────────────────── -->
    <main>
        @yield('content')
    </main>

    <!-- ── Footer ──────────────────────────────────────────────── -->
    <footer class="bg-vc-grey text-white py-20">
        <div class="container">
            <div class="grid md:grid-cols-4 gap-12 pb-16 border-b border-white/10">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-8 h-8 bg-vc-red rounded-lg flex items-center justify-center">
                            <span class="text-white font-serif font-bold text-sm">V</span>
                        </span>
                        <span class="font-serif font-bold text-xl tracking-tight">Victory<span class="text-vc-red">College</span></span>
                    </div>
                    <p class="text-vc-light text-sm leading-relaxed max-w-xs mb-8">
                        An Oasis of Innovation and Excellence, shaping visionary leaders through character, discipline, and technology.
                    </p>
                    <!-- Social Icons -->
                    <div class="flex gap-3">
                        <a href="#" class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center hover:bg-vc-red hover:border-vc-red transition-all duration-300">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center hover:bg-vc-red hover:border-vc-red transition-all duration-300">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-vc-red mb-5">Quick Links</h4>
                    <ul class="space-y-3 text-vc-light text-sm">
                        <li><a href="/admissions" class="hover:text-white transition-colors">Admissions</a></li>
                        <li><a href="/academics"  class="hover:text-white transition-colors">Academics</a></li>
                        <li><a href="/campus"     class="hover:text-white transition-colors">Campus Life</a></li>
                        <li><a href="#"           class="hover:text-white transition-colors">News &amp; Events</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-vc-red mb-5">Contact</h4>
                    <address class="text-vc-light text-sm not-italic space-y-2">
                        <p>123 Excellence Blvd</p>
                        <p>Harare, Zimbabwe</p>
                        <a href="mailto:info@victorycollege.co.zw" class="hover:text-white transition-colors">info@victorycollege.co.zw</a>
                    </address>
                </div>
            </div>

            <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-vc-light">
                <p>© {{ date('Y') }} Victory College. All rights reserved.</p>
                <p>Built with innovation. Powered by excellence.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
