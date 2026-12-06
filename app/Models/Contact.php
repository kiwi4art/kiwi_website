<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $casts = ['quote_request' => 'array'];

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'subject',
        'message',
        'quote_request'
    ];
}
