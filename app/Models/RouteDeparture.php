<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteDeparture extends Model
{
    public $timestamps = false;

    protected $fillable = ['day_group', 'departure_time'];
}
