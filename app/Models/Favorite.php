<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Favorite extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['user_id', 'gym_class_id'];
}
