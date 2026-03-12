@extends('layouts.lms')

@section('title', $classroom->name . ' — Stream')

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- Classroom banner --}}
    <div class="{{ $classroom->headerColor() }} rounded-3xl p-8 mb-8 relative overflow-hidden shadow-lg">
        <div class="absolute inset-0 bg-black/15"></div>
        <div class="absolute top-4 right-6 opacity-15">
            <svg class="w-28 h-28 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <div class="relative z-10">
            <h1 class="font-serif font-bold text-4xl text-white mb-2">{{ $classroom->name }}</h1>
            @if($classroom->section)<p class="text-white/70 text-sm">{{ $classroom->section }}</p>@endif
            @if($classroom->subject)<p class="text-white/60 text-xs mt-1">{{ $classroom->subject }}</p>@endif
            <p class="mt-4 text-white/50 text-xs font-mono">Join code: <span class="text-white/80 font-bold tracking-widest">{{ $classroom->join_code }}</span></p>
        </div>
    </div>

    {{-- Announcement composer --}}
    <div class="card p-4 mb-6 flex items-center gap-4" x-data="{open:false}">
        <div class="w-9 h-9 rounded-full bg-vc-red flex items-center justify-center text-white font-bold flex-shrink-0">
            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
        </div>
        <button @click="open=true"
                class="flex-1 text-left text-sm text-vc-grey-soft bg-vc-off-white rounded-full px-5 py-3 hover:bg-vc-silver/50 transition-colors">
            Announce something to your class…
        </button>

        {{-- Expanded form --}}
        <div x-show="open" @click.outside="open=false" x-transition
             class="fixed inset-0 bg-black/30 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6">
                <h3 class="font-bold text-lg text-vc-grey mb-4">Post announcement</h3>
                <form method="POST" action="{{ route('lms.announcements.store', $classroom) }}">
                    @csrf
                    <textarea name="body" rows="4" required placeholder="Share something with your class…"
                              class="w-full px-4 py-3 border border-vc-silver rounded-2xl text-vc-grey text-sm focus:outline-none focus:ring-2 focus:ring-vc-red/30 resize-none mb-4"></textarea>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="open=false"
                                class="px-6 py-2.5 text-sm font-bold text-vc-grey-mid border border-vc-silver rounded-full hover:bg-vc-off-white">Cancel</button>
                        <button type="submit" class="btn-red text-sm px-6 py-2.5">Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Stream items --}}
    <div class="space-y-4">
        @forelse($stream as $item)
        @if($item['type'] === 'announcement')
        @php $ann = $item['data']; @endphp
        <div class="card p-6">
            <div class="flex items-start gap-4">
                <div class="w-9 h-9 rounded-full bg-vc-grey flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($ann->user->name,0,1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="font-semibold text-vc-grey text-sm">{{ $ann->user->name }}</span>
                        <span class="text-vc-grey-soft text-xs">{{ $ann->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-vc-grey-mid text-sm leading-relaxed whitespace-pre-line">{{ $ann->body }}</p>
                </div>
                @if($isTeacher || $ann->user_id === Auth::id())
                <form method="POST" action="{{ route('lms.announcements.destroy', [$classroom, $ann]) }}" onsubmit="return confirm('Delete this announcement?')">
                    @csrf @method('DELETE')
                    <button class="text-vc-grey-soft hover:text-vc-red transition-colors" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
                @endif
            </div>
        </div>

        @elseif($item['type'] === 'assignment')
        @php $asgn = $item['data']; @endphp
        <a href="{{ route('lms.assignments.show', [$classroom, $asgn]) }}" class="card p-6 flex items-center gap-5 group block">
            <div class="w-10 h-10 rounded-full bg-vc-red/10 flex items-center justify-center flex-shrink-0 group-hover:bg-vc-red group-hover:text-white transition-colors">
                <svg class="w-5 h-5 text-vc-red group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-vc-grey text-sm group-hover:text-vc-red transition-colors">{{ $asgn->title }}</p>
                <p class="text-vc-grey-soft text-xs mt-0.5">{{ $asgn->createdBy->name }} · {{ $asgn->created_at->diffForHumans() }}</p>
            </div>
            <div class="text-right flex-shrink-0">
                @if($asgn->due_date)
                <p class="text-xs text-vc-grey-soft">Due {{ $asgn->due_date->format('M j') }}</p>
                @endif
                <p class="text-xs font-bold text-vc-red">{{ $asgn->points }} pts</p>
            </div>
        </a>
        @endif
        @empty
        <div class="text-center py-16 text-vc-grey-soft">
            <svg class="w-12 h-12 mx-auto mb-3 text-vc-silver" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
            <p class="text-sm">Nothing posted yet. Start the conversation!</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
