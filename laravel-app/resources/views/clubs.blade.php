@extends('layouts.app')

@section('title', 'Clubs — Victory College')

@section('content')

{{-- Hero --}}
<section class="relative pt-48 pb-24 bg-vc-grey text-white overflow-hidden">
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(to right, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-vc-red/10 blur-3xl rounded-full"></div>

    <div class="container relative z-10">
        <span class="pill pill-white mb-8">Student Life</span>
        <h1 class="text-6xl md:text-8xl leading-[0.95] mb-8">
            Club<br>
            <span class="text-vc-red">Pulse</span>
        </h1>
        <p class="text-vc-light/60 text-xl max-w-xl font-sans font-light leading-relaxed">
            Where passion meets purpose. Explore our vibrant community of student-led organisations and find your rhythm.
        </p>
    </div>
</section>

{{-- Clubs Grid --}}
<section class="section bg-vc-off-white">
    <div class="container">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($clubs as $club)
            @php
                $themes = ['blue' => 'bg-vc-grey text-white', 'gold' => 'bg-white border border-vc-silver', 'red' => 'bg-vc-red text-white'];
                $bg = $themes[$club->texture_theme] ?? 'bg-vc-grey text-white';
                $isLight = str_contains($bg, 'border');
            @endphp
            <div class="card overflow-hidden group">
                {{-- Card Header --}}
                <div class="{{ $bg }} p-8 min-h-[180px] flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-white/[0.04]"></div>

                    {{-- Image (if exists) --}}
                    @if($club->slug == 'taekwondo-club')
                    <img src="/home/yazz/.gemini/antigravity/brain/c3adc427-e52a-4c55-86dc-f9649c418d02/taekwondo_club_school_1773125406907.png" class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:opacity-40 transition-opacity" alt="Taekwondo">
                    @elseif($club->slug == 'robotics-engineering')
                    <img src="/home/yazz/.gemini/antigravity/brain/c3adc427-e52a-4c55-86dc-f9649c418d02/robotics_club_students_1773125425561.png" class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:opacity-40 transition-opacity" alt="Robotics">
                    @endif

                    {{-- Badge icon (SVG) --}}
                    <div class="relative z-10">
                        @if($club->badge_icon)
                        <div class="{{ $isLight ? 'text-vc-grey' : 'text-white' }} opacity-80">{!! $club->badge_icon !!}</div>
                        @else
                        <div class="{{ $isLight ? 'text-vc-grey' : 'text-white' }} opacity-20">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                        </div>
                        @endif

                        <h3 class="font-serif text-xl font-bold mt-4 {{ $isLight ? 'text-vc-grey' : 'text-white' }}">{{ $club->name }}</h3>
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="p-7">
                    <p class="text-vc-grey-soft text-sm leading-relaxed mb-5">{{ Str::limit($club->description, 120) }}</p>
                    <div class="flex items-center justify-between">
                        @if($club->teacher_in_charge)
                        <span class="text-xs font-bold uppercase tracking-widest text-vc-red">{{ $club->teacher_in_charge }}</span>
                        @endif
                        <div class="flex -space-x-1.5">
                            <div class="w-6 h-6 rounded-full bg-vc-silver border-2 border-white"></div>
                            <div class="w-6 h-6 rounded-full bg-vc-grey-soft border-2 border-white"></div>
                            <div class="w-6 h-6 rounded-full bg-vc-red border-2 border-white flex items-center justify-center text-[8px] text-white font-bold">+</div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="md:col-span-3 py-24 text-center">
                <div class="w-20 h-20 bg-vc-silver/50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-vc-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h3 class="text-2xl text-vc-grey mb-2">Clubs Forming Soon</h3>
                <p class="text-vc-grey-soft">Our community is always growing. Check back soon!</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Afternoon Cultural Activities --}}
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <span class="pill pill-grey mb-4">Cultural Enrichment</span>
            <h2 class="section-title">Afternoon <span class="text-vc-red">Languages</span></h2>
            <p class="text-vc-grey-soft max-w-2xl mx-auto mt-4">
                Beyond traditional clubs, we offer immersion programmes in the afternoon to broaden our students' global horizons.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            @foreach([
                ['Mandarin', 'Explore the beauty and complexity of Mandarin Chinese. A portal to the world\'s most spoken language and a rising global economy.', '🧧'],
                ['French', 'The language of diplomacy, culture, and over 300 million people across five continents. Master the art of French communication.', '🇫🇷']
            ] as [$name, $desc, $emoji])
            <div class="card p-10 flex flex-col md:flex-row gap-8 items-center border border-vc-silver hover:border-vc-red/20 transition-all">
                <div class="text-6xl">{{ $emoji }}</div>
                <div>
                    <h3 class="text-2xl font-serif text-vc-grey mb-3">{{ $name }}</h3>
                    <p class="text-vc-grey-soft leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Start a Club CTA --}}
<section class="py-28 bg-vc-grey relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-vc-red/10 blur-3xl rounded-full"></div>
    <div class="container relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
        <div class="text-white max-w-xl">
            <span class="pill pill-white mb-6">Launch Your Idea</span>
            <h2 class="text-4xl md:text-5xl mb-5 leading-tight">Can't Find Your <span class="text-vc-red">Rhythm?</span></h2>
            <p class="text-vc-light/60 text-lg leading-relaxed font-light">
                Have a passion not yet represented? We empower students to lead. Present your proposal and start your own legacy at Victory College.
            </p>
        </div>
        <button class="btn bg-vc-red text-white px-12 py-5 rounded-full shadow-2xl hover:bg-vc-red-dark hover:-translate-y-0.5 transition-all whitespace-nowrap flex-shrink-0">
            Start a New Club
        </button>
    </div>
</section>

@endsection
