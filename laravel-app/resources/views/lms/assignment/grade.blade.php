@extends('layouts.lms')

@section('title', 'Grade — ' . $assignment->title)

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center gap-4 mb-2">
        <a href="{{ route('lms.classrooms.classwork', $classroom) }}" class="text-vc-grey-soft hover:text-vc-grey transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-serif font-bold text-vc-grey">{{ $assignment->title }}</h1>
    </div>
    <p class="text-vc-grey-soft text-sm mb-8 ml-9">
        {{ $submissions->where('status','!=','assigned')->count() }} of {{ $enrolled->count() }} students submitted
        · {{ $assignment->points }} points
    </p>

    {{-- Stats bar --}}
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="card p-5 text-center">
            <p class="text-3xl font-serif font-bold text-vc-grey">{{ $submissions->where('status','turned_in')->count() + $submissions->where('status','returned')->count() }}</p>
            <p class="text-xs text-vc-grey-soft mt-1">Submitted</p>
        </div>
        <div class="card p-5 text-center">
            <p class="text-3xl font-serif font-bold text-vc-grey">{{ $submissions->where('status','returned')->count() }}</p>
            <p class="text-xs text-vc-grey-soft mt-1">Graded</p>
        </div>
        <div class="card p-5 text-center">
            <p class="text-3xl font-serif font-bold text-vc-grey">{{ $enrolled->count() - $submissions->where('status','turned_in')->count() - $submissions->where('status','returned')->count() }}</p>
            <p class="text-xs text-vc-grey-soft mt-1">Missing</p>
        </div>
    </div>

    {{-- Submissions table --}}
    <div class="card overflow-hidden">
        <div class="px-6 py-4 border-b border-vc-silver/60">
            <h3 class="font-bold text-vc-grey text-sm">All submissions</h3>
        </div>
        <div class="divide-y divide-vc-silver/40">
            @foreach($enrolled as $student)
            @php $sub = $submissions->firstWhere('user_id', $student->id); @endphp
            <div x-data="{open:false}" class="px-6 py-4">
                <div class="flex items-center gap-4 cursor-pointer" @click="open=!open">
                    <div class="w-9 h-9 rounded-full bg-vc-grey/10 flex items-center justify-center text-vc-grey font-bold text-sm flex-shrink-0">
                        {{ strtoupper(substr($student->name,0,1)) }}
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-vc-grey text-sm">{{ $student->name }}</p>
                        @if($sub)
                        <p class="text-xs text-vc-grey-soft">Submitted {{ $sub->submitted_at?->format('M j, g:i A') }}</p>
                        @else
                        <p class="text-xs text-vc-grey-soft italic">Not submitted</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        @if($sub)
                        <span class="pill {{ $sub->statusColor() }} text-[10px]">{{ $sub->statusLabel() }}</span>
                        @if($sub->grade !== null)
                        <span class="text-sm font-bold text-vc-grey">{{ $sub->grade }}/{{ $assignment->points }}</span>
                        @endif
                        @endif
                        <svg class="w-4 h-4 text-vc-grey-soft transition-transform" :class="open ? 'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                {{-- Expanded: submission details + grade form --}}
                <div x-show="open" x-transition class="mt-4 ml-13 pl-1">
                    @if($sub?->body)
                    <div class="bg-vc-off-white rounded-2xl p-5 mb-4 text-sm text-vc-grey-mid whitespace-pre-line leading-relaxed">
                        {{ $sub->body }}
                    </div>
                    @elseif($sub)
                    <p class="text-sm text-vc-grey-soft italic mb-4">No text response.</p>
                    @endif

                    @if($sub && !empty($sub->attachments))
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($sub->attachments as $path)
                        <a href="{{ Storage::url($path) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-vc-off-white border border-vc-silver rounded-full text-xs text-vc-grey hover:border-vc-red hover:text-vc-red transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            {{ basename($path) }}
                        </a>
                        @endforeach
                    </div>
                    @endif

                    @if($sub)
                    <form method="POST"
                          action="{{ route('lms.assignments.saveGrade', [$classroom, $assignment, $sub]) }}"
                          class="flex items-end gap-3 mt-2">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-1">Grade</label>
                            <input type="number" name="grade" value="{{ $sub->grade }}" min="0" max="{{ $assignment->points }}"
                                   class="w-24 px-3 py-2.5 border border-vc-silver rounded-xl text-vc-grey text-sm font-bold focus:outline-none focus:ring-2 focus:ring-vc-red/30"
                                   placeholder="—">
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-1">Feedback</label>
                            <input type="text" name="feedback" value="{{ $sub->feedback }}"
                                   class="w-full px-3 py-2.5 border border-vc-silver rounded-xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30"
                                   placeholder="Optional comment…">
                        </div>
                        <button type="submit" class="btn-red text-xs px-5 py-2.5">Return</button>
                    </form>
                    @else
                    <p class="text-xs text-vc-grey-soft mt-2 italic">Student has not submitted yet.</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
