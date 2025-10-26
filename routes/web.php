<?php

use App\Http\Controllers\SchedulerController;
use App\Http\Controllers\ScheduledEventController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Dashboard route
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Scheduler CRUD
Route::resource('schedulers', SchedulerController::class);

// ScheduledEvent CRUD (underscore for route names)
Route::resource('scheduled_events', ScheduledEventController::class);
