<?php
namespace Tests\Feature;

use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpdateNeomLiveMediaTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->dir = sys_get_temp_dir().'/neom-live-'.uniqid();
        mkdir($this->dir.'/videos', 0777, true);
        $img = imagecreatetruecolor(2880, 1714); imagejpeg($img, $this->dir.'/cover-packaging.jpg'); imagedestroy($img);
        $img = imagecreatetruecolor(1080, 1920); imagejpeg($img, $this->dir.'/social-leaf-to-tin.jpg'); imagedestroy($img);
        file_put_contents($this->dir.'/videos/social-leaf-to-tin.mp4', "\0\0\0\x20ftypisom".str_repeat('v', 100));
        $labels = PortfolioCategory::where('slug', 'labels')->first();
        $social = PortfolioCategory::firstOrCreate(['slug' => 'social'], ['name' => 'سوشال', 'active' => true]);
        PortfolioProject::create(['slug' => 'neom-gardens-packaging', 'category_id' => $labels->id, 'title' => 'Pack', 'published' => true, 'featured' => true, 'cover' => 'portfolio/11111111-1111-1111-1111-111111111111-1440.webp']);
        PortfolioProject::create(['slug' => 'neom-gardens-social', 'category_id' => $social->id, 'title' => 'Social', 'published' => true,
            'gallery' => [['image' => 'portfolio/22222222-2222-2222-2222-222222222222-1440.webp', 'video' => 'portfolio/videos/33333333-3333-3333-3333-333333333333.mp4', 'label' => 'POV']]]);
    }

    public function test_dry_run_writes_nothing(): void
    {
        $this->artisan('kiwi:update-neom-media', ['--dir' => $this->dir])->assertSuccessful();
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertCount(1, PortfolioProject::where('slug', 'neom-gardens-social')->first()->gallery);
    }

    public function test_apply_sets_sharp_cover_and_reel_first_and_is_idempotent(): void
    {
        $this->artisan('kiwi:update-neom-media', ['--dir' => $this->dir, '--apply' => true])->assertSuccessful();
        $pack = PortfolioProject::where('slug', 'neom-gardens-packaging')->first();
        $this->assertTrue($pack->published && $pack->featured);
        Storage::disk('public')->assertExists(str_replace('-1440.webp', '-2560.webp', $pack->cover));
        $gallery = PortfolioProject::where('slug', 'neom-gardens-social')->first()->gallery;
        $this->assertCount(2, $gallery);
        $this->assertSame('ورقة، حشوة، لفّة… وبعدها العلبة', $gallery[0]['label']);
        $this->assertMatchesRegularExpression('#^portfolio/videos/[a-f0-9-]{36}\.mp4$#', $gallery[0]['video']);
        $this->assertSame('POV', $gallery[1]['label']);

        $files = count(Storage::disk('public')->allFiles());
        $this->artisan('kiwi:update-neom-media', ['--dir' => $this->dir, '--apply' => true])->assertSuccessful();
        $this->assertCount($files, Storage::disk('public')->allFiles());
        $this->assertCount(2, PortfolioProject::where('slug', 'neom-gardens-social')->first()->gallery);
    }
}
