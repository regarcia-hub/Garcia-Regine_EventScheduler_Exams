@extends('layout')

@section('content')
<h1 class="text-center">Event Scheduler Dashboard</h1>

<div class="flex-row">
    <a href="{{ route('scheduled_events.index') }}" class="btn btn-blue btn-lg">Manage Events</a>
    <a href="{{ route('schedulers.index') }}" class="btn btn-blue btn-lg">Manage Schedulers</a>
</div>

<div class="flex-row" style="margin-top:20px;">
    <div class="stats-card">
        <h2>Total Events</h2>
        <h1>{{ \App\Models\ScheduledEvent::count() }}</h1>
    </div>
    <div class="stats-card">
        <h2>Total Schedulers</h2>
        <h1>{{ \App\Models\Scheduler::count() }}</h1>
    </div>
</div>

@php
$latestEvent = \App\Models\ScheduledEvent::latest()->first();
@endphp

@if($latestEvent)
<div class="stats-card" style="margin-top:20px;">
    <h2>📅 Latest Event Added</h2>
    <p><strong>{{ $latestEvent->name }}</strong></p>
    <p>Scheduler: {{ $latestEvent->scheduler->name }}</p>
    <p>Time: {{ $latestEvent->time }}</p>
    <p>Date: {{ $latestEvent->date }}</p>
</div>
@endif
@endsection
