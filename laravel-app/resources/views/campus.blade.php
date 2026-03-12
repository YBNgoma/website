@extends('layouts.app')

@section('title', 'Campus Life — Victory College')

@section('content')

{{-- Hero --}}
<section class="relative pt-48 pb-24 bg-vc-grey text-white overflow-hidden">
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(to right, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-vc-red/10 blur-3xl rounded-full"></div>

    <div class="container relative z-10">
        <span class="pill pill-white mb-8">Campus Life</span>
        <h1 class="text-6xl md:text-8xl leading-[0.95] mb-8">
            A World Within<br>
            <span class="text-vc-red">Our Walls</span>
        </h1>
        <p class="text-vc-light/60 text-xl max-w-xl font-sans font-light leading-relaxed">
            From the Innovation Hub to the sports fields, every corner of Victory College is designed to inspire, challenge, and develop.
        </p>
    </div>
</section>

{{-- Facilities --}}
<section class="section bg-vc-off-white">
    <div class="container">
        <div class="text-center mb-16">
            <span class="pill pill-red mb-4">Facilities</span>
            <h2 class="section-title">Extraordinary<br><span class="text-vc-red">Spaces</span></h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['🔬', 'Innovation Hub', 'bg-vc-grey text-white', 'Our flagship Computer Lab is ready for practical lessons and research. Equipped with high-speed WiFi, students can explore the digital world without limits.', '/home/yazz/.gemini/antigravity/brain/c3adc427-e52a-4c55-86dc-f9649c418d02/modern_computer_lab_1773125443363.png'],
                ['⚽', 'Multi-Sports Court', 'bg-vc-off-white border border-vc-silver', 'A versatile multi-court designed for tennis, netball, and other outdoor sports. Fostering teamwork and physical excellence.', '/home/yazz/.gemini/antigravity/brain/c3adc427-e52a-4c55-86dc-f9649c418d02/multi_sports_court_1773125463657.png'],
                ['📚', 'Smart Library', 'bg-vc-red text-white', 'A fully digitized resource centre with 10,000+ titles, silent study zones, and collaborative research pods.', null],
                ['🎭', 'Performing Arts Hall', 'bg-white border border-vc-silver', 'A 500-seat auditorium equipped for drama, music, and student-led productions.', null],
                ['🍽️', 'Dining Hall', 'bg-vc-grey text-white', 'Nutritious meals in a modern, cafeteria-style setting that fosters community and belonging.', null],
                ['🏠', 'Boarding House', 'bg-vc-off-white border border-vc-silver', 'Safe, comfortable, and supervised residential facilities for boarding students.', null],
            ] as [$icon, $title, $bg, $desc, $img])
            <div class="card overflow-hidden group hover:scale-[1.02] transition-all duration-300 cursor-default">
                @if($img)
                <div class="h-48 overflow-hidden relative">
                    <img src="{{ $img }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $title }}">
                    <div class="absolute inset-0 bg-vc-grey/20"></div>
                </div>
                @endif
                <div class="p-8 {{ $bg }} h-full">
                    <span class="text-4xl mb-5 block">{{ $icon }}</span>
                    <h3 class="text-xl mb-3 {{ str_contains($bg,'text-white') ? 'text-white' : 'text-vc-grey' }}">{{ $title }}</h3>
                    <p class="{{ str_contains($bg,'text-white') ? 'text-white/65' : 'text-vc-grey-soft' }} text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- School Calendar / Events --}}
@php $events = \App\Models\SchoolEvent::where('start_date', '>=', now())->orderBy('start_date')->limit(4)->get(); @endphp
@if($events->count())
<section class="section bg-white">
    <div class="container">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
            <div>
                <span class="pill pill-grey mb-4">What's On</span>
                <h2 class="section-title">School<br><span class="text-vc-red">Calendar</span></h2>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
            @foreach($events as $event)
            <div class="card p-8 flex gap-6 group">
                <div class="flex-shrink-0 w-16 text-center">
                    <p class="font-serif text-3xl font-bold text-vc-red leading-none">{{ $event->start_date->format('d') }}</p>
                    <p class="text-vc-grey-soft text-xs uppercase tracking-widest mt-1">{{ $event->start_date->format('M') }}</p>
                </div>
                <div class="border-l border-vc-silver pl-6">
                    @if($event->type)
                    <span class="pill pill-red mb-3">{{ $event->type }}</span>
                    @endif
                    <h3 class="font-serif text-xl text-vc-grey mb-2 group-hover:text-vc-red transition-colors">{{ $event->title }}</h3>
                    <p class="text-vc-grey-soft text-sm">{{ Str::limit($event->description, 80) }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Sports highlight --}}
<section class="section bg-vc-red relative overflow-hidden">
    <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-white/5 blur-3xl"></div>
    <div class="container relative z-10 text-center">
        <span class="pill pill-white mb-8">Athletics</span>
        <h2 class="text-5xl md:text-6xl text-white mb-8 leading-tight">Champions Are<br><em class="not-italic text-white/60">Made Here</em></h2>
        <p class="text-white/70 text-xl max-w-xl mx-auto mb-12 font-light">
            Our sports programme has produced provincial champions across multiple disciplines. Whether you're a sprinter, a goalkeeper, or a team captain — there's a home for you here.
        </p>
        <a href="/admissions" class="btn bg-white text-vc-red font-bold px-10 py-4 rounded-full shadow-xl hover:shadow-2xl hover:-translate-y-0.5 transition-all">
            Join a Team
        </a>
    </div>
</section>

@endsection
