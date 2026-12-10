<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class PassType extends Model
{
    use CrudTrait;

    protected $fillable = [
        'name',
        'code',
        'price',
        'currency',
        'duration_hours',
        'description',
        'is_active',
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
}
