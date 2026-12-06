<?php

namespace Tests\Feature;

use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class KiwiReleaseGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_neom_draft_requires_explicit_safe_apply_and_is_idempotent(): void
    {
        config(['kiwi.staging_noindex' => true]);
        $this->artisan('kiwi:prepare-neom-draft')->assertSuccessful();
        $this->assertDatabaseCount('portfolio_projects', 0);

        config(['kiwi.staging_noindex' => false]);
        $this->artisan('kiwi:prepare-neom-draft', ['--apply' => true])->assertFailed();
        $this->assertDatabaseCount('portfolio_projects', 0);

        config(['kiwi.staging_noindex' => true]);
        $this->artisan('kiwi:prepare-neom-draft', ['--apply' => true])->assertSuccessful();
        $project = PortfolioProject::query()->where('slug', 'neom-gardens-packaging')->sole();
        $this->assertFalse($project->published);
        $this->assertFalse($project->featured);
        $this->assertNull($project->cover);
        $this->assertNull($project->client_id);
        $this->assertNull($project->summary);
        $this->assertSame('labels', $project->category->slug);
        $this->getJson('/api/portfolio')->assertOk()->assertJsonCount(0, 'projects');

        $project->update(['title' => 'edited by an operator']);
        $this->artisan('kiwi:prepare-neom-draft', ['--apply' => true])->assertSuccessful();
        $this->assertSame('edited by an operator', $project->fresh()->title);
        $this->assertDatabaseCount('portfolio_projects', 1);

        $project->update(['published' => true]);
        $this->artisan('kiwi:prepare-neom-draft', ['--apply' => true])->assertFailed();
        $this->assertTrue($project->fresh()->published);
    }

    public function test_release_gate_counts_decodable_public_media_and_rejects_any_test_marker(): void
    {
        $disk = Storage::fake('public');
        $previous = public_path();
        $this->app->usePublicPath(storage_path('framework/testing/kiwi-public-'.Str::uuid()));
        File::makeDirectory(public_path(), 0755, true);
        try {
            $this->artisan('kiwi:check-release')->expectsOutput('Published: 0; valid covers: 0; packaging: 0.')->assertFailed();
            $cover = 'portfolio/'.Str::uuid().'-1440.webp';
            $img = imagecreatetruecolor(32, 32);
            ob_start();
            imagewebp($img);
            $disk->put($cover, ob_get_clean());

            $this->project('labels', 'لصاقة منتج', $cover);
            $this->project('labels', 'تغليف منتج', $cover);
            $website = $this->project('web', 'واجهة متجر', $cover);
            $this->artisan('kiwi:check-release')->assertFailed();
            symlink($disk->path(''), public_path('storage'));
            $this->artisan('kiwi:check-release')->expectsOutput('Published: 3; valid covers: 3; packaging: 2.')->assertSuccessful();

            $arabic = $this->project('labels', 'مشروع اختبار داخلي', null, false);
            $english = $this->project('web', 'TeST fixture', null, false);
            $this->artisan('kiwi:check-release')
                ->expectsOutput("Project #{$arabic->id} contains a test marker.")
                ->expectsOutput("Project #{$english->id} contains a test marker.")->assertFailed();
            $arabic->delete();
            $english->delete();

            $extra = $this->project('web', 'صفحة متجر', $cover);
            $this->artisan('kiwi:check-release')->expectsOutput('Packaging must be a strict majority of all published projects.')->assertFailed();
            $extra->delete();

            $invalid = 'portfolio/'.Str::uuid().'-1440.webp';
            $disk->put($invalid, 'not a real WebP');
            $website->update(['cover' => $invalid]);
            $this->artisan('kiwi:check-release')->expectsOutput("Published project #{$website->id} has no valid cover image.")->assertFailed();

            $website->update(['cover' => $cover]);
            $website->category->update(['active' => false]);
            $this->artisan('kiwi:check-release')->expectsOutput("Published project #{$website->id} has no public category.")->assertFailed();
        } finally {
            if (is_link(public_path('storage'))) {
                unlink(public_path('storage'));
            }
            File::deleteDirectory(public_path());
            $this->app->usePublicPath($previous);
        }
    }

    private function project(string $category, string $title, ?string $cover, bool $published = true): PortfolioProject
    {
        return PortfolioProject::create([
            'slug' => (string) Str::uuid(), 'category_id' => PortfolioCategory::whereSlug($category)->sole()->id,
            'title' => $title, 'cover' => $cover, 'published' => $published,
        ]);
    }
}
