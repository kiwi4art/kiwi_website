<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioPack extends Model
{
    protected $table = 'portfolio_packs';
    protected $fillable = ['slug', 'name', 'description', 'duration', 'items', 'recommended', 'published', 'position'];
    protected $casts = ['published'=>'boolean','recommended'=>'boolean'];
}
