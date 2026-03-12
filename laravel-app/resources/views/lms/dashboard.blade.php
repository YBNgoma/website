@extends('layouts.lms')

@section('title', 'My Classrooms — VictoryLMS')

@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif font-bold text-vc-grey">My Classrooms</h1>
            <p class="text-vc-grey-soft text-sm mt-1">
                Welcome back, <span class="font-medium text-vc-grey">{{ Auth::user()->name }}</span>
                <span class="ml-2 pill pill-{{ in_array(Auth::user()->role, ['teacher','admin']) ? 'red' : 'grey' }}">
                    {{ ucfirst(Auth::user()->role ?? 'student') }}
                </span>
            </p>
        </div>
        <div class="flex gap-3">
            @if(in_array(Auth::user()->role ?? '', ['teacher','admin']))
            <a href="{{ route('lms.classrooms.create') }}" class="btn-red text-sm px-5 py-2.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create class
            </a>
            @else
            <button onclick="document.getElementById('joinModal').classList.remove('hidden')"
                    class="btn-red text-sm px-5 py-2.5">
                Join class
            </button>
            @endif
        </div>
    </div>

    {{-- Classrooms grid --}}
    @if($classrooms->isEmpty())
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <div class="w-20 h-20 bg-vc-off-white rounded-full flex items-center justify-center mb-5">
            <svg class="w-10 h-10 text-vc-silver" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <h3 class="text-lg font-serif font-bold text-vc-grey mb-2">No classrooms yet</h3>
        <p class="text-vc-grey-soft text-sm">
            @if(in_array(Auth::user()->role ?? '', ['teacher','admin']))
                Create your first classroom to get started.
            @else
                Ask your teacher for the class code and join a classroom.
            @endif
        </p>
    </div>
    @else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($classrooms as $cls)
        <a href="{{ route('lms.classrooms.stream', $cls) }}"
           class="card overflow-hidden group flex flex-col">
            {{-- Header banner --}}
            <div class="{{ $cls->headerColor() }} h-28 relative flex flex-col justify-end p-5">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="absolute top-4 right-4 opacity-20">
                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="relative font-serif font-bold text-xl text-white leading-tight">{{ $cls->name }}</h3>
                @if($cls->section)
                <p class="relative text-white/70 text-xs mt-1">{{ $cls->section }}</p>
                @endif
            </div>

            {{-- Body --}}
            <div class="p-5 flex-1 flex flex-col">
                @if($cls->subject)
                <p class="text-sm text-vc-grey-soft mb-2">{{ $cls->subject }}</p>
                @endif
                <div class="mt-auto pt-4 border-t border-vc-silver/60 flex items-center justify-between text-xs text-vc-grey-soft">
                    <span>{{ $cls->teacher->name }}</span>
                    <span class="font-mono bg-vc-off-white px-2 py-1 rounded text-vc-grey font-medium">{{ $cls->join_code }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif
</div>

{{-- Join class modal (student) --}}
@if(!in_array(Auth::user()->role ?? '', ['teacher','admin']))
<div id="joinModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8">
        <h2 class="font-serif text-2xl font-bold text-vc-grey mb-2">Join a classroom</h2>
        <p class="text-vc-grey-soft text-sm mb-6">Ask your teacher for the class code, then enter it here.</p>
        <form method="POST" action="{{ route('lms.classrooms.join') }}" class="space-y-4">
            @csrf
            <input type="text" name="join_code" placeholder="Class code (e.g. AX72KLP)" maxlength="8"
                   class="w-full px-4 py-3.5 border border-vc-silver rounded-2xl text-vc-grey font-mono uppercase tracking-widest text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 focus:border-vc-red">
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('joinModal').classList.add('hidden')"
                        class="flex-1 py-3 rounded-2xl border border-vc-silver text-vc-grey-mid text-sm font-bold hover:bg-vc-off-white transition-colors">Cancel</button>
                <button type="submit" class="flex-1 py-3 rounded-2xl bg-vc-red text-white text-sm font-bold hover:bg-vc-red-dark transition-colors">Join</button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection
