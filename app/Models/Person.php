<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Person extends Model
{
    use CrudTrait;
     use SoftDeletes;

     protected $table = 'persons';

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'county',
        'number',
        'country',
        'profile_photo',
    ];

    public function user()
{
    return $this->hasOne(User::class);
}
}
