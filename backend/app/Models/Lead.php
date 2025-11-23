<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Lead Model
 * 
 * Represents a potential customer/opportunity.
 * Tracks lead status through the sales pipeline.
 */
class Lead extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Lead status constants
     */
    const STATUS_NEW = 'new';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_QUALIFIED = 'qualified';
    const STATUS_PROPOSAL = 'proposal';
    const STATUS_NEGOTIATION = 'negotiation';
    const STATUS_WON = 'won';
    const STATUS_LOST = 'lost';

    /**
     * Lead source constants
     */
    const SOURCE_WEBSITE = 'website';
    const SOURCE_PHONE = 'phone';
    const SOURCE_EMAIL = 'email';
    const SOURCE_REFERRAL = 'referral';
    const SOURCE_PARTNER = 'partner';
    const SOURCE_IMPORT = 'import';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'source',
        'status',
        'interest_type',
        'estimated_value',
        'notes',
        'assigned_to',
        'last_contact_at',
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
            'last_contact_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the user assigned to this lead.
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the project associated with this lead (if converted).
     */
    public function project()
    {
        return $this->hasOne(Project::class);
    }

    /**
     * Get all activities for this lead.
     */
    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    /**
     * Get all documents for this lead.
     */
    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /**
     * Get the lead's full name.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Scope a query to only include leads with a specific status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include leads assigned to a user.
     */
    public function scopeAssignedTo($query, int $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    /**
     * Scope a query to only include qualified leads.
     */
    public function scopeQualified($query)
    {
        return $query->whereIn('status', [
            self::STATUS_QUALIFIED,
            self::STATUS_PROPOSAL,
            self::STATUS_NEGOTIATION,
        ]);
    }

    /**
     * Check if lead has been converted to project.
     *
     * @return bool
     */
    public function isConverted(): bool
    {
        return $this->project()->exists();
    }

    /**
     * Get all available lead statuses.
     *
     * @return array
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_NEW,
            self::STATUS_CONTACTED,
            self::STATUS_QUALIFIED,
            self::STATUS_PROPOSAL,
            self::STATUS_NEGOTIATION,
            self::STATUS_WON,
            self::STATUS_LOST,
        ];
    }

    /**
     * Get all available lead sources.
     *
     * @return array
     */
    public static function getSources(): array
    {
        return [
            self::SOURCE_WEBSITE,
            self::SOURCE_PHONE,
            self::SOURCE_EMAIL,
            self::SOURCE_REFERRAL,
            self::SOURCE_PARTNER,
            self::SOURCE_IMPORT,
        ];
    }
}
