@extends('layouts.lms')

@section('title', $news->title . ' — The Victory College LMS')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('lms.news') }}" class="text-sm text-vc-grey-soft hover:text-vc-red transition-colors flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to News
        </a>
    </div>

    @if($news->category)
    <span class="text-[10px] font-bold uppercase tracking-widest text-vc-red">{{ $news->category }}</span>
    @endif
    <h1 class="font-serif font-bold text-3xl text-vc-grey mt-2 mb-3 leading-tight">{{ $news->title }}</h1>
    <p class="text-sm text-vc-grey-soft mb-8">
        Published {{ $news->published_at ? $news->published_at->format('F j, Y') : $news->created_at->format('F j, Y') }}
    </p>

    @if($news->image)
    <div class="rounded-2xl overflow-hidden mb-8 aspect-video">
        <img src="{{ $news->image }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
    </div>
    @endif

    <article class="prose prose-sm max-w-none text-vc-grey-mid leading-relaxed">
        {!! nl2br(e($news->content)) !!}
    </article>
</div>
@endsection
