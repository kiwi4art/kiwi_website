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
                'gallery' => collect($p['gallery'] ?? [])->map(fn ($g) => ['image' => $store($g['image'], 'gallery'), 'label' => $g['label'] ?? ''])->all(),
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

    /** Cover made of up to 4 product images side by side on a 1440x857 canvas. */
    private function storeComposite(array $cover, string $dir, array &$stored): string
    {
        [$w, $h] = [1440, 857];
        $canvas = imagecreatetruecolor($w, $h);
        $hex = ltrim($cover['background'] ?? '#f1f0eb', '#');
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))));
        imagealphablending($canvas, true);
        $items = array_slice($cover['compose'] ?? [], 0, 4);
        $pad = 60; $gap = 40;
        $slot = (int) floor(($w - 2 * $pad - $gap * (count($items) - 1)) / max(1, count($items)));
        foreach ($items as $i => $ref) {
            $img = @imagecreatefromstring($this->load($ref, $dir));
            if (! $img) continue;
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
        return array_filter([$p->cover, ...array_column($p->gallery ?? [], 'image'),
            ...array_merge([], ...array_map(fn ($s) => $s['images'] ?? [], $p->sections ?? []))]);
    }

    private function deleteVariants(array $paths): void
    {
        foreach ($paths as $path) {
            if (! preg_match('#^portfolio/[a-f0-9-]{36}-1440\.webp$#D', (string) $path)) continue;
            Storage::disk('public')->delete(array_map(fn ($w) => preg_replace('/-1440\.webp$/', "-{$w}.webp", $path), [480, 960, 1440]));
        }
    }
}
