@extends('layouts.lms')

@section('title', $classroom->name . ' — Marklist')

@section('content')
<div class="max-w-5xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif font-bold text-vc-grey">Marklist</h1>
            <p class="text-vc-grey-soft text-sm mt-1">{{ $classroom->name }} — All student grades and submissions</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('lms.classrooms.classwork', $classroom) }}" class="text-sm font-medium text-vc-grey-mid hover:text-vc-red transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Classwork
            </a>
        </div>
    </div>

    @if($assignments->isEmpty())
    <div class="card p-12 text-center">
        <p class="text-vc-grey-soft">No assignments posted yet. Create assignments to begin tracking grades.</p>
        <a href="{{ route('lms.assignments.create', $classroom) }}" class="btn-red text-sm px-5 py-2.5 mt-4 inline-flex">+ Post Assignment</a>
    </div>
    @else

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="card p-4 text-center">
            <div class="text-3xl font-bold text-vc-grey">{{ $students->count() }}</div>
            <div class="text-xs text-vc-grey-soft mt-1">Students</div>
        </div>
        <div class="card p-4 text-center">
            <div class="text-3xl font-bold text-vc-grey">{{ $assignments->count() }}</div>
            <div class="text-xs text-vc-grey-soft mt-1">Assignments</div>
        </div>
        <div class="card p-4 text-center">
            <div class="text-3xl font-bold text-vc-grey">{{ $allSubmissions->where('status','turned_in')->count() + $allSubmissions->where('status','returned')->count() }}</div>
            <div class="text-xs text-vc-grey-soft mt-1">Submitted</div>
        </div>
        <div class="card p-4 text-center">
            <div class="text-3xl font-bold text-vc-red">{{ $allSubmissions->where('status','returned')->count() }}</div>
            <div class="text-xs text-vc-grey-soft mt-1">Graded</div>
        </div>
    </div>

    {{-- Marklist Table --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-vc-off-white border-b border-vc-silver">
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-widest text-vc-grey-soft">Student</th>
                        @foreach($assignments as $assignment)
                        <th class="px-3 py-3 text-center text-xs font-bold uppercase tracking-widest text-vc-grey-soft whitespace-nowrap">
                            <a href="{{ route('lms.assignments.grade', [$classroom, $assignment]) }}" class="hover:text-vc-red transition-colors" title="{{ $assignment->title }}">
                                {{ Str::limit($assignment->title, 15) }}<br>
                                <span class="font-normal text-vc-silver">/{{ $assignment->points ?? 100 }}</span>
                            </a>
                        </th>
                        @endforeach
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-widest text-vc-grey-soft">Average</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-vc-silver/60">
                    @foreach($students as $student)
                    @php
                        $studentGrades = [];
                        $total = 0;
                        $graded = 0;
                    @endphp
                    <tr class="hover:bg-vc-off-white/50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-vc-grey/10 flex items-center justify-center text-vc-grey font-bold text-xs flex-shrink-0">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-vc-grey">{{ $student->name }}</p>
                                    <p class="text-xs text-vc-grey-soft">{{ $student->email }}</p>
                                </div>
                            </div>
                        </td>
                        @foreach($assignments as $assignment)
                        @php
                            $submission = $allSubmissions->where('assignment_id', $assignment->id)->where('user_id', $student->id)->first();
                            $grade = $submission?->grade;
                            $maxPoints = $assignment->points ?? 100;
                            if ($grade !== null) {
                                $total += ($grade / $maxPoints) * 100;
                                $graded++;
                            }
                        @endphp
                        <td class="px-3 py-3 text-center">
                            @if($submission === null)
                                <span class="text-vc-silver text-xs">—</span>
                            @elseif($submission->status === 'assigned')
                                <span class="text-vc-silver text-xs">—</span>
                            @elseif($submission->status === 'returned' && $grade !== null)
                                @php $pct = round(($grade / $maxPoints) * 100); @endphp
                                <span class="inline-block px-2 py-0.5 rounded-lg text-xs font-bold
                                    @if($pct >= 80) bg-green-100 text-green-700
                                    @elseif($pct >= 60) bg-yellow-100 text-yellow-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ $grade }}
                                </span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded-lg text-xs font-medium bg-blue-100 text-blue-700">In</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="px-4 py-3 text-center">
                            @if($graded > 0)
                                @php $avg = round($total / $graded); @endphp
                                <span class="font-bold text-sm
                                    @if($avg >= 80) text-green-600
                                    @elseif($avg >= 60) text-yellow-600
                                    @else text-red-600 @endif">
                                    {{ $avg }}%
                                </span>
                            @else
                                <span class="text-vc-silver text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
