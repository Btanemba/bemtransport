<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class PassType extends Model
{
    use CrudTrait;

    public const COVERAGE_OPTIONS = ['city' => 'City', 'county' => 'County'];
    public const COVERAGE_DESCRIPTIONS = [
        'city' => 'All City routes',
        'county' => 'All City and City to County routes',
    ];

    protected $fillable = [
        'name',
        'code',
        'price',
        'currency',
        'duration_hours',
        'description',
        'is_active',
        'coverage',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function passengerPasses()
    {
        return $this->hasMany(PassengerPass::class);
    }

    public function routes()
    {
        return $this->belongsToMany(TransportRoute::class, 'pass_type_routes');
    }

    public function getCoverageLabelAttribute(): string
    {
        if ($this->code === 'CARD') {
            return 'Not applicable';
        }

        return self::COVERAGE_OPTIONS[$this->coverage] ?? 'Unspecified';
    }
}
