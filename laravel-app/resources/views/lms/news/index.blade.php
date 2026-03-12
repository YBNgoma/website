@extends('layouts.lms')

@section('title', 'School News — The Victory College LMS')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif font-bold text-vc-grey">School News</h1>
            <p class="text-vc-grey-soft text-sm mt-1">Latest announcements and updates from The Victory College</p>
        </div>
    </div>

    @if($news->isEmpty())
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <div class="w-16 h-16 bg-vc-off-white rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-vc-silver" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
        </div>
        <h3 class="text-lg font-serif font-bold text-vc-grey mb-2">No news yet</h3>
        <p class="text-vc-grey-soft text-sm">Check back soon for school announcements.</p>
    </div>
    @else
    <div class="space-y-6">
        @foreach($news as $article)
        <a href="{{ route('lms.news.show', $article) }}" class="card block overflow-hidden group hover:shadow-lg transition-all duration-200">
            <div class="flex gap-0">
                @if($article->image)
                <div class="w-40 flex-shrink-0 overflow-hidden">
                    <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                @else
                <div class="w-40 flex-shrink-0 bg-gradient-to-br from-vc-red/80 to-vc-grey flex items-center justify-center">
                    <svg class="w-10 h-10 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                @endif
                <div class="p-5 flex flex-col justify-between flex-1">
                    <div>
                        @if($article->category)
                        <span class="text-[10px] font-bold uppercase tracking-widest text-vc-red mb-2 block">{{ $article->category }}</span>
                        @endif
                        <h2 class="font-serif font-bold text-vc-grey text-lg leading-tight group-hover:text-vc-red transition-colors">{{ $article->title }}</h2>
                        <p class="text-vc-grey-soft text-sm mt-2 line-clamp-2">{{ Str::limit(strip_tags($article->content), 120) }}</p>
                    </div>
                    <p class="text-xs text-vc-grey-soft mt-3">{{ $article->published_at ? $article->published_at->format('F j, Y') : $article->created_at->format('F j, Y') }}</p>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    <div class="mt-8">{{ $news->links() }}</div>
    @endif
</div>
@endsection
