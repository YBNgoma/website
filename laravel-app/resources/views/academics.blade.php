@extends('layouts.app')

@section('title', 'Academics — Victory College')

@section('content')

{{-- Hero --}}
<section class="relative pt-48 pb-24 bg-vc-grey text-white overflow-hidden">
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(to right, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute -top-40 right-0 w-[600px] h-[600px] bg-vc-red/10 blur-3xl rounded-full"></div>

    <div class="container relative z-10">
        <span class="pill pill-white mb-8">Curriculum</span>
        <h1 class="text-6xl md:text-8xl leading-[0.95] mb-8">
            Uncompromising<br>
            <span class="text-vc-red">Academic</span><br>
            <span class="text-vc-light/50">Standards</span>
        </h1>
        <p class="text-vc-light/60 text-xl max-w-xl font-sans font-light leading-relaxed">
            Our curriculum is anchored in the globally recognized <span class="text-white font-semibold">Cambridge Assessment International Education</span> syllabus, tailored for Victory College students.
        </p>
    </div>
</section>

{{-- Curriculum Grid --}}
@php $subjects = \App\Models\Subject::all(); @endphp
<section class="section bg-vc-off-white">
    <div class="container">
        <div class="text-center mb-16">
            <span class="pill pill-red mb-4">Cambridge Syllabus</span>
            <h2 class="section-title">The <span class="text-vc-red">Curriculum</span></h2>
            <p class="text-vc-grey-soft mt-4">We offer a wide range of subjects designed to challenge and inspire.</p>
        </div>

        @if($subjects->count())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($subjects as $subject)
            <div class="card p-6 text-center group cursor-default">
                <div class="w-10 h-10 bg-vc-red/10 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:bg-vc-red group-hover:scale-110 transition-all duration-300">
                    <span class="text-vc-red group-hover:text-white text-xl transition-colors">📚</span>
                </div>
                <span class="text-xs font-bold uppercase tracking-widest text-vc-red block mb-1">{{ $subject->code }}</span>
                <h3 class="text-sm font-semibold text-vc-grey">{{ $subject->name }}</h3>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-vc-grey-soft">Subjects will be listed here once configured.</p>
        @endif
    </div>
</section>

{{-- Pillars --}}
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-16">
            <span class="pill pill-grey mb-4">Academic Pillars</span>
            <h2 class="section-title">Three <span class="text-vc-red">Pathways</span></h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['🔬', 'STEM', 'Science, Technology, Engineering & Mathematics with a strong robotics and innovation focus.', 'bg-vc-grey text-white'],
                ['📖', 'Humanities', 'History, Literature, Languages, and Social Sciences that develop critical and cultural thinking.', 'bg-vc-off-white'],
                ['🎨', 'Arts & Performance', 'Fine arts, music, drama and creative expression that cultivate holistic human development.', 'bg-vc-red text-white'],
            ] as [$icon, $title, $desc, $bg])
            <div class="p-10 rounded-3xl {{ $bg }} group hover:scale-[1.02] transition-all duration-300">
                <span class="text-5xl mb-6 block">{{ $icon }}</span>
                <h3 class="text-2xl mb-4 {{ str_contains($bg,'text-white') ? 'text-white' : 'text-vc-grey' }}">{{ $title }}</h3>
                <p class="{{ str_contains($bg,'text-white') ? 'text-white/70' : 'text-vc-grey-soft' }} text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Learning Philosophy --}}
<section class="section bg-vc-grey text-white relative overflow-hidden">
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-vc-red/10 blur-3xl rounded-full"></div>
    <div class="container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <span class="pill pill-white mb-6">Our Approach</span>
                <h2 class="text-4xl md:text-5xl mb-6 leading-tight">Personalized <span class="text-vc-red">Learning</span> Paths</h2>
                <p class="text-vc-light/60 font-light leading-relaxed mb-8">
                    No two students are alike. We design individualized growth plans, ensuring every learner advances at the right pace, supported by mentors who believe in their potential.
                </p>
                <a href="/admissions" class="btn-red text-sm">Explore Admissions</a>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @foreach([['96%', 'Pass Rate'], ['1:15', 'Student Ratio'], ['30+', 'Subjects'], ['10+', 'Clubs']] as [$val, $label])
                <div class="border border-white/10 rounded-2xl p-6 text-center hover:border-vc-red/40 transition-colors">
                    <p class="font-serif text-4xl font-bold text-vc-red mb-1">{{ $val }}</p>
                    <p class="text-vc-light/50 text-xs uppercase tracking-widest">{{ $label }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
