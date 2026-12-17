<?php
namespace Tests\Feature;

use App\Models\PortfolioCategory;
use App\Models\PortfolioImageMeta;
use App\Models\PortfolioProject;
use App\Services\PortfolioImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioImageColorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function png(int $w, int $h, array $rgb, int $alpha = 0): string
    {
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, false); imagesavealpha($img, true);
        imagefill($img, 0, 0, imagecolorallocatealpha($img, $rgb[0], $rgb[1], $rgb[2], $alpha));
        ob_start(); imagepng($img); imagedestroy($img);
        return ob_get_clean();
    }

    private function project(array $attrs): PortfolioProject
    {
        $category = PortfolioCategory::where('slug', 'labels')->firstOrFail();
        $category->update(['active' => true]);
        return PortfolioProject::create($attrs + ['category_id' => $category->id, 'slug' => 'colour-case', 'title' => 'Colour case', 'published' => true]);
    }

    /** Every colour-like field anywhere in the payload is #rrggbb (or null where the field allows it). */
    private function assertOnlyHexColours(array $json): void
    {
        array_walk_recursive($json, function ($value, $key) {
            if (in_array($key, ['color', 'coverColor'], true) && $value !== null) {
                $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/D', $value);
            }
        });
        foreach ($json['projects'] as $p) foreach ($p['caseStudy']['sections'] as $s) foreach ($s['colors'] as $c) {
            $this->assertTrue($c === null || preg_match('/^#[0-9a-f]{6}$/D', $c) === 1, 'bad section colour');
        }
    }

    /** Backfill reads the lossy WebP variant, so allow a small drift per channel. */
    private function assertNearColour(string $expected, ?string $actual): void
    {
        $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/D', (string) $actual);
        foreach ([1, 3, 5] as $i) $this->assertLessThanOrEqual(6, abs(hexdec(substr($expected, $i, 2)) - hexdec(substr($actual, $i, 2))), "$actual is not near $expected");
    }

    public function test_store_bytes_saves_colour_and_size(): void
    {
        $path = PortfolioImage::storeBytes($this->png(1600, 800, [255, 0, 0]), 'cover');
        $meta = PortfolioImageMeta::where('path', $path)->firstOrFail();
        $this->assertSame('#ff0000', $meta->color);
        $this->assertSame([1440, 720], [$meta->width, $meta->height]);
    }

    public function test_wide_source_gets_a_2560_variant_in_the_srcset(): void
    {
        $cover = PortfolioImage::storeBytes($this->png(3000, 1500, [40, 90, 30]), 'cover');
        $wide = str_replace('-1440.webp', '-2560.webp', $cover);
        Storage::disk('public')->assertExists($wide);
        $this->project(['cover' => $cover]);
        $srcset = $this->getJson('/api/portfolio')->assertOk()->json('projects.0.gallery.0.srcset');
        $this->assertStringEndsWith('/storage/'.$cover.' 1440w, /storage/'.$wide.' 2560w', $srcset);

        $small = PortfolioImage::storeBytes($this->png(1200, 600, [1, 2, 3]), 'cover');
        Storage::disk('public')->assertMissing(str_replace('-1440.webp', '-2560.webp', $small));
    }

    public function test_transparent_cutout_leans_to_paper_colour(): void
    {
        $path = PortfolioImage::storeBytes($this->png(400, 400, [0, 0, 0], 127), 'gallery');
        $this->assertSame('#faf9f6', PortfolioImageMeta::where('path', $path)->value('color'));
    }

    public function test_api_returns_colours_sizes_and_video_bytes(): void
    {
        $cover = PortfolioImage::storeBytes($this->png(1200, 600, [16, 32, 48]), 'cover');
        $shot = PortfolioImage::storeBytes($this->png(800, 800, [200, 160, 60]), 'gallery');
        $section = PortfolioImage::storeBytes($this->png(500, 500, [10, 200, 10]), 'sections');
        $video = 'portfolio/videos/12345678-1234-1234-1234-123456789abc.mp4';
        Storage::disk('public')->put($video, str_repeat('v', 4321));
        $this->project(['cover' => $cover, 'gallery' => [['image' => $shot, 'video' => $video, 'label' => 'Video']],
            'sections' => [['title' => 'Section', 'text' => 'Text', 'images' => [$section]]]]);

        $res = $this->getJson('/api/portfolio')->assertOk()
            ->assertJsonPath('projects.0.coverColor', '#102030')
            ->assertJsonPath('projects.0.gallery.0.color', '#102030')
            ->assertJsonPath('projects.0.gallery.0.width', 1200)
            ->assertJsonPath('projects.0.gallery.0.height', 600)
            ->assertJsonPath('projects.0.gallery.1.color', '#c8a03c')
            ->assertJsonPath('projects.0.gallery.1.videoBytes', 4321)
            ->assertJsonPath('projects.0.caseStudy.sections.0.colors', ['#0ac80a']);
        $this->assertStringEndsWith('-480.webp 480w, /storage/'.str_replace('-1440.webp', '-960.webp', $cover).' 960w, /storage/'.$cover.' 1200w',
            $res->json('projects.0.gallery.0.srcset'));
        $this->assertArrayNotHasKey('videoBytes', $res->json('projects.0.gallery.0'));
        $this->assertOnlyHexColours($res->json());
    }

    public function test_api_never_passes_through_an_invalid_colour(): void
    {
        $cover = PortfolioImage::storeBytes($this->png(600, 300, [1, 2, 3]), 'cover');
        $shot = PortfolioImage::storeBytes($this->png(600, 300, [4, 5, 6]), 'gallery');
        DB::table('portfolio_image_meta')->where('path', $cover)->update(['color' => 'red;}x']);
        DB::table('portfolio_image_meta')->where('path', $shot)->update(['color' => '#ABCDEF']);
        $this->project(['cover' => $cover, 'gallery' => [['image' => $shot]], 'sections' => [['title' => 'S', 'text' => 'T', 'images' => [$cover]]]]);

        $res = $this->getJson('/api/portfolio')->assertOk()
            ->assertJsonPath('projects.0.coverColor', null)
            ->assertJsonPath('projects.0.caseStudy.sections.0.colors', [null]);
        $this->assertArrayNotHasKey('color', $res->json('projects.0.gallery.0'));
        $this->assertArrayNotHasKey('color', $res->json('projects.0.gallery.1'));
        $res->assertDontSee('red;}x', false)->assertDontSee('#ABCDEF', false);
        $this->assertOnlyHexColours($res->json());
    }

    public function test_images_without_colour_still_work(): void
    {
        $img = 'portfolio/12345678-1234-1234-1234-123456789abc-1440.webp';
        Storage::disk('public')->put($img, 'legacy fixture');
        $this->project(['cover' => $img]);
        $res = $this->getJson('/api/portfolio')->assertOk()->assertJsonPath('projects.0.coverColor', null);
        $this->assertArrayNotHasKey('color', $res->json('projects.0.gallery.0'));
    }

    public function test_backfill_command_fills_missing_colours_only(): void
    {
        $a = PortfolioImage::storeBytes($this->png(300, 300, [0, 0, 255]), 'cover');
        $b = PortfolioImage::storeBytes($this->png(300, 300, [0, 255, 0]), 'cover');
        PortfolioImageMeta::query()->delete();
        PortfolioImageMeta::create(['path' => $b, 'color' => '#123456']);

        $this->artisan('kiwi:image-colors')->expectsOutputToContain('Colours stored: 1. Already known: 1.')->assertSuccessful();
        $this->assertNearColour('#0000ff', PortfolioImageMeta::where('path', $a)->value('color'));
        $this->assertSame([300, 300], [PortfolioImageMeta::where('path', $a)->value('width'), PortfolioImageMeta::where('path', $a)->value('height')]);
        $this->assertSame('#123456', PortfolioImageMeta::where('path', $b)->value('color'));

        $this->artisan('kiwi:image-colors', ['--force' => true])->expectsOutputToContain('Colours stored: 2.')->assertSuccessful();
        $this->assertNearColour('#00ff00', PortfolioImageMeta::where('path', $b)->value('color'));
    }
}
