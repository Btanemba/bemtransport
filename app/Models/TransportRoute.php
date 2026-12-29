<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class TransportRoute extends Model
{
    use CrudTrait;

    public const STATUSES = ['active' => 'Active', 'inactive' => 'Inactive'];

    protected $fillable = ['name', 'code', 'status', 'coverage'];

    public function getCoverageLabelAttribute(): string
    {
        return PassType::COVERAGE_OPTIONS[$this->coverage] ?? 'Unspecified';
    }

    public function routeStops()
    {
        return $this->hasMany(RouteStop::class)->orderBy('position');
    }

    public function departures()
    {
        return $this->hasMany(RouteDeparture::class)->orderBy('departure_time');
    }

    public function passTypes()
    {
        return $this->belongsToMany(PassType::class, 'pass_type_routes');
    }

    public function getItineraryAttribute(): string
    {
        return $this->routeStops->map(fn (RouteStop $routeStop) => $routeStop->stop->name)->implode(' → ');
    }

    /**
     * Cumulative minutes from the start for each route stop (in position order).
     * Null for a stop (and the ones after it) when a travel time is missing.
     */
    public function getStopOffsetsAttribute(): array
    {
        $offsets = [];
        $running = 0;

        foreach ($this->routeStops->values() as $index => $routeStop) {
            if ($index > 0) {
                $running = ($running === null || $routeStop->travel_minutes === null)
                    ? null
                    : $running + $routeStop->travel_minutes;
            }
            $offsets[] = $running;
        }

        return $offsets;
    }
}
