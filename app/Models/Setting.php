<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'title',
        'description',
        'phone_number',
        'email',
        'address',
        'facebook_url',
        'instagram_url',
        'x_url',
        'linkedin_url',
        'google_map_url',
        'services_section_text',
        'team_section_text',
        'testimonials_section_text',
        'contact_section_text',
    ];
}
