<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Plan extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['name', 'duration_days', 'price', 'description'];

    protected $casts = ['price' => 'float', 'duration_days' => 'integer'];
}
