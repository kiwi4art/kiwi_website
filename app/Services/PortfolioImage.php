<?php
namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PortfolioImage
{
    public static function store(TemporaryUploadedFile $file, string $field): string
    {
        return self::storeBytes($file->get(), $field);
    }

    public static function storeBytes(string $data, string $field): string
    {
        if (!function_exists('imagewebp')) throw ValidationException::withMessages([$field => 'ترميز WebP غير متاح على الخادم.']);
        $size = @getimagesizefromstring($data);
        if (!$size || !in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || $size[0] * $size[1] > 16000000) {
            throw ValidationException::withMessages([$field => 'صورة غير صالحة أو أكبر من 16 ميغابكسل.']);
        }
        $source = @imagecreatefromstring($data);
        if (!$source) throw ValidationException::withMessages([$field => 'ما قدرنا نفتح الصورة.']);
        $base = 'portfolio/'.Str::uuid();
        $paths = [];
        try {
            foreach ([480,960,1440] as $limit) {
                $width = min($limit,$size[0]); $height = max(1, (int) round($width*$size[1]/$size[0]));
                $canvas = imagecreatetruecolor($width,$height);
                imagealphablending($canvas,false); imagesavealpha($canvas,true);
                imagecopyresampled($canvas,$source,0,0,0,0,$width,$height,$size[0],$size[1]);
                ob_start();
                try { $ok = imagewebp($canvas,null,82); } finally { $bytes = ob_get_clean(); imagedestroy($canvas); }
                $path = "{$base}-{$limit}.webp";
                if (!$ok || !$bytes || !Storage::disk('public')->put($path,$bytes)) throw new \RuntimeException('Could not write WebP variant.');
                $paths[] = $path;
            }
            return "{$base}-1440.webp";
        } catch (\Throwable $error) {
            Storage::disk('public')->delete($paths);
            report($error);
            throw ValidationException::withMessages([$field=>'ما قدرنا نحفظ الصورة.']);
        } finally { imagedestroy($source); }
    }
}
