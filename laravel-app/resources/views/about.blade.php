@extends('layouts.app')

@section('title', 'About — Victory College')

@section('content')

{{-- Hero --}}
<section class="relative pt-48 pb-28 bg-vc-grey text-white overflow-hidden">
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(to right, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-vc-red/10 blur-3xl rounded-full"></div>

    <div class="container relative z-10">
        <span class="pill pill-white mb-8">Our Story</span>
        <h1 class="text-6xl md:text-8xl leading-[0.95] mb-8">
            Rooted in<br>
            <span class="text-vc-red">Legacy.</span><br>
            <span class="text-vc-light/50">Built for Tomorrow.</span>
        </h1>
        <p class="text-vc-light/60 text-xl max-w-xl font-sans font-light leading-relaxed">
            Victory College exists at the intersection of tradition and innovation — where bright minds are challenged, shaped, and launched.
        </p>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="section bg-vc-off-white">
    <div class="container">
        <div class="grid md:grid-cols-2 gap-8">
            <div class="card p-10">
                <div class="accent-bar mb-6"></div>
                <span class="text-xs uppercase tracking-widest font-bold text-vc-red mb-4 block">Mission</span>
                <h2 class="text-3xl text-vc-grey mb-5">What We Do</h2>
                <p class="text-vc-grey-soft leading-relaxed">
                    To provide a transformative, character-centred education that equips every student with intellectual rigour, moral clarity, and the practical skills to lead in a rapidly evolving world.
                </p>
            </div>
            <div class="card p-10">
                <div class="accent-bar mb-6"></div>
                <span class="text-xs uppercase tracking-widest font-bold text-vc-red mb-4 block">Vision</span>
                <h2 class="text-3xl text-vc-grey mb-5">Where We're Going</h2>
                <p class="text-vc-grey-soft leading-relaxed">
                    To be Africa's most innovative learning institution — a beacon of academic achievement, servant leadership, and technological mastery by 2030.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <span class="pill pill-red mb-4">What we stand for</span>
            <h2 class="section-title">Our <span class="text-vc-red">Core</span> Values</h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['🎯', 'Excellence', 'We hold ourselves and every student to the highest standards, refusing mediocrity in all things.'],
                ['🤝', 'Integrity', 'Character is built in quiet moments. We train students to do what is right, always.'],
                ['💡', 'Innovation', 'We embrace technology and creative thinking as tools to solve real-world problems.'],
                ['🌍', 'Service', 'Leadership is not about rank but about contribution. We develop servant leaders.'],
            ] as [$icon, $title, $desc])
            <div class="group p-8 rounded-2xl border border-vc-silver hover:border-vc-red/30 hover:shadow-lg transition-all duration-300 cursor-default">
                <span class="text-4xl mb-5 block">{{ $icon }}</span>
                <h3 class="text-xl text-vc-grey mb-3 group-hover:text-vc-red transition-colors">{{ $title }}</h3>
                <p class="text-vc-grey-soft text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Founding Story --}}
<section class="section bg-vc-grey text-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-vc-red/10 blur-3xl rounded-full"></div>
    <div class="container relative z-10 max-w-4xl mx-auto text-center">
        <span class="pill pill-white mb-8">The Founding</span>
        <h2 class="text-5xl md:text-6xl mb-8 leading-tight">Our <span class="text-vc-red">Founding</span> Story</h2>
        <p class="text-vc-light/60 text-lg leading-relaxed font-light">
            Victory College was born from a simple belief: that Zimbabwe's youth deserve a world-class education that doesn't compromise on values. Founded in 2024 by educators and innovators, the college was established to be a true alternative — blending academic rigour with character formation, and technology with timeless wisdom.
        </p>
    </div>
</section>

{{-- Faculty & Staff --}}
<section class="section bg-white">
    <div class="container">
        <div class="grid md:grid-cols-2 items-center gap-16">
            <div class="rounded-3xl overflow-hidden shadow-2xl skew-y-1">
                <img src="/home/yazz/.gemini/antigravity/brain/c3adc427-e52a-4c55-86dc-f9649c418d02/professional_school_staff_1773125484034.png" class="w-full h-full object-cover" alt="Victory College Staff">
            </div>
            <div>
                <span class="pill pill-red mb-6">Our Team</span>
                <h2 class="section-title">A Community of <span class="text-vc-red">Educators</span></h2>
                <p class="text-vc-grey-soft text-lg leading-relaxed mb-8">
                    Victory College is powered by a dedicated team of <span class="font-bold text-vc-grey">7 specialist teachers</span> and <span class="font-bold text-vc-grey">2 ancillary staff members</span>. Together, we create a safe, nurturing, and high-performance environment for every student.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="p-6 border border-vc-silver rounded-2xl">
                        <p class="text-3xl font-serif font-bold text-vc-red mb-1">7</p>
                        <p class="text-xs uppercase tracking-widest text-vc-grey-soft font-bold">Teachers</p>
                    </div>
                    <div class="p-6 border border-vc-silver rounded-2xl">
                        <p class="text-3xl font-serif font-bold text-vc-red mb-1">2</p>
                        <p class="text-xs uppercase tracking-widest text-vc-grey-soft font-bold">Support Staff</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
