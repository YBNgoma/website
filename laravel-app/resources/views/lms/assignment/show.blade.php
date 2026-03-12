@extends('layouts.lms')

@section('title', $assignment->title)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-start gap-6">

        {{-- Main column --}}
        <div class="flex-1">
            {{-- Assignment header --}}
            <div class="card p-8 mb-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-full bg-vc-red flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <div>
                        <h1 class="font-serif font-bold text-2xl text-vc-grey">{{ $assignment->title }}</h1>
                        <p class="text-vc-grey-soft text-xs mt-0.5">
                            {{ $assignment->createdBy->name }}
                            @if($assignment->due_date)
                                · Due <strong class="{{ $assignment->isPastDue() ? 'text-red-500' : 'text-vc-grey' }}">{{ $assignment->due_date->format('M j, Y') }}</strong>
                            @endif
                            · {{ $assignment->points }} points
                        </p>
                    </div>
                </div>
                <div class="border-t border-vc-silver/60 pt-6">
                    @if($assignment->instructions)
                    <p class="text-vc-grey-mid text-sm leading-relaxed whitespace-pre-line">{{ $assignment->instructions }}</p>
                    @else
                    <p class="text-vc-grey-soft text-sm italic">No additional instructions.</p>
                    @endif
                </div>
            </div>

            {{-- Teacher: view submissions button --}}
            @if($isTeacher)
            <a href="{{ route('lms.assignments.grade', [$classroom, $assignment]) }}"
               class="btn-red mb-6 inline-flex">
                View submissions &amp; grade
            </a>
            @endif
        </div>

        {{-- Right panel: your work --}}
        @if(!$isTeacher)
        <div class="w-72 flex-shrink-0 sticky top-20">
            <div class="card p-6">
                <h3 class="font-bold text-vc-grey text-sm mb-4">Your work</h3>

                @if($submission && in_array($submission->status, ['turned_in','returned']))
                <div class="mb-4">
                    <span class="pill {{ $submission->statusColor() }} text-xs mb-3 block w-fit">{{ $submission->statusLabel() }}</span>
                    @if($submission->grade !== null)
                    <p class="text-3xl font-serif font-bold text-vc-grey">{{ $submission->grade }}<span class="text-sm text-vc-grey-soft font-sans font-normal">/{{ $assignment->points }}</span></p>
                    @endif
                    @if($submission->feedback)
                    <p class="text-vc-grey-soft text-xs mt-2 italic">{{ $submission->feedback }}</p>
                    @endif
                </div>
                @endif

                <form method="POST" action="{{ route('lms.assignments.submit', [$classroom, $assignment]) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Text response</label>
                        <textarea name="body" rows="4" placeholder="Type your answer here…"
                                  class="w-full px-3 py-3 bg-vc-off-white border border-vc-silver rounded-xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 resize-none">{{ $submission?->body }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Attach files</label>
                        <input type="file" name="attachments[]" multiple
                               class="block w-full text-xs text-vc-grey-soft file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-vc-red/10 file:text-vc-red file:font-bold hover:file:bg-vc-red hover:file:text-white file:transition-colors">
                    </div>
                    @if($submission && in_array($submission->status, ['turned_in','returned']))
                    <form method="POST" action="{{ route('lms.assignments.unsubmit', [$classroom, $assignment]) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="w-full py-3 border border-vc-grey/20 text-vc-grey-mid text-sm font-bold rounded-2xl hover:border-vc-red hover:text-vc-red transition-colors">
                            Unsubmit
                        </button>
                    </form>
                    @endif
                    <button type="submit"
                            class="w-full py-3.5 bg-vc-red text-white text-sm font-bold rounded-2xl hover:bg-vc-red-dark transition-colors">
                        {{ ($submission && $submission->status !== 'assigned') ? 'Resubmit' : 'Turn in' }}
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
