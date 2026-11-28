<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Consultation extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['user_id', 'coach_id', 'subject', 'status'];
}
