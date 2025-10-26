<?php

namespace App\Http\Controllers;

use App\Models\ScheduledEvent;
use App\Models\Scheduler;
use Illuminate\Http\Request;

class ScheduledEventController extends Controller
{
    public function index()
    {
        $events = ScheduledEvent::with('scheduler')->get();
        return view('scheduled_events.index', compact('events'));
    }

    public function create()
    {
        $schedulers = Scheduler::all();
        return view('scheduled_events.create', compact('schedulers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'time' => 'nullable',
            'date' => 'nullable|date',
            'scheduler_id' => 'required|exists:schedulers,id'
        ]);

        ScheduledEvent::create($request->all());

        return redirect()->route('scheduled_events.index')->with('success', 'Event created successfully.');
    }

    public function edit(ScheduledEvent $scheduledEvent)
    {
        $schedulers = Scheduler::all();
        return view('scheduled_events.edit', compact('scheduledEvent', 'schedulers'));
    }

    public function update(Request $request, ScheduledEvent $scheduledEvent)
    {
        $request->validate([
            'name' => 'required',
            'time' => 'nullable',
            'date' => 'nullable|date',
            'scheduler_id' => 'required|exists:schedulers,id'
        ]);

        $scheduledEvent->update($request->all());

        return redirect()->route('scheduled_events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(ScheduledEvent $scheduledEvent)
    {
        $scheduledEvent->delete();

        return redirect()->route('scheduled_events.index')->with('success', 'Event deleted successfully.');
    }
}
