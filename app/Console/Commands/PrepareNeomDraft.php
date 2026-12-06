<?php

namespace App\Console\Commands;

use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use Illuminate\Console\Command;
use Throwable;

class PrepareNeomDraft extends Command
{
    protected $signature = 'kiwi:prepare-neom-draft {--apply : Create an unpublished, unfeatured draft on a dedicated non-production database}';
    protected $description = 'Preview or create a private Neom Gardens packaging draft without fabricated content';

    private const SLUG = 'neom-gardens-packaging';
    private const TITLE = 'Neom Gardens | هوية ولصاقات ورق العنب';

    public function handle(): int
    {
        if (! $this->option('apply')) {
            $this->line('Dry run: would create an unpublished, unfeatured draft: '.self::TITLE.' ('.self::SLUG.').');
            $this->line('No images, logo, quote, attribution record, or unverified case-study text will be imported.');

            return self::SUCCESS;
        }

        if (! app()->environment(['local', 'testing', 'staging']) || ! config('kiwi.staging_noindex')) {
            $this->error('Draft setup is restricted to local/testing/staging with KIWI_STAGING_NOINDEX=true. Verify that the database is isolated first.');

            return self::FAILURE;
        }

        try {
            $category = PortfolioCategory::query()->where('slug', 'labels')->first();
            if (! $category || ! $category->active) {
                $this->error('The active packaging category is missing. Run the launch migrations first.');

                return self::FAILURE;
            }

            $project = PortfolioProject::query()->firstOrCreate(['slug' => self::SLUG], [
                'category_id' => $category->id,
                'title' => self::TITLE,
                'published' => false,
                'featured' => false,
            ]);

            if ($project->wasRecentlyCreated) {
                $this->info('Private draft created without images or claims. It is not published.');
                return self::SUCCESS;
            }

            if ($project->published || $project->featured) {
                $this->error('A public or featured record already uses the draft slug. No changes made; have an editor review it.');
                return self::FAILURE;
            }

            $this->line('Private draft already exists. No changes made.');

            return self::SUCCESS;
        } catch (Throwable $error) {
            $this->error('Could not prepare a draft. Verify the non-production database and run its migrations.');
            if ($this->output->isVerbose()) {
                report($error);
            }

            return self::FAILURE;
        }
    }
}
