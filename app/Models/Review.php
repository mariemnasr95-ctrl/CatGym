<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Review extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['user_id', 'user_name', 'gym_class_id', 'stars', 'comment'];

    protected $casts = ['stars' => 'integer'];
}
