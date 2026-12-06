<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    protected $table = 'portfolio_projects';
    protected $fillable = ['slug', 'category_id', 'client_id', 'title', 'summary', 'cover', 'gallery', 'year', 'services', 'challenge', 'result', 'before', 'after', 'sections', 'position', 'featured', 'published'];
    protected $casts = ['gallery'=>'array','sections'=>'array','featured'=>'boolean','published'=>'boolean'];
    public function category() { return $this->belongsTo(PortfolioCategory::class, 'category_id'); }
    public function client() { return $this->belongsTo(PortfolioClient::class, 'client_id'); }
}
