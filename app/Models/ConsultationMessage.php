<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ConsultationMessage extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['consultation_id', 'user_id', 'user_name', 'message'];
}
