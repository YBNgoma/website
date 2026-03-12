@extends('layouts.lms')

@section('title', 'Create Assignment')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('lms.classrooms.classwork', $classroom) }}" class="text-vc-grey-soft hover:text-vc-grey transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-serif font-bold text-vc-grey">New Assignment</h1>
    </div>

    <div class="card p-8">
        <form method="POST" action="{{ route('lms.assignments.store', $classroom) }}" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Title <span class="text-vc-red">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 focus:border-vc-red"
                       placeholder="e.g. Chapter 5 Review Questions">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Instructions</label>
                <textarea name="instructions" rows="6"
                          class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 resize-y"
                          placeholder="Describe the assignment…">{{ old('instructions') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Points</label>
                    <input type="number" name="points" value="{{ old('points', 100) }}" min="0" max="200"
                           class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Due date</label>
                    <input type="datetime-local" name="due_date" value="{{ old('due_date') }}"
                           class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Topic / Unit</label>
                <input type="text" name="topic" value="{{ old('topic') }}"
                       class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30"
                       placeholder="e.g. Unit 3 — Algebra">
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="allow_late" id="allow_late" value="1" checked class="rounded border-vc-silver accent-vc-red">
                <label for="allow_late" class="text-sm text-vc-grey-mid">Allow late submissions</label>
            </div>

            <div class="flex justify-end gap-3 pt-2 border-t border-vc-silver/60">
                <a href="{{ route('lms.classrooms.classwork', $classroom) }}"
                   class="px-7 py-3 border border-vc-silver text-vc-grey-mid text-sm font-bold rounded-2xl hover:bg-vc-off-white transition-colors">
                    Cancel
                </a>
                <button type="submit" class="btn-red text-sm px-7 py-3">
                    Post assignment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
