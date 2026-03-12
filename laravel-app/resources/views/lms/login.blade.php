<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Victory LMS — Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-vc-grey font-sans antialiased flex items-center justify-center p-4" style="background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px), linear-gradient(to right, rgba(255,255,255,0.02) 1px, transparent 1px); background-size: 48px 48px;">

    <div class="absolute top-0 left-0 w-full h-full pointer-events-none overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-vc-red/10 blur-3xl rounded-full"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-vc-red/5 blur-3xl rounded-full"></div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-10">
            <a href="/" class="inline-flex items-center gap-3">
                <span class="w-10 h-10 bg-vc-red rounded-xl flex items-center justify-center">
                    <span class="text-white font-serif font-bold text-lg">V</span>
                </span>
                <span class="font-serif font-bold text-2xl text-white tracking-tight">Victory<span class="text-vc-red">LMS</span></span>
            </a>
            <p class="mt-3 text-vc-light/50 text-sm">Sign in to access your classroom</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <h1 class="text-2xl font-serif font-bold text-vc-grey mb-6">Welcome back</h1>

            @if($errors->any())
            <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-2xl text-red-600 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('lms.login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 focus:border-vc-red transition-all"
                           placeholder="you@victorycollege.co.zw">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Password</label>
                    <input type="password" name="password" required autocomplete="current-password"
                           class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 focus:border-vc-red transition-all"
                           placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-vc-grey-mid cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-vc-silver accent-vc-red">
                        Remember me
                    </label>
                </div>
                <button type="submit" class="w-full btn-red py-4 rounded-2xl text-sm justify-center">
                    Sign In
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </button>
            </form>
        </div>

        <p class="text-center mt-6 text-sm text-vc-light/40">
            <a href="/" class="hover:text-vc-light/70 transition-colors">← Back to Victory College website</a>
        </p>
    </div>
</body>
</html>
