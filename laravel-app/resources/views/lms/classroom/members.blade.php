@extends('layouts.lms')

@section('title', $classroom->name . ' — Members')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-serif font-bold text-vc-grey">Members</h2>
        @if($isTeacher)
        <div class="flex items-center gap-3">
            {{-- Class code chip --}}
            <div class="flex items-center gap-2 bg-vc-grey text-white px-4 py-2 rounded-xl text-sm">
                <span class="text-white/60 text-xs">Class Code</span>
                <span class="font-mono font-bold tracking-widest">{{ $classroom->join_code }}</span>
            </div>
        </div>
        @endif
    </div>

    {{-- Teacher --}}
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-4">
            <h3 class="font-bold text-vc-grey uppercase tracking-widest text-xs">Teacher</h3>
            <div class="flex-1 h-px bg-vc-silver/60"></div>
        </div>
        <div class="card p-5 flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-vc-red flex items-center justify-center text-white font-bold">
                {{ strtoupper(substr($classroom->teacher->name,0,1)) }}
            </div>
            <div>
                <p class="font-semibold text-vc-grey text-sm">{{ $classroom->teacher->name }}</p>
                <p class="text-vc-grey-soft text-xs">{{ $classroom->teacher->email }}</p>
            </div>
            <span class="ml-auto pill pill-red text-[10px]">Teacher</span>
        </div>
    </div>

    {{-- Students --}}
    <div>
        <div class="flex items-center gap-3 mb-4">
            <h3 class="font-bold text-vc-grey uppercase tracking-widest text-xs">
                Students ({{ $enrollments->where('role','student')->count() }})
            </h3>
            <div class="flex-1 h-px bg-vc-silver/60"></div>
        </div>
        <div class="space-y-3">
            @foreach($enrollments->where('role','student') as $enrollment)
            <div class="card p-5 flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-vc-grey/10 flex items-center justify-center text-vc-grey font-bold text-sm">
                    {{ strtoupper(substr($enrollment->user->name,0,1)) }}
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-vc-grey text-sm">{{ $enrollment->user->name }}</p>
                    <p class="text-vc-grey-soft text-xs">{{ $enrollment->user->email }}</p>
                </div>
                <span class="text-xs text-vc-grey-soft mr-2">{{ $enrollment->created_at->format('M j') }}</span>
                @if($isTeacher)
                <form method="POST" action="{{ route('lms.classrooms.members.remove', [$classroom, $enrollment]) }}"
                      onsubmit="return confirm('Remove {{ $enrollment->user->name }} from this class?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors p-1.5 rounded-lg hover:bg-red-50" title="Remove student">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
                @endif
            </div>
            @endforeach
            @if($enrollments->where('role','student')->isEmpty())
            <div class="card p-8 text-center">
                <p class="text-vc-grey-soft text-sm mb-2">No students enrolled yet.</p>
                <p class="text-sm">Share the class code: <span class="font-mono font-bold text-vc-grey bg-vc-off-white px-2 py-1 rounded">{{ $classroom->join_code }}</span></p>
            </div>
            @endif
        </div>
    </div>

    {{-- Danger zone (teacher only) --}}
    @if($isTeacher)
    <div class="mt-12 pt-8 border-t border-vc-silver/60">
        <h3 class="text-xs font-bold uppercase tracking-widest text-red-400 mb-4">Danger Zone</h3>
        <div class="card border border-red-100 p-5 flex items-center justify-between">
            <div>
                <p class="font-medium text-vc-grey text-sm">Delete this class</p>
                <p class="text-xs text-vc-grey-soft mt-0.5">Permanently removes the class, all assignments and submissions.</p>
            </div>
            <form method="POST" action="{{ route('lms.classrooms.destroy', $classroom) }}"
                  onsubmit="return confirm('DELETE {{ $classroom->name }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 text-sm font-bold text-red-600 border border-red-300 rounded-xl hover:bg-red-50 transition-colors">
                    Delete Class
                </button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
