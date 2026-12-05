<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Stop extends Model
{
    use CrudTrait;

    protected $fillable = ['name', 'location'];

    public function routeStops()
    {
        return $this->hasMany(RouteStop::class);
    }
}
