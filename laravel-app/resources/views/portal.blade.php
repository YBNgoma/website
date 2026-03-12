@extends('layouts.app')

@section('title', 'Portal — Victory College')

@section('content')

<section class="min-h-screen flex items-center justify-center bg-vc-grey py-24 px-4" style="background-image: linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px), linear-gradient(to right, rgba(255,255,255,0.02) 1px, transparent 1px); background-size: 48px 48px;">
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-vc-red/10 blur-3xl rounded-full"></div>
        <div class="absolute bottom-0 left-20 w-80 h-80 bg-vc-red/5 blur-3xl rounded-full"></div>
    </div>

    <div class="relative z-10 text-center max-w-2xl w-full">
        <span class="pill pill-white mb-8">Access Portal</span>
        <h1 class="text-6xl md:text-7xl font-serif font-bold text-white leading-tight mb-5">
            Choose your<br><span class="text-vc-red">Portal</span>
        </h1>
        <p class="text-vc-light/60 font-sans text-lg mb-12">Sign in to access your Victory College workspace.</p>

        <div class="grid sm:grid-cols-2 gap-5">
            {{-- Student LMS --}}
            <a href="{{ route('lms.login') }}"
               class="group bg-white/5 hover:bg-white/10 border border-white/10 hover:border-vc-red/40 rounded-3xl p-8 text-left transition-all duration-150 hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-vc-red/50 block">
                <div class="w-14 h-14 bg-vc-red rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-150">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="font-serif font-bold text-2xl text-white mb-2">Student Portal</h3>
                <p class="text-vc-light/50 text-sm leading-relaxed">Access classrooms, submit assignments, view grades, and download learning materials.</p>
                <div class="flex items-center gap-2 mt-6 text-vc-red text-sm font-bold">
                    Sign in as student
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </div>
            </a>

            {{-- Teacher / Admin --}}
            <a href="/admin"
               class="group bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/30 rounded-3xl p-8 text-left transition-all duration-150 hover:-translate-y-1 block">
                <div class="w-14 h-14 bg-vc-grey-mid rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-150">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>
                </div>
                <h3 class="font-serif font-bold text-2xl text-white mb-2">Teacher / Admin</h3>
                <p class="text-vc-light/50 text-sm leading-relaxed">Manage classrooms, post assignments, upload materials, and access the full admin dashboard.</p>
                <div class="flex items-center gap-2 mt-6 text-vc-light/60 text-sm font-bold">
                    Sign in as teacher
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </div>
            </a>
        </div>

        <p class="mt-10 text-vc-light/30 text-sm">
            <a href="/" class="hover:text-vc-light/60 transition-colors">← Back to Victory College</a>
        </p>
    </div>
</section>

@endsection
