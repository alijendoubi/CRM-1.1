<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * CalendarEvent Model
 * 
 * Represents scheduled events (visits, installations, follow-ups).
 */
class CalendarEvent extends Model
{
    use HasFactory, SoftDeletes;

    const TYPE_VISIT = 'visit';
    const TYPE_INSTALLATION = 'installation';
    const TYPE_FOLLOW_UP = 'follow_up';
    const TYPE_MEETING = 'meeting';

    protected $fillable = [
        'title',
        'description',
        'type',
        'start_at',
        'end_at',
        'location',
        'attendees',
        'created_by',
        'eventable_id',
        'eventable_type',
        'google_event_id',
        'outlook_event_id',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'attendees' => 'array',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function eventable()
    {
        return $this->morphTo();
    }
}
