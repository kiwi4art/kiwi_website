<?php

namespace App\Console\Commands;

use App\Http\Controllers\PortfolioController;
use App\Models\PortfolioProject;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

class CheckKiwiRelease extends Command
{
    protected $signature = 'kiwi:check-release';
    protected $description = 'Read-only release gate for portfolio content and covers';

    public function handle(): int
    {
        try {
            return $this->checkPortfolio();
        } catch (Throwable $error) {
            $this->error('Release blocked: portfolio data or media storage could not be checked.');
            if ($this->output->isVerbose()) {
                report($error);
            }

            return self::FAILURE;
        }
    }

    private function checkPortfolio(): int
    {
        $published = $packaging = $valid = 0;
        $blocked = false;
        foreach (PortfolioProject::query()->with('category')->orderBy('id')->lazy() as $project) {
            // Apply the text rule even to drafts. Do not print unapproved titles or asset URLs.
            if (str_contains($project->title, 'اختبار') ||
                preg_match('/(?:^|[^\p{L}\p{N}])(?:test|testing|fixture|dummy)(?:$|[^\p{L}\p{N}])/iu', $project->title) === 1) {
                $blocked = true;
                $this->error("Project #{$project->getKey()} contains a test marker.");
            }

            if (! $project->published) {
                continue;
            }
            ++$published;

            $category = $project->category?->slug;
            if (! $category || ! $project->category->active) {
                $blocked = true;
                $this->error("Published project #{$project->getKey()} has no public category.");
            } elseif (in_array($category, ['packaging', 'labels'], true)) {
                ++$packaging;
            }

            if ($this->hasValidCover($project->cover)) {
                ++$valid;
            } else {
                $blocked = true;
                $this->error("Published project #{$project->getKey()} has no valid cover image.");
            }
        }

        $this->line("Published: {$published}; valid covers: {$valid}; packaging: {$packaging}.");
        if ($valid < 3) {
            $blocked = true;
            $this->error('At least 3 published projects must have valid cover images.');
        }
        if ($packaging * 2 <= $published) {
            $blocked = true;
            $this->error('Packaging must be a strict majority of all published projects.');
        }
        if ($published > 0 && ! $this->hasPublicStorageLink()) {
            $blocked = true;
            $this->error('Public storage is not mapped to the portfolio disk. Run php artisan storage:link and verify an asset returns HTTP 200.');
        }
        if ($blocked) {
            return self::FAILURE;
        }

        $this->info('Portfolio content gate passed. This does not authorize deployment.');

        return self::SUCCESS;
    }

    private function hasValidCover(?string $path): bool
    {
        if (PortfolioController::src($path) === null) {
            return false;
        }

        $disk = Storage::disk('public');
        $bytes = $disk->size($path);
        $image = $bytes > 0 && $bytes <= 25 * 1024 * 1024 ? $disk->get($path) : null;
        $info = is_string($image) ? @getimagesizefromstring($image) : false;
        if ($info === false || $info[2] !== IMAGETYPE_WEBP
            || $info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > 32_000_000) {
            return false;
        }

        // Shape headers alone can accept truncated images; verify the payload decodes.
        return function_exists('imagecreatefromstring') && @imagecreatefromstring($image) !== false;
    }

    private function hasPublicStorageLink(): bool
    {
        $target = realpath(Storage::disk('public')->path(''));
        $served = realpath(public_path('storage'));

        return $target !== false && $served !== false && $target === $served;
    }
}
