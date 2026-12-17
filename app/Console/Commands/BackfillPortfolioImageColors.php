<?php
namespace App\Console\Commands;

use App\Models\PortfolioImageMeta;
use App\Services\PortfolioImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class BackfillPortfolioImageColors extends Command
{
    protected $signature = 'kiwi:image-colors {--force : Recompute images that already have a colour}';
    protected $description = 'Store the placeholder colour and size of every portfolio image already on the public disk. Safe to re-run; reads images, writes only portfolio_image_meta.';

    public function handle(): int
    {
        $paths = collect(Storage::disk('public')->files('portfolio'))
            ->filter(fn ($p) => preg_match('#^portfolio/[a-f0-9-]{36}-1440\.webp$#D', $p))->values();
        $known = $this->option('force') ? collect() : PortfolioImageMeta::whereIn('path', $paths)->pluck('path')->flip();
        [$done, $skipped, $failed] = [0, 0, 0];
        foreach ($paths as $path) {
            if ($known->has($path)) { $skipped++; continue; }
            $color = PortfolioImage::backfill($path);
            if ($color) { $done++; $this->line("{$color}  {$path}"); } else { $failed++; $this->warn("Could not read {$path}"); }
        }
        $this->info("Colours stored: {$done}. Already known: {$skipped}. Unreadable: {$failed}. Images found: {$paths->count()}.");
        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
