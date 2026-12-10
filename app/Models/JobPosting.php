<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class JobPosting extends Model
{
    use CrudTrait;

    public const EMPLOYMENT_TYPES = [
        'full_time' => 'Full time',
        'part_time' => 'Part time',
        'contract' => 'Contract',
        'temporary' => 'Temporary',
        'internship' => 'Internship',
    ];

    protected $attributes = [
        'employment_type' => 'full_time',
    ];

    protected $fillable = [
        'title',
        'department',
        'location',
        'employment_type',
        'description',
        'requirements',
        'salary_range',
        'application_email',
        'closes_at',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (JobPosting $jobPosting) {
            $userId = backpack_user()?->getAuthIdentifier() ?? Auth::id();
            $jobPosting->created_by = $userId;
            $jobPosting->updated_by = $userId;
        });

        static::updating(function (JobPosting $jobPosting) {
            $jobPosting->updated_by = backpack_user()?->getAuthIdentifier() ?? Auth::id();
        });
    }

    protected function casts(): array
    {
        return [
            'closes_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Postings that are active and whose application deadline has not passed.
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $query) {
                $query->whereNull('closes_at')->orWhereDate('closes_at', '>=', now()->toDateString());
            });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getEmploymentTypeLabelAttribute(): string
    {
        return self::EMPLOYMENT_TYPES[$this->employment_type] ?? $this->employment_type;
    }
}
