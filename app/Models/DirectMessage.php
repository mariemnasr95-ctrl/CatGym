<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class DirectMessage extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['coach_user_id', 'client_user_id', 'sender_id', 'sender_name', 'body'];
}