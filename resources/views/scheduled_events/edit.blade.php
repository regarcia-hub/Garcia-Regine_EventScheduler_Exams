@extends('layout')

@section('content')
<h2>Edit Scheduled Event</h2>

<a href="{{ route('dashboard') }}" class="btn btn-dark mb-3">⬅ Back to Dashboard</a>
<a href="{{ route('schedulers.index') }}" class="btn btn-secondary mb-3">View Schedulers</a>

<form action="{{ route('scheduled_events.update', $scheduledEvent) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Event Name</label>
        <input type="text" name="name" class="form-control" value="{{ $scheduledEvent->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Time</label>
        <input type="time" name="time" class="form-control" value="{{ $scheduledEvent->time }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="{{ $scheduledEvent->date }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Scheduler</label>
        <select name="scheduler_id" class="form-control" required>
            <option value="">-- Select Scheduler --</option>
            @foreach($schedulers as $scheduler)
                <option value="{{ $scheduler->id }}" 
                    {{ $scheduledEvent->scheduler_id == $scheduler->id ? 'selected' : '' }}>
                    {{ $scheduler->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('scheduled_events.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
