<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Vehicle extends Model
{
    use CrudTrait;

    public const STATUSES = [
        'active' => 'Active',
        'in_maintenance' => 'In maintenance',
        'out_of_service' => 'Out of service',
        'retired' => 'Retired',
    ];

    public const TYPES = [
        'bus' => 'Bus',
        'minibus' => 'Minibus',
        'car' => 'Car',
        'service' => 'Service vehicle',
    ];

    protected $attributes = [
        'type' => 'bus',
        'status' => 'active',
    ];

    protected $fillable = [
        'vehicle_number',
        'registration_plate',
        'vin',
        'make',
        'model',
        'year',
        'type',
        'seating_capacity',
        'standing_capacity',
        'status',
        'photos',
        'insurance_expires_at',
        'inspection_due_at',
        'notes',
    ];

    protected static function booted(): void
    {
        static::creating(function (Vehicle $vehicle) {
            $userId = backpack_user()?->getAuthIdentifier() ?? Auth::id();
            $vehicle->created_by = $userId;
            $vehicle->updated_by = $userId;
        });

        static::updating(function (Vehicle $vehicle) {
            $vehicle->updated_by = backpack_user()?->getAuthIdentifier() ?? Auth::id();
        });
    }

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'photos' => 'array',
            'seating_capacity' => 'integer',
            'standing_capacity' => 'integer',
            'insurance_expires_at' => 'date',
            'inspection_due_at' => 'date',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function setVehicleNumberAttribute($value): void
    {
        $this->attributes['vehicle_number'] = strtoupper(trim($value));
    }

    public function setRegistrationPlateAttribute($value): void
    {
        $this->attributes['registration_plate'] = strtoupper(trim($value));
    }

    public function setVinAttribute($value): void
    {
        $this->attributes['vin'] = $value === null ? null : strtoupper(trim($value));
    }
}
