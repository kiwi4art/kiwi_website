<?php

namespace App\Console\Commands;

use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Services\PortfolioImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Imports the Neom Gardens case studies from database/neom-case/manifest.json.
 * Projects are always saved unpublished and unfeatured: an editor publishes them in Filament.
 * A project that is already published is never touched.
 */
class ImportNeomCaseStudy extends Command
{
    protected $signature = 'kiwi:import-neom-case
        {--apply : Write the projects (default is a dry run)}
        {--refresh : Replace the media of an existing unpublished project}
        {--manifest= : Path to a manifest.json (default database/neom-case/manifest.json)}';
    protected $description = 'Import the Neom Gardens case studies as unpublished portfolio projects';

    /** Remote images may only come from the client's own private-label media. */
    public const REMOTE_PREFIX = 'https://neom-gardens.com/storage/private-label/';

    public const MAX_VIDEO = 20 * 1024 * 1024;

    private array $bytes = [];

    public function handle(): int
    {
        $path = $this->option('manifest') ?: database_path('neom-case/manifest.json');
        $dir = dirname($path);
        $manifest = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;
        if (! is_array($manifest) || ! is_array($manifest['projects'] ?? null)) {
            $this->error('Manifest missing or invalid: '.$path);
            return self::FAILURE;
        }

        $errors = [];
        foreach ($manifest['projects'] as $i => $p) {
            $label = $p['slug'] ?? "#{$i}";
            if (! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', (string) ($p['slug'] ?? ''))) $errors[] = "{$label}: invalid slug";
            if (blank($p['title'] ?? null)) $errors[] = "{$label}: missing title";
            if (! PortfolioCategory::where('slug', $p['category'] ?? '')->where('active', true)->exists()) $errors[] = "{$label}: inactive or missing category";
            foreach ($this->files($p) as $file) {
                if ($this->isRemote($file)) {
                    if (! str_starts_with($file, self::REMOTE_PREFIX) || str_contains($file, '..')) $errors[] = "{$label}: remote image not allowed {$file}";
                } elseif (! is_file($dir.'/'.$file)) {
                    $errors[] = "{$label}: missing file {$file}";
                }
            }
            if (blank($p['cover'] ?? null)) $errors[] = "{$label}: missing cover";
            foreach ($this->videos($p) as $video) {
                $file = $dir.'/'.$video;
                if (! preg_match('#^videos/[a-z0-9-]+\.mp4$#D', $video) || ! is_file($file)) $errors[] = "{$label}: missing video {$video}";
                elseif (filesize($file) > self::MAX_VIDEO || substr((string) file_get_contents($file, false, null, 4, 4), 0, 4) !== 'ftyp') $errors[] = "{$label}: invalid video {$video}";
            }
        }
        if ($errors) {
            foreach ($errors as $e) $this->error($e);
            return self::FAILURE;
        }

        foreach ($manifest['projects'] as $p) {
            $existing = PortfolioProject::where('slug', $p['slug'])->first();
            if ($existing?->published || $existing?->featured) {
                $this->warn("{$p['slug']}: already public, skipped.");
                continue;
            }
            if ($existing && $existing->cover && ! $this->option('refresh')) {
                $this->line("{$p['slug']}: draft already has media, skipped (use --refresh).");
                continue;
            }
            $count = count($this->files($p));
            if (! $this->option('apply')) {
                $this->line("Dry run: {$p['slug']} \"{$p['title']}\" with {$count} images, unpublished.");
                continue;
            }
            try {
                foreach ($this->files($p) as $file) $this->load($file, $dir);
            } catch (Throwable $e) {
                $this->error("{$p['slug']}: ".$e->getMessage().'. Nothing written for this project.');
                return self::FAILURE;
            }
            $this->importProject($p, $dir, $existing);
            $this->info("{$p['slug']}: saved as an unpublished draft with {$count} images.");
        }

        if (! $this->option('apply')) $this->line('Nothing written. Re-run with --apply.');
        return self::SUCCESS;
    }

    private function importProject(array $p, string $dir, ?PortfolioProject $existing): void
    {
        $stored = [];
        $store = function (string $file, string $field) use ($dir, &$stored): string {
            $path = PortfolioImage::storeBytes($this->load($file, $dir), $field);
            $stored[] = $path;
            return $path;
        };

        try {
            $data = [
                'category_id' => PortfolioCategory::where('slug', $p['category'])->value('id'),
                'title' => $p['title'],
                'summary' => $p['summary'] ?? null,
                'year' => $p['year'] ?? null,
                'services' => $p['services'] ?? null,
                'challenge' => $p['challenge'] ?? null,
                'result' => $p['result'] ?? null,
                'position' => $p['position'] ?? 0,
                'cover' => is_array($p['cover'])
                    ? $this->storeComposite($p['cover'], $dir, $stored)
                    : $store($p['cover'], 'cover'),
                'gallery' => collect($p['gallery'] ?? [])->map(fn ($g) => array_filter([
                    'image' => $this->isCutout($g) ? $this->storeCutout($g['image'], $dir, $stored) : $store($g['image'], 'gallery'),
                    'cutout' => $this->isCutout($g) ? true : null,
                    'video' => isset($g['video']) ? $this->storeVideo($dir.'/'.$g['video'], $stored) : null,
                    'label' => $g['label'] ?? '',
                ], fn ($v) => $v !== null))->all(),
                'sections' => collect($p['sections'] ?? [])->map(fn ($s) => [
                    'title' => $s['title'], 'text' => $s['text'] ?? '',
                    'images' => array_map(fn ($f) => $store($f, 'sections'), $s['images'] ?? []),
                ])->all(),
                'published' => false,
                'featured' => false,
            ];
            $old = $existing ? $this->storedPaths($existing) : [];
            DB::transaction(fn () => PortfolioProject::updateOrCreate(['slug' => $p['slug']], $data));
            $this->deleteVariants($old);
        } catch (Throwable $e) {
            $this->deleteVariants($stored);
            throw $e;
        }
    }

    /** Product mockups (remote partner images, or local ones marked "cutout") are kept as transparent cut-outs. */
    private function isCutout(array $g): bool
    {
        return $this->isRemote($g['image']) || ! empty($g['cutout']);
    }

    private function isRemote(string $ref): bool
    {
        return str_starts_with($ref, 'https://') || str_starts_with($ref, 'http://');
    }

    /** Bytes of a local manifest file or an allowed remote image, fetched once. */
    private function load(string $ref, string $dir): string
    {
        if (isset($this->bytes[$ref])) return $this->bytes[$ref];
        if (! $this->isRemote($ref)) return $this->bytes[$ref] = (string) file_get_contents($dir.'/'.$ref);
        $response = Http::timeout(30)->retry(2, 1000, throw: false)->get($ref);
        $body = $response->successful() ? $response->body() : '';
        if ($body === '' || strlen($body) > 8 * 1024 * 1024 || ! @getimagesizefromstring($body)) {
            throw new \RuntimeException("could not download image {$ref} (HTTP {$response->status()})");
        }
        return $this->bytes[$ref] = $body;
    }

    /** Crop transparent or near-white margins so every product fills its slot the same way. */
    private function trim(\GdImage $img): \GdImage
    {
        [$w, $h] = [imagesx($img), imagesy($img)];
        $blank = function (int $x, int $y) use ($img): bool {
            $c = imagecolorat($img, $x, $y);
            $a = ($c >> 24) & 0x7F;
            return $a > 100 || ((($c >> 16) & 0xFF) > 238 && (($c >> 8) & 0xFF) > 238 && ($c & 0xFF) > 238);
        };
        $step = max(1, (int) floor(min($w, $h) / 400));
        [$x0, $y0, $x1, $y1] = [$w, $h, -1, -1];
        for ($y = 0; $y < $h; $y += $step) {
            for ($x = 0; $x < $w; $x += $step) {
                if ($blank($x, $y)) continue;
                $x0 = min($x0, $x); $x1 = max($x1, $x); $y0 = min($y0, $y); $y1 = max($y1, $y);
            }
        }
        if ($x1 < 0) return $img;
        $m = 2 * $step;
        $x0 = max(0, $x0 - $m); $y0 = max(0, $y0 - $m); $x1 = min($w - 1, $x1 + $m); $y1 = min($h - 1, $y1 + $m);
        $out = imagecreatetruecolor($x1 - $x0 + 1, $y1 - $y0 + 1);
        imagealphablending($out, false); imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        imagecopy($out, $img, 0, 0, $x0, $y0, $x1 - $x0 + 1, $y1 - $y0 + 1);
        imagedestroy($img);
        return $out;
    }


    /** Remote product mockup stored as a transparent cut-out, cropped to the product. */
    private function storeCutout(string $ref, string $dir, array &$stored): string
    {
        $img = @imagecreatefromstring($this->load($ref, $dir));
        if (! $img) throw new \RuntimeException("could not read image {$ref}");
        $img = $this->trim($this->cutout($img));
        ob_start();
        imagepng($img);
        $png = (string) ob_get_clean();
        imagedestroy($img);
        $path = PortfolioImage::storeBytes($png, 'gallery');
        $stored[] = $path;
        return $path;
    }

    /**
     * Make a flat studio background transparent: flood-fill from the edges over pixels close to the
     * border colour, with a soft edge. Images that already have transparent edges, or whose edges are
     * not one flat colour (photos), come back unchanged apart from size.
     */
    private function cutout(\GdImage $src): \GdImage
    {
        [$sw, $sh] = [imagesx($src), imagesy($src)];
        $scale = min(1, 1440 / max($sw, $sh));
        [$w, $h] = [max(1, (int) round($sw * $scale)), max(1, (int) round($sh * $scale))];
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, false); imagesavealpha($img, true);
        imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
        imagecopyresampled($img, $src, 0, 0, 0, 0, $w, $h, $sw, $sh);
        imagedestroy($src);

        $border = [];
        $n = 0; $clear = 0;
        foreach ([[0, 1, 0], [0, 1, $h - 1], [1, 0, 0], [1, 0, $w - 1]] as [$vertical, , $fixed]) {
            $len = $vertical ? $h : $w;
            for ($i = 0; $i < $len; $i += max(1, (int) ($len / 60))) {
                $c = $vertical ? imagecolorat($img, $fixed, $i) : imagecolorat($img, $i, $fixed);
                $n++;
                if ((($c >> 24) & 0x7F) > 100) { $clear++; continue; }
                $border[] = [($c >> 16) & 0xFF, ($c >> 8) & 0xFF, $c & 0xFF];
            }
        }
        if ($clear > $n * 0.5 || ! $border) return $img;
        $bg = [0, 0, 0];
        foreach ([0, 1, 2] as $k) { $v = array_column($border, $k); sort($v); $bg[$k] = $v[intdiv(count($v), 2)]; }
        $close = count(array_filter($border, fn ($p) => abs($p[0] - $bg[0]) + abs($p[1] - $bg[1]) + abs($p[2] - $bg[2]) < 45));
        if ($close < count($border) * 0.85) return $img;

        $hard = 48; $soft = 96;
        $dist = function (int $c) use ($bg): int {
            return abs((($c >> 16) & 0xFF) - $bg[0]) + abs((($c >> 8) & 0xFF) - $bg[1]) + abs(($c & 0xFF) - $bg[2]);
        };
        $seen = str_repeat("\0", $w * $h);
        $stack = [];
        for ($x = 0; $x < $w; $x++) { $stack[] = $x; $stack[] = ($h - 1) * $w + $x; }
        for ($y = 0; $y < $h; $y++) { $stack[] = $y * $w; $stack[] = $y * $w + $w - 1; }
        while ($stack) {
            $i = array_pop($stack);
            if ($seen[$i] !== "\0") continue;
            $seen[$i] = "\1";
            $x = $i % $w; $y = intdiv($i, $w);
            $c = imagecolorat($img, $x, $y);
            if ((($c >> 24) & 0x7F) > 100) { $d = 0; } else { $d = $dist($c); }
            if ($d >= $soft) continue;
            $alpha = $d < $hard ? 127 : (int) round(127 * ($soft - $d) / ($soft - $hard));
            imagesetpixel($img, $x, $y, imagecolorallocatealpha($img, ($c >> 16) & 0xFF, ($c >> 8) & 0xFF, $c & 0xFF, max((($c >> 24) & 0x7F), $alpha)));
            if ($d >= $hard) continue;
            if ($x > 0) $stack[] = $i - 1;
            if ($x < $w - 1) $stack[] = $i + 1;
            if ($y > 0) $stack[] = $i - $w;
            if ($y < $h - 1) $stack[] = $i + $w;
        }
        return $img;
    }

