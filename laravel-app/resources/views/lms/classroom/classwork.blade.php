@extends('layouts.lms')

@section('title', $classroom->name . ' — Classwork')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-serif font-bold text-vc-grey">Classwork</h2>
        @if($isTeacher)
        <a href="{{ route('lms.assignments.create', $classroom) }}" class="btn-red text-sm px-5 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create assignment
        </a>
        @endif
    </div>

    @forelse($assignments->sortKeys() as $topic => $group)
    <div class="mb-8">
        {{-- Topic header --}}
        <div class="flex items-center gap-3 mb-4">
            <h3 class="font-serif font-bold text-vc-grey text-lg">{{ $topic }}</h3>
            <div class="flex-1 h-px bg-vc-silver/60"></div>
        </div>

        <div class="space-y-3">
            @foreach($group as $asgn)
            <div class="card p-5 flex items-center gap-4">
                <div class="w-9 h-9 rounded-full bg-vc-red/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-vc-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-vc-grey text-sm">{{ $asgn->title }}</p>
                    @if($asgn->due_date)
                    <p class="text-xs text-vc-grey-soft mt-0.5">Due {{ $asgn->due_date->format('M j, Y \a\t g:i A') }}</p>
                    @else
                    <p class="text-xs text-vc-grey-soft mt-0.5">No due date</p>
                    @endif
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <span class="text-xs font-bold text-vc-red">{{ $asgn->points }} pts</span>
                    @if($isTeacher)
                    <span class="text-xs text-vc-grey-soft">{{ $asgn->submissions->where('status','turned_in')->count() + $asgn->submissions->where('status','returned')->count() }}/{{ $classroom->enrollments->count() }} submitted</span>
                    <a href="{{ route('lms.assignments.grade', [$classroom, $asgn]) }}"
                       class="px-4 py-1.5 text-xs font-bold border border-vc-grey/20 text-vc-grey rounded-full hover:border-vc-red hover:text-vc-red transition-colors">
                        Grade
                    </a>
                    @else
                    @php $sub = $asgn->submissionFor(Auth::id()); @endphp
                    @if($sub)
                    <span class="pill {{ $sub->statusColor() }} text-[10px]">{{ $sub->statusLabel() }}</span>
                    @endif
                    @endif
                    <a href="{{ route('lms.assignments.show', [$classroom, $asgn]) }}"
                       class="px-4 py-1.5 text-xs font-bold bg-vc-red/10 text-vc-red rounded-full hover:bg-vc-red hover:text-white transition-colors">
                        Open
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="text-center py-20">
        <p class="text-vc-grey-soft">No assignments yet.
            @if($isTeacher) Click <strong>Create assignment</strong> above to get started. @endif
        </p>
    </div>
    @endforelse
</div>
@endsection
