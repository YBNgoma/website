@extends('layouts.lms')

@section('title', 'Academic Calendar — The Victory College LMS')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif font-bold text-vc-grey">Academic Calendar</h1>
            <p class="text-vc-grey-soft text-sm mt-1">School events and important dates</p>
        </div>
        @if(in_array(Auth::user()->role ?? '', ['admin']))
        <a href="/admin" class="btn-red text-sm px-5 py-2.5">
            + Add Event (Admin)
        </a>
        @endif
    </div>

    {{-- Calendar Widget --}}
    <div class="card p-6 mb-8" id="calendar-wrapper">
        <div id="calendar"></div>
    </div>

    {{-- Upcoming Events List --}}
    <div>
        <h2 class="text-lg font-serif font-bold text-vc-grey mb-4">Upcoming Events</h2>
        @php
            $upcoming = $events->filter(fn($e) => now()->lte(\Carbon\Carbon::parse($e['start'])))->sortBy('start')->take(8);
        @endphp
        @if($upcoming->isEmpty())
        <div class="card p-8 text-center">
            <p class="text-vc-grey-soft text-sm">No upcoming events scheduled.</p>
        </div>
        @else
        <div class="space-y-3">
            @foreach($upcoming as $event)
            <div class="card p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl flex flex-col items-center justify-center flex-shrink-0" style="background-color: {{ $event['color'] }}15; border: 2px solid {{ $event['color'] }}40">
                    <span class="text-xs font-bold" style="color: {{ $event['color'] }}">{{ \Carbon\Carbon::parse($event['start'])->format('M') }}</span>
                    <span class="text-lg font-bold leading-none" style="color: {{ $event['color'] }}">{{ \Carbon\Carbon::parse($event['start'])->format('d') }}</span>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-vc-grey text-sm">{{ $event['title'] }}</h3>
                    @if($event['description'])
                    <p class="text-vc-grey-soft text-xs mt-0.5">{{ $event['description'] }}</p>
                    @endif
                </div>
                <span class="text-xs text-vc-grey-soft">{{ \Carbon\Carbon::parse($event['start'])->format('D, M j') }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const events = @json($events);
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listWeek'
        },
        events: events,
        height: 'auto',
        eventColor: '#cc0000',
        eventDisplay: 'block',
        eventClick: function(info) {
            if (info.event.extendedProps.description) {
                alert(info.event.title + '\n\n' + info.event.extendedProps.description);
            }
        }
    });
    calendar.render();
});
</script>
@endpush
@endsection
