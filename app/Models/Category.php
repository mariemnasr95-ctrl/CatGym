<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Category extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = ['name'];

    public function classes() { return $this->hasMany(GymClass::class); }
}

