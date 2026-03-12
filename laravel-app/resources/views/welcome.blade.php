@extends('layouts.app')

@section('title', 'Victory College — An Oasis of Innovation & Excellence')

@section('content')

{{-- ══ HERO ══════════════════════════════════════════════════════ --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-vc-grey">
    {{-- Subtle red radial glow --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-[700px] h-[700px] rounded-full bg-vc-red/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] rounded-full bg-vc-red/5 blur-3xl"></div>
    </div>

    {{-- Grid overlay --}}
    <div class="absolute inset-0 opacity-[0.04]"
         style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(to right, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>

    <div class="container relative z-10 text-center py-32 animate-fade-in">
        <span class="pill pill-white mb-8">
            <span class="w-1.5 h-1.5 rounded-full bg-vc-red inline-block"></span>
            Est. 2024 — Excellence in Education
        </span>

        <h1 class="text-6xl md:text-8xl xl:text-9xl text-white leading-[0.95] mb-8">
            An Oasis of<br>
            <span class="text-gradient">Innovation</span><br>
            <span class="text-vc-light/70">&amp; Character</span>
        </h1>

        <p class="text-lg md:text-xl text-vc-light/60 max-w-2xl mx-auto mb-14 font-sans font-light leading-relaxed">
            Shaping visionary leaders through a blend of heritage, technology,<br class="hidden md:block"> and uncompromising discipline.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/admissions" class="btn-red text-sm">
                Apply for 2026
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            <a href="/about" class="btn-outline text-sm">
                Our Story
            </a>
        </div>

        {{-- Stats row --}}
        <div class="mt-24 grid grid-cols-2 md:grid-cols-4 gap-px bg-white/10 rounded-2xl overflow-hidden">
            @foreach([['2026', 'Establishing Class'], ['96%', 'Pass Rate'], ['30+', 'Programmes'], ['1:15', 'Staff Ratio']] as [$num, $label])
            <div class="bg-white/5 py-8 px-6 hover:bg-white/10 transition-colors">
                <p class="font-serif text-4xl font-bold text-white mb-1">{{ $num }}</p>
                <p class="text-vc-light/50 text-xs uppercase tracking-widest">{{ $label }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Scroll cue --}}
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-float">
        <div class="w-6 h-10 rounded-full border border-white/20 flex items-start justify-center pt-2">
            <div class="w-1 h-2.5 bg-white/40 rounded-full"></div>
        </div>
    </div>
</section>

{{-- ══ DISCOVER / BENTO ══════════════════════════════════════════ --}}
<section class="section bg-vc-off-white">
    <div class="container">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div>
                <span class="pill pill-red mb-4">What we offer</span>
                <h2 class="section-title">Discover<br><span class="text-vc-red">Victory</span></h2>
            </div>
            <p class="section-sub text-base md:text-lg">
                Explore what makes our community the premier choice for holistic development and lifelong leadership.
            </p>
        </div>

        <div class="bento-grid">
            {{-- Large: Academics --}}
            <div class="bento-item md:col-span-2 bg-white border border-vc-silver/70 shadow-sm flex flex-col justify-between group cursor-pointer">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-vc-red mb-3 block">Curriculum</span>
                    <h3 class="text-3xl text-vc-grey mb-4 group-hover:text-vc-red transition-colors">Academic Excellence</h3>
                    <p class="text-vc-grey-soft text-sm leading-relaxed max-w-sm">
                        International standards fused with local wisdom — STEM, Humanities, and the Arts, all under one roof.
                    </p>
                </div>
                <div class="mt-8 h-44 bg-vc-off-white rounded-2xl flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-vc-red/5 to-transparent"></div>
                    <div class="grid grid-cols-3 gap-3 px-6 w-full">
                        @foreach(['STEM', 'Arts', 'Leadership', 'Sports', 'Debate', 'Tech'] as $tag)
                        <span class="bg-white border border-vc-silver text-vc-grey text-xs font-bold px-3 py-1.5 rounded-full text-center">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Tall: Character --}}
            <div class="bento-item bg-vc-grey text-white flex flex-col justify-end md:row-span-2 group">
                <div class="mb-4 text-vc-red opacity-30">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 11.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM12 14c-5.33 0-8 2.67-8 4v1h16v-1c0-1.33-2.67-4-8-4z"/></svg>
                </div>
                <h3 class="text-3xl mb-4 text-vc-red">Character<br>First</h3>
                <p class="text-vc-light/60 text-sm leading-relaxed mb-8">
                    Beyond the classroom, we instill values of integrity, respect, and servant leadership.
                </p>
                <ul class="space-y-2.5">
                    @foreach(['Mentorship Programs', 'Community Service', 'Honor Code', 'Spiritual Formation'] as $item)
                    <li class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-widest text-vc-light/80">
                        <span class="w-1.5 h-1.5 rounded-full bg-vc-red flex-shrink-0"></span>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Wide: Tech --}}
            <div class="bento-item bg-vc-red text-white md:col-span-2 flex items-center justify-between group">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-white/60 mb-3 block">Innovation Hub</span>
                    <h3 class="text-3xl mb-2.5">Tech-Integrated<br>Learning</h3>
                    <p class="text-white/70 text-sm">Every student equipped with high-performance tools for 21st-century mastery.</p>
                </div>
                <div class="flex-shrink-0 ml-8 opacity-20 group-hover:opacity-30 transition-opacity">
                    <svg class="w-20 h-20" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ CLUB PULSE ════════════════════════════════════════════════ --}}
