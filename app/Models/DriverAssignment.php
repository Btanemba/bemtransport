<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class DriverAssignment extends Model
{
    use CrudTrait;

    protected $fillable = ['person_id', 'vehicle_id', 'transport_route_id', 'starts_at', 'ends_at'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function driver()
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function transportRoute()
    {
        return $this->belongsTo(TransportRoute::class);
    }
}
