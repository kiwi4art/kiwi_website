<?php

namespace App\Console\Commands;

use App\Models\PortfolioProject;
use App\Services\PortfolioImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Applies media fixes to the Neom Gardens projects that are already published,
 * which kiwi:import-neom-case never touches:
 *  - the featured packaging card gets the sharp 3-tin cover (database/neom-case/cover-packaging.jpg);
 *  - the social project gets the most-viewed reel as its first video.
 * Text, publish state, featured flag and order of the other items stay as they are.
 * Safe to run twice: a cover that is already the same file and a reel that is already first are left alone.
 */
class UpdateNeomLiveMedia extends Command
{
    protected $signature = 'kiwi:update-neom-media
        {--apply : Write the changes (default is a dry run)}
        {--dir= : Folder with the media (default database/neom-case)}';
    protected $description = 'Put the sharp Neom cover and the most-viewed reel on the published Neom projects';

    public const COVER = ['slug' => 'neom-gardens-packaging', 'file' => 'cover-packaging.jpg'];
    public const REEL = ['slug' => 'neom-gardens-social', 'image' => 'social-leaf-to-tin.jpg',
        'video' => 'videos/social-leaf-to-tin.mp4', 'label' => 'ورقة، حشوة، لفّة… وبعدها العلبة'];

    public function handle(): int
    {
        $dir = rtrim($this->option('dir') ?: database_path('neom-case'), '/');
        $apply = (bool) $this->option('apply');
        foreach ([self::COVER['file'], self::REEL['image'], self::REEL['video']] as $f) {
            if (! is_file($dir.'/'.$f)) {
                $this->error("Missing {$dir}/{$f}. Nothing written.");
                return self::FAILURE;
            }
        }

        $this->cover($dir, $apply);
        $this->reel($dir, $apply);
        if (! $apply) $this->line('Nothing written. Re-run with --apply.');
        return self::SUCCESS;
    }

    private function cover(string $dir, bool $apply): void
    {
        $p = PortfolioProject::where('slug', self::COVER['slug'])->first();
        if (! $p) { $this->warn(self::COVER['slug'].': not found, skipped.'); return; }
        $bytes = (string) file_get_contents($dir.'/'.self::COVER['file']);
        $size = @getimagesizefromstring($bytes);
        $current = $p->cover ? Storage::disk('public')->path(str_replace('-1440.webp', '-2560.webp', $p->cover)) : null;
        if ($current && is_file($current) && $size && (@getimagesize($current)[0] ?? 0) === min(2560, $size[0])) {
            $this->line(self::COVER['slug'].': cover already sharp, left alone.');
            return;
        }
        if (! $apply) { $this->line(self::COVER['slug'].': would replace the cover with '.self::COVER['file'].($size ? " ({$size[0]}x{$size[1]})" : '').'.'); return; }
        $p->update(['cover' => PortfolioImage::storeBytes($bytes, 'cover')]);
        $this->info(self::COVER['slug'].': cover replaced.');
    }

    private function reel(string $dir, bool $apply): void
    {
        $p = PortfolioProject::where('slug', self::REEL['slug'])->first();
        if (! $p) { $this->warn(self::REEL['slug'].': not found, skipped.'); return; }
        $gallery = array_values($p->gallery ?? []);
        $at = collect($gallery)->search(fn ($g) => ($g['label'] ?? '') === self::REEL['label'] && ! empty($g['video']));
        if ($at === 0) { $this->line(self::REEL['slug'].': reel already first, left alone.'); return; }
        if (! $apply) { $this->line(self::REEL['slug'].': would '.($at === false ? 'add' : 'move').' the most-viewed reel to the top.'); return; }
        if ($at !== false) {
            $item = $gallery[$at];
            unset($gallery[$at]);
        } else {
            $video = 'portfolio/videos/'.Str::uuid().'.mp4';
            $stream = fopen($dir.'/'.self::REEL['video'], 'rb');
            try {
                if (! Storage::disk('public')->writeStream($video, $stream)) throw new \RuntimeException('could not store the reel');
            } finally {
                if (is_resource($stream)) fclose($stream);
            }
            $item = ['image' => PortfolioImage::storeBytes((string) file_get_contents($dir.'/'.self::REEL['image']), 'gallery'),
                'video' => $video, 'label' => self::REEL['label']];
        }
        $p->update(['gallery' => array_values([$item, ...$gallery])]);
        $this->info(self::REEL['slug'].': most-viewed reel is now first.');
    }
}
