<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Project Model
 * 
 * Represents a renovation project (PAC, ITE, Combles).
 * Tracks project status, technical details, and associated documents.
 */
class Project extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Project type constants
     */
    const TYPE_PAC = 'pac'; // Heat Pump (Pompe à Chaleur)
    const TYPE_ITE = 'ite'; // Exterior Insulation (Isolation Thermique Extérieure)
    const TYPE_COMBLES = 'combles'; // Attic Insulation

    /**
     * Project status constants
     */
    const STATUS_PLANNING = 'planning';
    const STATUS_TECHNICAL_VISIT = 'technical_visit';
    const STATUS_QUOTE_SENT = 'quote_sent';
    const STATUS_SIGNED = 'signed';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'lead_id',
        'manager_id',
        'project_number',
        'type',
        'status',
        'title',
        'description',
        'address',
        'city',
        'postal_code',
        'estimated_value',
        'actual_value',
        'technical_details',
        'start_date',
        'completion_date',
        'installation_date',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estimated_value' => 'decimal:2',
            'actual_value' => 'decimal:2',
            'technical_details' => 'array',
            'start_date' => 'date',
            'completion_date' => 'date',
            'installation_date' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the lead that was converted to this project.
     */
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * Get the project manager.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get all calendar events for this project.
     */
    public function calendarEvents()
    {
        return $this->morphMany(CalendarEvent::class, 'eventable');
    }

    /**
     * Get all documents for this project.
     */
    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /**
     * Get all activities for this project.
     */
    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    /**
     * Scope a query to only include projects with a specific status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include projects of a specific type.
     */
    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to only include active projects.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            self::STATUS_PLANNING,
            self::STATUS_TECHNICAL_VISIT,
            self::STATUS_QUOTE_SENT,
            self::STATUS_SIGNED,
            self::STATUS_IN_PROGRESS,
        ]);
    }

    /**
     * Get all available project types.
     *
     * @return array
     */
    public static function getTypes(): array
    {
        return [
            self::TYPE_PAC,
            self::TYPE_ITE,
            self::TYPE_COMBLES,
        ];
    }

    /**
     * Get all available project statuses.
     *
     * @return array
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_PLANNING,
            self::STATUS_TECHNICAL_VISIT,
            self::STATUS_QUOTE_SENT,
            self::STATUS_SIGNED,
            self::STATUS_IN_PROGRESS,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ];
    }

    /**
     * Check if project is completed.
     *
     * @return bool
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if project is in progress.
     *
     * @return bool
     */
    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }
}
