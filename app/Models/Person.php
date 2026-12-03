<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use CrudTrait;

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
        'identification_type',
        'national_id',
        'passport_number',
        'id_document',
        'country',
        'profile_photo',
    ];

    public function bemRoles()
    {
        return $this->belongsToMany(BemRole::class, 'bem_role_person');
    }

    public function rfidCards()
    {
        return $this->hasMany(RfidCard::class);
    }

    public function cardRequests()
    {
        return $this->hasMany(CardRequest::class);
    }

    public function cardReports()
    {
        return $this->hasMany(CardReport::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function user()
{
    return $this->hasOne(User::class);
}
}
