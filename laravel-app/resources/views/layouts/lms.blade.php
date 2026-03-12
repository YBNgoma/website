<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'The Victory College LMS')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Syne:wght@500;600;700;800&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-vc-off-white text-vc-grey-mid font-sans antialiased" x-data="{ mobileSidebar: false }">

{{-- ── Top Bar ──────────────────────────────────────────────── --}}
<header class="fixed top-0 inset-x-0 z-50 h-14 bg-vc-grey border-b border-white/5 flex items-center px-4 gap-4">
    {{-- Hamburger (mobile) --}}
    <button @click="mobileSidebar = !mobileSidebar" class="md:hidden text-white/70 hover:text-white transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- Logo --}}
    <a href="{{ route('lms.dashboard') }}" class="flex items-center gap-2 flex-shrink-0">
        <span class="w-7 h-7 bg-vc-red rounded-md flex items-center justify-center">
            <span class="text-white font-serif font-bold text-xs">V</span>
        </span>
        <span class="font-serif font-bold text-base text-white hidden sm:block tracking-tight">Victory<span class="text-vc-red/80">LMS</span></span>
    </a>

    {{-- Classroom name (if set) --}}
    @isset($classroom)
    <div class="flex items-center gap-2 ml-2 text-white/70 text-sm">
        <span class="hidden sm:block">/</span>
        <span class="font-medium text-white">{{ $classroom->name }}</span>
    </div>
    @endisset

    <div class="flex-1"></div>

    {{-- Teacher: create classroom --}}
    @auth
    @if(in_array(Auth::user()->role, ['teacher','admin']))
    <a href="{{ route('lms.classrooms.create') }}"
       class="hidden md:flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-white/60 hover:text-white transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Class
    </a>
    @endif

    {{-- User menu --}}
    <div class="flex items-center gap-3" x-data="{open:false}">
        <button @click="open=!open" class="w-8 h-8 rounded-full bg-vc-red flex items-center justify-center text-white font-bold text-sm">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </button>
        <div x-show="open" @click.outside="open=false" x-transition
             class="absolute top-14 right-4 bg-white rounded-xl shadow-xl border border-vc-silver/60 w-56 py-2 z-50">
            <div class="px-4 py-2 border-b border-vc-silver">
                <p class="text-xs font-semibold text-vc-grey">{{ Auth::user()->name }}</p>
                <p class="text-xs text-vc-grey-soft truncate">{{ Auth::user()->email }}</p>
                <span class="text-[10px] font-bold uppercase tracking-widest text-vc-red">{{ ucfirst(Auth::user()->role ?? 'student') }}</span>
            </div>
            @if(Auth::user()->role === 'admin')
            <a href="/admin" class="w-full text-left px-4 py-2 text-sm text-vc-grey hover:bg-vc-off-white transition-colors flex items-center gap-2">
                <svg class="w-4 h-4 text-vc-grey-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Admin Panel
            </a>
            @endif
            <form method="POST" action="{{ route('lms.logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-vc-grey hover:bg-vc-off-white transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4 text-vc-grey-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Sign out
                </button>
            </form>
        </div>
    </div>
    @endauth
</header>

