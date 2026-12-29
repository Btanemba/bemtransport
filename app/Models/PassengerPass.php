<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class PassengerPass extends Model
{
    use CrudTrait;

    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PAID = 'paid';
    public const STATUS_PAYMENT_FAILED = 'payment_failed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'person_id',
        'pass_type_id',
        'status',
        'amount',
        'currency',
        'duration_minutes',
        'paid_at',
        'starts_at',
        'expires_at',
        'coverage',
        'covered_routes',
    ];

    protected $attributes = [
        'status' => self::STATUS_PENDING_PAYMENT,
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'duration_minutes' => 'integer',
            'paid_at' => 'datetime',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'covered_routes' => 'array',
        ];
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function passType()
    {
        return $this->belongsTo(PassType::class);
    }

    public function getCoverageLabelAttribute(): string
    {
        return PassType::COVERAGE_OPTIONS[$this->coverage] ?? 'Unspecified';
    }

    public function coversRoute(TransportRoute $route): bool
    {
        return match ($this->coverage) {
            'city' => $route->coverage === 'city',
            'county' => in_array($route->coverage, ['city', 'county'], true),
            default => false,
        };
    }

    public function isValid(): bool
    {
        $now = now();

        return $this->status === self::STATUS_PAID
            && $this->paid_at !== null
            && $this->starts_at !== null
            && $this->expires_at !== null
            && $this->starts_at <= $now
            && $this->expires_at > $now;
    }
}