    /** A pale background tinted with the products' main colour. */
    private function tint(array $items): array
    {
        [$r, $g, $b, $n] = [0, 0, 0, 0];
        foreach ($items as $img) {
            [$w, $h] = [imagesx($img), imagesy($img)];
            $step = max(1, (int) (max($w, $h) / 80));
            for ($y = 0; $y < $h; $y += $step) {
                for ($x = 0; $x < $w; $x += $step) {
                    $c = imagecolorat($img, $x, $y);
                    if ((($c >> 24) & 0x7F) > 40) continue;
                    [$pr, $pg, $pb] = [($c >> 16) & 0xFF, ($c >> 8) & 0xFF, $c & 0xFF];
                    if (max($pr, $pg, $pb) - min($pr, $pg, $pb) < 60) continue;
                    $r += $pr; $g += $pg; $b += $pb; $n++;
                }
            }
        }
        if (! $n) return [244, 241, 234];
        $mix = fn ($v) => (int) round(255 * 0.84 + ($v / $n) * 0.16);
        return [$mix($r), $mix($g), $mix($b)];
    }

    /** Cover made of up to 3 product images side by side on a 1440x857 canvas. */
    private function storeComposite(array $cover, string $dir, array &$stored): string
    {
        [$w, $h] = [1440, 857];
        $canvas = imagecreatetruecolor($w, $h);
        $items = [];
        foreach (array_slice($cover['compose'] ?? [], 0, 3) as $ref) {
            $img = @imagecreatefromstring($this->load($ref, $dir));
            if ($img) $items[] = $this->trim($this->cutout($img));
        }
        $hex = ltrim($cover['background'] ?? '', '#');
        [$r, $g, $b] = strlen($hex) === 6
            ? [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))]
            : $this->tint($items);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, $r, $g, $b));
        imagealphablending($canvas, true);
        $pad = 56; $gap = 24;
        $slot = (int) floor(($w - 2 * $pad - $gap * (count($items) - 1)) / max(1, count($items)));
        foreach ($items as $i => $img) {
            $scale = min($slot / imagesx($img), ($h - 2 * $pad) / imagesy($img));
            $dw = (int) round(imagesx($img) * $scale); $dh = (int) round(imagesy($img) * $scale);
            imagecopyresampled($canvas, $img, $pad + $i * ($slot + $gap) + (int) (($slot - $dw) / 2), (int) (($h - $dh) / 2), 0, 0, $dw, $dh, imagesx($img), imagesy($img));
            imagedestroy($img);
        }
        ob_start();
        imagepng($canvas);
        $png = (string) ob_get_clean();
        imagedestroy($canvas);
        $path = PortfolioImage::storeBytes($png, 'cover');
        $stored[] = $path;
        return $path;
    }

    private function storeVideo(string $file, array &$stored): string
    {
        $path = 'portfolio/videos/'.\Illuminate\Support\Str::uuid().'.mp4';
        $stream = fopen($file, 'rb');
        try {
            if (! Storage::disk('public')->writeStream($path, $stream)) throw new \RuntimeException("could not store video {$file}");
        } finally {
            if (is_resource($stream)) fclose($stream);
        }
        $stored[] = $path;
        return $path;
    }

    private function videos(array $p): array
    {
        return array_values(array_filter(array_map(fn ($g) => $g['video'] ?? null, $p['gallery'] ?? [])));
    }

    private function files(array $p): array
    {
        $cover = $p['cover'] ?? null;
        return array_values(array_filter([
            ...(is_array($cover) ? ($cover['compose'] ?? []) : [$cover]),
            ...array_map(fn ($g) => $g['image'] ?? null, $p['gallery'] ?? []),
            ...array_merge([], ...array_map(fn ($s) => $s['images'] ?? [], $p['sections'] ?? [])),
        ]));
    }

    private function storedPaths(PortfolioProject $p): array
    {
        return array_filter([$p->cover, ...array_column($p->gallery ?? [], 'image'), ...array_column($p->gallery ?? [], 'video'),
            ...array_merge([], ...array_map(fn ($s) => $s['images'] ?? [], $p->sections ?? []))]);
    }

    private function deleteVariants(array $paths): void
    {
        foreach ($paths as $path) {
            if (preg_match('#^portfolio/videos/[a-f0-9-]{36}\.mp4$#D', (string) $path)) {
                Storage::disk('public')->delete($path);
                continue;
            }
            if (! preg_match('#^portfolio/[a-f0-9-]{36}-1440\.webp$#D', (string) $path)) continue;
            Storage::disk('public')->delete(array_map(fn ($w) => preg_replace('/-1440\.webp$/', "-{$w}.webp", $path), [480, 960, 1440, 2560]));
        }
    }
}