{{-- ── Sidebar + Content ─────────────────────────────────────── --}}
<div class="flex pt-14 min-h-screen">

    {{-- Desktop Sidebar --}}
    <aside class="hidden md:flex flex-col w-64 fixed top-14 bottom-0 bg-white border-r border-vc-silver/60 overflow-y-auto">
        <nav class="p-4 space-y-1">
            {{-- Home --}}
            <a href="{{ route('lms.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('lms.dashboard') ? 'bg-vc-red/10 text-vc-red' : 'text-vc-grey-mid hover:bg-vc-off-white hover:text-vc-grey' }} transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Home
            </a>

            {{-- News --}}
            <a href="{{ route('lms.news') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('lms.news*') ? 'bg-vc-red/10 text-vc-red' : 'text-vc-grey-mid hover:bg-vc-off-white hover:text-vc-grey' }} transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                News
            </a>

            {{-- Calendar --}}
            <a href="{{ route('lms.calendar') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('lms.calendar') ? 'bg-vc-red/10 text-vc-red' : 'text-vc-grey-mid hover:bg-vc-off-white hover:text-vc-grey' }} transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Calendar
            </a>

            {{-- Classroom tabs (when inside a classroom) --}}
            @isset($classroom)
            <div class="pt-4 pb-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-vc-grey-soft mb-2">{{ $classroom->name }}</p>
                <a href="{{ route('lms.classrooms.stream', $classroom) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('lms.classrooms.stream') ? 'bg-vc-red/10 text-vc-red' : 'text-vc-grey-mid hover:bg-vc-off-white hover:text-vc-grey' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    Stream
                </a>
                <a href="{{ route('lms.classrooms.classwork', $classroom) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('lms.classrooms.classwork','lms.assignments.*') ? 'bg-vc-red/10 text-vc-red' : 'text-vc-grey-mid hover:bg-vc-off-white hover:text-vc-grey' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Classwork
                </a>
                <a href="{{ route('lms.classrooms.members', $classroom) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('lms.classrooms.members') ? 'bg-vc-red/10 text-vc-red' : 'text-vc-grey-mid hover:bg-vc-off-white hover:text-vc-grey' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Members
                </a>
                @if(isset($isTeacher) && $isTeacher)
                <a href="{{ route('lms.classrooms.marklist', $classroom) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('lms.classrooms.marklist') ? 'bg-vc-red/10 text-vc-red' : 'text-vc-grey-mid hover:bg-vc-off-white hover:text-vc-grey' }} transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Marklist
                </a>
                @endif
            </div>
            @endisset
        </nav>
    </aside>

    {{-- Mobile sidebar overlay --}}
    <div x-show="mobileSidebar" @click="mobileSidebar=false"
         class="fixed inset-0 bg-black/30 z-40 md:hidden" x-transition.opacity></div>
    <aside x-show="mobileSidebar" x-transition:enter="transform transition-transform duration-200"
           x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transform transition-transform duration-200"
           x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
           class="fixed top-14 bottom-0 left-0 w-64 bg-white border-r border-vc-silver/60 z-50 md:hidden overflow-y-auto p-4 space-y-1">
        <a href="{{ route('lms.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-vc-grey-mid hover:bg-vc-off-white" @click="mobileSidebar=false">Home</a>
        <a href="{{ route('lms.news') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-vc-grey-mid hover:bg-vc-off-white" @click="mobileSidebar=false">News</a>
        <a href="{{ route('lms.calendar') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-vc-grey-mid hover:bg-vc-off-white" @click="mobileSidebar=false">Calendar</a>
        @isset($classroom)
        <a href="{{ route('lms.classrooms.stream', $classroom) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-vc-grey-mid hover:bg-vc-off-white" @click="mobileSidebar=false">Stream</a>
        <a href="{{ route('lms.classrooms.classwork', $classroom) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-vc-grey-mid hover:bg-vc-off-white" @click="mobileSidebar=false">Classwork</a>
        <a href="{{ route('lms.classrooms.members', $classroom) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-vc-grey-mid hover:bg-vc-off-white" @click="mobileSidebar=false">Members</a>
        @if(isset($isTeacher) && $isTeacher)
        <a href="{{ route('lms.classrooms.marklist', $classroom) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-vc-grey-mid hover:bg-vc-off-white" @click="mobileSidebar=false">Marklist</a>
        @endif
        @endisset
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 md:ml-64 p-6 md:p-8 overflow-x-hidden">
        {{-- Flash messages --}}
        @if(session('success'))
        <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        @endif
        @if($errors->any())
        <div class="mb-6 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
        @endif

        @yield('content')
    </main>
</div>

@livewireScripts
@stack('scripts')
</body>
</html>

