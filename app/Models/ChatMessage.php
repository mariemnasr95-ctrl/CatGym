<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ChatMessage extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = ['thread_user_id', 'sender_id', 'sender_role', 'sender_name', 'body'];
}