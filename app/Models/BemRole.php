<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class BemRole extends Model
{
    use CrudTrait;

    protected $table = 'bem_roles';

    protected $fillable = ['name', 'description','code'];
}
