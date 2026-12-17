<?php
namespace App\Services;

use App\Models\PortfolioImageMeta;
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
            // 2560 only for sources wider than 1440, so wide slots (the featured card) stay sharp on large and retina screens.
            foreach ($size[0] > 1440 ? [480,960,1440,2560] : [480,960,1440] as $limit) {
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
            $main = "{$base}-1440.webp";
            $width = min(1440,$size[0]);
            self::remember($main, self::color($source), $width, max(1, (int) round($width*$size[1]/$size[0])));
            return $main;
        } catch (\Throwable $error) {
            Storage::disk('public')->delete($paths);
            report($error);
            throw ValidationException::withMessages([$field=>'ما قدرنا نحفظ الصورة.']);
        } finally { imagedestroy($source); }
    }

    /**
     * Average colour of an image as #rrggbb, for the placeholder shown while it loads.
     * Transparent pixels count less; a mostly transparent cut-out drifts towards the paper colour.
     */
    public static function color(\GdImage $source): string
    {
        $n = 24;
        $small = imagecreatetruecolor($n,$n);
        imagealphablending($small,false); imagesavealpha($small,true);
        imagefill($small,0,0,imagecolorallocatealpha($small,0,0,0,127));
        imagecopyresampled($small,$source,0,0,0,0,$n,$n,imagesx($source),imagesy($source));
        $r = $g = $b = $w = 0.0;
        for ($y = 0; $y < $n; $y++) for ($x = 0; $x < $n; $x++) {
            $c = imagecolorat($small,$x,$y);
            $a = (127 - (($c >> 24) & 0x7f)) / 127;
            $r += (($c >> 16) & 0xff) * $a; $g += (($c >> 8) & 0xff) * $a; $b += ($c & 0xff) * $a; $w += $a;
        }
        imagedestroy($small);
        $paper = [0xfa,0xf9,0xf6]; $opaque = $w / ($n * $n);
        $mix = fn (float $sum, int $bg) => (int) max(0, min(255, round(($w > 0 ? $sum / $w : $bg) * $opaque + $bg * (1 - $opaque))));
        return sprintf('#%02x%02x%02x', $mix($r,$paper[0]), $mix($g,$paper[1]), $mix($b,$paper[2]));
    }

    /** Save colour and size for a stored -1440.webp path. Never breaks an upload if the table is missing. */
    public static function remember(string $path, string $color, ?int $width = null, ?int $height = null): void
    {
        if (!preg_match('#^portfolio/[a-f0-9-]{36}-1440\.webp$#D', $path) || !PortfolioImageMeta::validColor($color)) return;
        try {
            PortfolioImageMeta::updateOrCreate(['path'=>$path], ['color'=>$color,'width'=>$width,'height'=>$height]);
        } catch (\Throwable $error) {
            report($error);
        }
    }

    /** Compute and save colour and size of an image that is already stored (used by kiwi:image-colors). */
    public static function backfill(string $path): ?string
    {
        if (!preg_match('#^portfolio/[a-f0-9-]{36}-1440\.webp$#D', $path)) return null;
        $disk = Storage::disk('public');
        $data = $disk->exists($path) ? $disk->get($path) : null;
        $source = $data ? @imagecreatefromstring($data) : false;
        if (!$source) return null;
        try {
            $color = self::color($source);
            PortfolioImageMeta::updateOrCreate(['path'=>$path], ['color'=>$color,'width'=>imagesx($source),'height'=>imagesy($source)]);
            return $color;
        } finally { imagedestroy($source); }
    }
}
