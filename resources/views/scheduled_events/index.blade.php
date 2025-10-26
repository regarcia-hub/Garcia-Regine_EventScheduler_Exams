@extends('layout')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Scheduled Events</h2>
    <div>
        <a href="{{ route('dashboard') }}" class="btn btn-dark me-2">⬅ Back to Dashboard</a>
        <a href="{{ route('schedulers.index') }}" class="btn btn-secondary me-2">View Schedulers</a>
        <a href="{{ route('scheduled_events.create') }}" class="btn btn-primary">+ Add Event</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>Details</th>
        <th>Time</th>
        <th>Date</th>
        <th>Scheduler</th>
        <th>Actions</th>
    </tr>
    @foreach($events as $event)
    <tr>
        <td>{{ $event->name }}</td>
        <td>{{ $event->time }}</td>
        <td>{{ $event->date }}</td>
        <td>{{ $event->scheduler->name }}</td>
        <td>
            <a href="{{ route('scheduled_events.edit', $event) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('scheduled_events.destroy', $event) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this event?')" class="btn btn-sm btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
