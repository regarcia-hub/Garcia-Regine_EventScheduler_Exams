<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scheduler extends Model
{
    protected $fillable = ['name', 'event'];

    // One scheduler can have many scheduled events
    public function scheduledEvents()
    {
        return $this->hasMany(ScheduledEvent::class);
    }
}
