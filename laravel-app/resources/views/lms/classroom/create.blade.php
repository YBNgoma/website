@extends('layouts.lms')

@section('title', 'Create Classroom')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('lms.dashboard') }}" class="text-vc-grey-soft hover:text-vc-grey transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-serif font-bold text-vc-grey">Create a New Classroom</h1>
    </div>

    <div class="card p-8">
        <form method="POST" action="{{ route('lms.classrooms.store') }}" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Class name <span class="text-vc-red">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 focus:border-vc-red"
                       placeholder="e.g. Mathematics Form 3">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Section</label>
                    <input type="text" name="section" value="{{ old('section') }}"
                           class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30"
                           placeholder="e.g. Block A">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}"
                           class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30"
                           placeholder="e.g. Mathematics">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-2">Room / Location</label>
                <input type="text" name="room" value="{{ old('room') }}"
                       class="w-full px-4 py-3.5 bg-vc-off-white border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30"
                       placeholder="e.g. Room 14">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-vc-grey-soft mb-3">Theme color</label>
                <div class="flex gap-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="color" value="red" checked class="accent-vc-red">
                        <span class="w-6 h-6 rounded-full bg-vc-red border-2 border-white shadow"></span>
                        <span class="text-sm text-vc-grey-mid">Red</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="color" value="grey" class="accent-vc-red">
                        <span class="w-6 h-6 rounded-full bg-vc-grey border-2 border-white shadow"></span>
                        <span class="text-sm text-vc-grey-mid">Grey</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="color" value="slate" class="accent-vc-red">
                        <span class="w-6 h-6 rounded-full bg-slate-600 border-2 border-white shadow"></span>
                        <span class="text-sm text-vc-grey-mid">Slate</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2 border-t border-vc-silver/60">
                <a href="{{ route('lms.dashboard') }}"
                   class="px-7 py-3 border border-vc-silver text-vc-grey-mid text-sm font-bold rounded-2xl hover:bg-vc-off-white transition-colors">
                    Cancel
                </a>
                <button type="submit" class="btn-red text-sm px-7 py-3">
                    Create classroom
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
