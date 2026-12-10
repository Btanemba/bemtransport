<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    use CrudTrait;

    public const STATUS_NEW = 'new';

    public const STATUSES = [
        'new' => 'New',
        'under_review' => 'Under review',
        'shortlisted' => 'Shortlisted',
        'rejected' => 'Rejected',
        'hired' => 'Hired',
    ];

    protected $attributes = [
        'status' => self::STATUS_NEW,
    ];

    protected $fillable = [
        'job_posting_id',
        'name',
        'email',
        'phone',
        'cover_letter',
        'cv_path',
        'status',
    ];

    protected static function booted(): void
    {
        static::deleted(function (JobApplication $application) {
            if ($application->cv_path) {
                Storage::disk('local')->delete($application->cv_path);
            }
        });
    }

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
