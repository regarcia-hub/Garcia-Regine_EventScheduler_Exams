<?php

namespace App\Http\Controllers;

use App\Models\ScheduledEvent;
use App\Models\Scheduler;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvents = ScheduledEvent::count();
        $totalSchedulers = Scheduler::count();
        $latestEvent = ScheduledEvent::latest()->first();

        return view('dashboard', compact('totalEvents', 'totalSchedulers', 'latestEvent'));
    }
}
