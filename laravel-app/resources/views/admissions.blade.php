@extends('layouts.app')

@section('title', 'Admissions — Victory College')

@section('content')

{{-- Hero --}}
<section class="relative pt-48 pb-24 bg-vc-grey text-white overflow-hidden">
    <div class="absolute inset-0 opacity-[0.03]"
         style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(to right, #fff 1px, transparent 1px); background-size: 48px 48px;"></div>
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-vc-red/15 blur-3xl rounded-full"></div>

    <div class="container relative z-10">
        <span class="pill pill-white mb-8">Start Your Journey</span>
        <h1 class="text-6xl md:text-8xl leading-[0.95] mb-8">
            Join the<br>
            <span class="text-vc-red">Elite</span>
        </h1>
        <p class="text-vc-light/60 text-xl max-w-xl font-sans font-light leading-relaxed">
            Secure your place at Zimbabwe's premier institution of innovation and character. Applications for 2026 are open now.
        </p>
    </div>
</section>

{{-- Pipeline --}}
<section class="section bg-vc-off-white">
    <div class="container">
        <div class="text-center mb-16">
            <span class="pill pill-red mb-4">How to apply</span>
            <h2 class="section-title">The <span class="text-vc-red">Process</span></h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6 relative">
            {{-- Connector line (desktop) --}}
            <div class="hidden md:block absolute top-16 left-[calc(16.6%+2rem)] right-[calc(16.6%+2rem)] h-0.5 bg-gradient-to-r from-vc-red/30 via-vc-red to-vc-red/30"></div>

            @foreach([
                ['01', 'Inquiry', 'Reach out to our admissions team or visit us for a personalised campus tour to see the Victory difference firsthand.', 'border-vc-grey'],
                ['02', 'Assessment', 'Students undergo a holistic evaluation focusing on academic potential, character, and overall readiness for the Victoria College experience.', 'border-vc-red'],
                ['03', 'Enrollment', 'Receive your acceptance letter and begin your journey as a Victory Pioneer. Welcome to the family.', 'border-vc-grey'],
            ] as [$num, $title, $desc, $border])
            <div class="card p-10 text-center group hover:border-vc-red/50 relative">
                <div class="w-16 h-16 rounded-full border-2 {{ $border }} flex items-center justify-center mx-auto mb-8 font-serif font-bold text-xl text-vc-grey group-hover:bg-vc-red group-hover:border-vc-red group-hover:text-white transition-all duration-300">
                    {{ $num }}
                </div>
                <h3 class="text-2xl text-vc-grey mb-4 group-hover:text-vc-red transition-colors">{{ $title }}</h3>
                <p class="text-vc-grey-soft text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Requirements --}}
<section class="section bg-white">
    <div class="container">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="pill pill-red mb-6">Entry Requirements</span>
                <h2 class="section-title mb-8">What We<br><span class="text-vc-red">Look For</span></h2>
                <p class="text-vc-grey-soft leading-relaxed mb-8">
                    We seek students who demonstrate not just academic promise, but character, curiosity, and the drive to make a difference. We believe every student has untapped potential — our job is to unlock it.
                </p>
                <ul class="space-y-4">
                    @foreach(['Strong academic foundation (Grade 7 or O-Level results)', 'Character reference from a teacher or community leader', 'Written personal statement (200-400 words)', 'Entrance assessment (academic + aptitude)', 'Interview with the admissions panel'] as $req)
                    <li class="flex items-start gap-3 text-sm text-vc-grey-mid">
                        <span class="w-5 h-5 bg-vc-red/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 text-vc-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        {{ $req }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @foreach([['$0', 'Application Fee'], ['3 Weeks', 'Response Time'], ['2026', 'Next Intake'], ['100%', 'Commitment']] as [$val, $label])
                <div class="card p-8 text-center hover:border-vc-red/40">
                    <p class="font-serif text-4xl font-bold text-vc-red mb-2">{{ $val }}</p>
                    <p class="text-vc-grey-soft text-xs uppercase tracking-widest">{{ $label }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-32 bg-vc-red relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-white/5 blur-3xl"></div>
        <div class="absolute bottom-0 left-20 w-60 h-60 rounded-full bg-black/10 blur-3xl"></div>
    </div>

    <div class="container relative z-10 text-center">
        <h2 class="text-5xl md:text-7xl text-white mb-8 leading-tight">
            Ready to <em class="not-italic text-white/60">Lead?</em>
        </h2>
        <p class="text-white/70 text-xl max-w-xl mx-auto mb-12 font-light">
            Applications for the 2026 academic year are now open. Don't miss your chance to be part of something extraordinary.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <button class="btn bg-white text-vc-red font-bold px-12 py-5 rounded-full shadow-xl hover:shadow-2xl hover:-translate-y-0.5 transition-all">
                Download Prospectus
            </button>
            <button class="btn-outline px-12 py-5">
                Apply Online
            </button>
        </div>
    </div>
</section>

@endsection
