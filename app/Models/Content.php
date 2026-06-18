<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = [
        'title',
        'sub_title',
        'description',
        'image_path',
        'index',
        'type',
    ];
}
