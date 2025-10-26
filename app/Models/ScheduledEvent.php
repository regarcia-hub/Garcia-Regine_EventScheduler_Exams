<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduledEvent extends Model
{
    protected $fillable = ['name', 'time', 'date', 'scheduler_id'];

    // Each scheduled event belongs to a scheduler
    public function scheduler()
    {
        return $this->belongsTo(Scheduler::class);
    }
}