@if(isset($clubs) && $clubs->count())
<section class="section bg-white">
    <div class="container">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div>
                <span class="pill pill-grey mb-4">Student Life</span>
                <h2 class="section-title">Club<br><span class="text-vc-red">Pulse</span></h2>
            </div>
            <a href="/clubs" class="btn-ghost text-sm self-start md:self-auto">
                All Clubs
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($clubs as $i => $club)
            @php
                $themes = ['blue' => 'bg-vc-grey', 'gold' => 'bg-vc-off-white border border-vc-silver', 'red' => 'bg-vc-red'];
                $textThemes = ['blue' => 'text-white', 'gold' => 'text-vc-grey', 'red' => 'text-white'];
                $bg = $themes[$club->texture_theme] ?? 'bg-vc-grey';
                $tx = $textThemes[$club->texture_theme] ?? 'text-white';
            @endphp
            <div class="card overflow-hidden group">
                <div class="{{ $bg }} {{ $tx }} p-8 min-h-[200px] flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -top-8 -right-8 w-32 h-32 rounded-full bg-white/5"></div>
                    @if($club->badge_icon)
                    <div class="text-current opacity-80">{!! $club->badge_icon !!}</div>
                    @endif
                    <h3 class="font-serif text-xl font-bold mt-4">{{ $club->name }}</h3>
                </div>
                <div class="p-6">
                    <p class="text-vc-grey-soft text-sm leading-relaxed">{{ Str::limit($club->description, 100) }}</p>
                    @if($club->teacher_in_charge)
                    <p class="mt-4 text-xs font-bold uppercase tracking-widest text-vc-red">{{ $club->teacher_in_charge }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══ CAMPUS CHRONICLES ════════════════════════════════════════ --}}
@if(isset($news) && $news->count())
<section class="section bg-vc-off-white">
    <div class="container">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div>
                <span class="pill pill-red mb-4">Latest</span>
                <h2 class="section-title">Campus<br><span class="text-vc-red">Chronicles</span></h2>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($news as $i => $article)
            <article class="card p-8 flex flex-col group">
                <span class="pill pill-grey mb-6 self-start">{{ $article->category ?? 'News' }}</span>
                <h3 class="font-serif text-xl text-vc-grey mb-4 leading-snug group-hover:text-vc-red transition-colors flex-1">
                    {{ $article->title }}
                </h3>
                <p class="text-vc-grey-soft text-sm leading-relaxed mb-6">{{ Str::limit($article->content, 100) }}</p>
                <div class="flex items-center justify-between text-xs text-vc-grey-soft mt-auto">
                    <span>{{ $article->published_at?->diffForHumans() }}</span>
                    <span class="text-vc-red font-bold group-hover:translate-x-1 transition-transform">Read →</span>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══ ADMISSIONS CTA ════════════════════════════════════════════ --}}
<section class="py-32 bg-vc-red relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-white/5 blur-3xl"></div>
        <div class="absolute bottom-20 left-20 w-60 h-60 rounded-full bg-black/10 blur-3xl"></div>
    </div>

    <div class="container relative z-10 text-center">
        <span class="pill pill-white mb-8">Applications Open</span>
        <h2 class="text-5xl md:text-7xl text-white mb-8 leading-tight">
            Ready to Join<br>the <em class="not-italic text-vc-silver/70">Elite?</em>
        </h2>
        <p class="text-white/70 text-xl max-w-xl mx-auto mb-12 font-sans font-light">
            Applications for the 2026 academic year are open. Secure your place in Zimbabwe's finest institution.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="/admissions" class="btn bg-white text-vc-red font-bold px-10 py-4 rounded-full shadow-xl hover:shadow-2xl hover:-translate-y-0.5 transition-all">
                Apply Now
            </a>
            <a href="/about" class="btn-outline">Learn More</a>
        </div>
    </div>
</section>

@endsection
