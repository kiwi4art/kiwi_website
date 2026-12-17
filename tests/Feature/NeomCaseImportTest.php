<?php

namespace Tests\Feature;

use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NeomCaseImportTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->dir = sys_get_temp_dir().'/neom-case-'.uniqid();
        mkdir($this->dir);
        foreach (['cover.png', 'a.png', 'b.png'] as $name) {
            $img = imagecreatetruecolor(1600, 900);
            imagepng($img, $this->dir.'/'.$name);
            imagedestroy($img);
        }
    }

    private function manifest(array $overrides = []): string
    {
        $project = array_merge([
            'slug' => 'neom-gardens-packaging', 'category' => 'labels', 'title' => 'Neom Gardens | تغليف',
            'summary' => 'ملخص', 'cover' => 'cover.png',
            'gallery' => [['image' => 'a.png', 'label' => 'علبة']],
            'sections' => [['title' => 'العلب', 'text' => 'نص', 'images' => ['b.png']]],
        ], $overrides);
        file_put_contents($this->dir.'/manifest.json', json_encode(['projects' => [$project]]));
        return $this->dir.'/manifest.json';
    }

    public function test_dry_run_writes_nothing(): void
    {
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $this->manifest()])->assertSuccessful();
        $this->assertSame(0, PortfolioProject::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_apply_creates_unpublished_project_with_webp_media(): void
    {
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $this->manifest(), '--apply' => true])->assertSuccessful();
        $p = PortfolioProject::where('slug', 'neom-gardens-packaging')->firstOrFail();
        $this->assertFalse($p->published);
        $this->assertFalse($p->featured);
        $this->assertMatchesRegularExpression('#^portfolio/[a-f0-9-]{36}-1440\.webp$#', $p->cover);
        $this->assertCount(1, $p->gallery);
        $this->assertCount(1, $p->sections[0]['images']);
        $this->assertCount(12, Storage::disk('public')->allFiles());
    }

    public function test_published_project_is_never_touched(): void
    {
        $cat = PortfolioCategory::where('slug', 'labels')->first();
        PortfolioProject::create(['slug' => 'neom-gardens-packaging', 'category_id' => $cat->id, 'title' => 'Live', 'published' => true]);
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $this->manifest(), '--apply' => true, '--refresh' => true])->assertSuccessful();
        $this->assertSame('Live', PortfolioProject::first()->title);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_refresh_replaces_media_of_draft_and_cleans_old_files(): void
    {
        $m = $this->manifest();
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertSuccessful();
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertSuccessful();
        $this->assertCount(12, Storage::disk('public')->allFiles());
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true, '--refresh' => true])->assertSuccessful();
        $this->assertCount(12, Storage::disk('public')->allFiles());
    }

    public function test_missing_file_fails_before_writing(): void
    {
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $this->manifest(['cover' => 'nope.png']), '--apply' => true])->assertFailed();
        $this->assertSame(0, PortfolioProject::count());
    }

    public function test_remote_images_and_composite_cover(): void
    {
        $img = imagecreatetruecolor(500, 700);
        ob_start(); imagewebp($img); $webp = ob_get_clean(); imagedestroy($img);
        Http::fake(['neom-gardens.com/*' => Http::response($webp, 200, ['Content-Type' => 'image/webp'])]);
        $u = 'https://neom-gardens.com/storage/private-label/partners/products/';
        $m = $this->manifest(['slug' => 'neom-partner-x', 'cover' => ['compose' => [$u.'a.webp', $u.'b.webp']],
            'gallery' => [['image' => $u.'a.webp', 'label' => 'A'], ['image' => $u.'b.webp', 'label' => 'B']], 'sections' => []]);
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertSuccessful();
        $p = PortfolioProject::where('slug', 'neom-partner-x')->firstOrFail();
        $this->assertFalse($p->published);
        $size = getimagesizefromstring(Storage::disk('public')->get($p->cover));
        $this->assertSame([1440, 857], [$size[0], $size[1]]);
        $this->assertCount(2, $p->gallery);
        Http::assertSentCount(2);
    }

    public function test_remote_image_outside_allowed_prefix_is_rejected(): void
    {
        Http::fake();
        $m = $this->manifest(['cover' => 'https://example.com/x.webp']);
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertFailed();
        Http::assertNothingSent();
        $this->assertSame(0, PortfolioProject::count());
    }

    public function test_failed_download_writes_nothing(): void
    {
        Http::fake(['*' => Http::response('', 404)]);
        $m = $this->manifest(['cover' => 'https://neom-gardens.com/storage/private-label/partners/products/x.webp']);
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertFailed();
        $this->assertSame(0, PortfolioProject::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_gallery_video_is_stored_and_served(): void
    {
        mkdir($this->dir.'/videos');
        file_put_contents($this->dir.'/videos/clip.mp4', "\x00\x00\x00\x18ftypmp42".str_repeat("\0", 64));
        $m = $this->manifest(['gallery' => [['image' => 'a.png', 'video' => 'videos/clip.mp4', 'label' => 'فيديو']], 'sections' => []]);
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertSuccessful();
        $p = PortfolioProject::firstOrFail();
        $this->assertMatchesRegularExpression('#^portfolio/videos/[a-f0-9-]{36}\.mp4$#', $p->gallery[0]['video']);
        Storage::disk('public')->assertExists($p->gallery[0]['video']);
        $p->update(['published' => true]);
        $json = $this->getJson('/api/portfolio')->assertOk()->json('projects.0.gallery');
        $this->assertSame('/storage/'.$p->gallery[0]['video'], $json[1]['video']);
        $this->assertArrayNotHasKey('video', $json[0]);
    }

    public function test_invalid_video_is_rejected(): void
    {
        mkdir($this->dir.'/videos');
        file_put_contents($this->dir.'/videos/bad.mp4', 'not a video at all');
        $m = $this->manifest(['gallery' => [['image' => 'a.png', 'video' => 'videos/bad.mp4']], 'sections' => []]);
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertFailed();
        $this->assertSame(0, PortfolioProject::count());
    }

    public function test_remote_product_on_white_becomes_transparent_cutout(): void
    {
        $img = imagecreatetruecolor(600, 800);
        imagefill($img, 0, 0, imagecolorallocate($img, 255, 255, 255));
        imagefilledrectangle($img, 200, 200, 400, 600, imagecolorallocate($img, 200, 30, 30));
        ob_start(); imagepng($img); $png = ob_get_clean(); imagedestroy($img);
        Http::fake(['neom-gardens.com/*' => Http::response($png, 200, ['Content-Type' => 'image/png'])]);
        $u = 'https://neom-gardens.com/storage/private-label/partners/products/';
        $m = $this->manifest(['slug' => 'neom-partner-y', 'cover' => ['compose' => [$u.'a.png']],
            'gallery' => [['image' => $u.'a.png', 'label' => 'A']], 'sections' => []]);
        $this->artisan('kiwi:import-neom-case', ['--manifest' => $m, '--apply' => true])->assertSuccessful();
        $p = PortfolioProject::where('slug', 'neom-partner-y')->firstOrFail();
        $this->assertTrue($p->gallery[0]['cutout']);
        $out = imagecreatefromstring(Storage::disk('public')->get($p->gallery[0]['image']));
        $this->assertSame(127, (imagecolorat($out, 0, 0) >> 24) & 0x7F, 'corner should be transparent');
        $mid = imagecolorat($out, intdiv(imagesx($out), 2), intdiv(imagesy($out), 2));
        $this->assertSame(0, ($mid >> 24) & 0x7F, 'product should stay opaque');
        $cover = imagecreatefromstring(Storage::disk('public')->get($p->cover));
        $this->assertNotSame(0xFFFFFF, imagecolorat($cover, 2, 2) & 0xFFFFFF, 'cover background is tinted, not white');
    }
}
