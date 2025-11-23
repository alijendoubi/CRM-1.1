<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Activity Model
 * 
 * Tracks all user activities and changes for audit trail.
 */
class Activity extends Model
{
    use HasFactory;

    const TYPE_CREATED = 'created';
    const TYPE_UPDATED = 'updated';
    const TYPE_DELETED = 'deleted';
    const TYPE_STATUS_CHANGED = 'status_changed';
    const TYPE_ASSIGNED = 'assigned';
    const TYPE_COMMENT = 'comment';
    const TYPE_EMAIL_SENT = 'email_sent';
    const TYPE_CALL = 'call';

    protected $fillable = [
        'user_id',
        'type',
        'description',
        'properties',
        'subject_id',
        'subject_type',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }
}
