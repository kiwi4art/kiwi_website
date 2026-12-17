<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Dominant colour (#rrggbb) and pixel size of the -1440.webp variant of a stored portfolio image. */
class PortfolioImageMeta extends Model
{
    protected $table = 'portfolio_image_meta';
    protected $fillable = ['path', 'color', 'width', 'height'];
    protected $casts = ['width'=>'integer', 'height'=>'integer'];

    public static function validColor(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^#[0-9a-f]{6}$/D', $value) ? $value : null;
    }
}
