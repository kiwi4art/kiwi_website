<?php
namespace App\Http\Controllers;

use App\Models\PortfolioCategory;
use App\Models\PortfolioClient;
use App\Models\PortfolioImageMeta;
use App\Models\PortfolioPack;
use App\Models\PortfolioProject;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public static function src(?string $path): ?string
    {
        if (!$path || !preg_match('#^portfolio/[a-f0-9-]{36}-(480|960|1440|2560)\.webp$#D', $path)) return null;
        return Storage::disk('public')->exists($path) ? '/storage/'.$path : null;
    }

    public static function videoSrc(?string $path): ?string
    {
        if (!$path || !preg_match('#^portfolio/videos/[a-f0-9-]{36}\.mp4$#D', $path)) return null;
        return Storage::disk('public')->exists($path) ? '/storage/'.$path : null;
    }

    /** Size of a stored video in bytes, so the viewer can say how big it is before playing on a slow link. */
    public static function videoBytes(?string $src): ?int
    {
        if (!$src) return null;
        try { $bytes = Storage::disk('public')->size(substr($src,9)); } catch (\Throwable) { return null; }
        return is_int($bytes) && $bytes > 0 ? $bytes : null;
    }

    /** srcset for a /storage/...-1440.webp src. Uses stored widths when known; otherwise reads each variant. */
    private static function srcset(string $src, ?PortfolioImageMeta $meta = null): string
    {
        return collect([480,960,1440,2560])->map(function ($w) use ($src, $meta) {
            $path = preg_replace('/-1440\.webp$/', "-{$w}.webp", substr($src,9));
            if (!self::src($path)) return null;
            if ($w === 2560) {
                // Meta holds the 1440 size; the wide variant's real width comes from its header.
                $dim = @getimagesize(Storage::disk('public')->path($path));
                return $dim && $dim[0] > 1440 ? ['src'=>'/storage/'.$path, 'width'=>$dim[0]] : null;
            }
            if ($meta?->width) return ['src'=>'/storage/'.$path, 'width'=>min($w, $meta->width)];
            $dim = @getimagesizefromstring(Storage::disk('public')->get($path));
            return $dim ? ['src'=>'/storage/'.$path, 'width'=>$dim[0]] : null;
        })->filter()->unique('width')->map(fn ($v) => $v['src'].' '.$v['width'].'w')->implode(', ');
    }

    /** Colour and size rows for every stored image path, keyed by path, in one query. */
    private static function meta(array $paths)
    {
        $paths = array_values(array_unique(array_filter($paths, fn ($p) => is_string($p) && preg_match('#^portfolio/[a-f0-9-]{36}-1440\.webp$#D', $p))));
        if (!$paths) return collect();
        try {
            return PortfolioImageMeta::whereIn('path', $paths)->get()->keyBy('path');
        } catch (\Throwable $error) {
            report($error);
            return collect();
        }
    }

    /** Placeholder fields for an image: color (#rrggbb only), width and height of the largest variant. */
    private static function looks(?string $path, $meta): array
    {
        $row = is_string($path) ? $meta->get($path) : null;
        if (!$row) return [];
        $out = ['color'=>PortfolioImageMeta::validColor($row->color)];
        if ($row->width > 0 && $row->height > 0) $out += ['width'=>(int) $row->width, 'height'=>(int) $row->height];
        return array_filter($out, fn ($v) => $v !== null);
    }

    /** Published projects that the public site can actually show (active category and a real cover). */
    public static function publicProjects()
    {
        $categories = PortfolioCategory::where('active',true)->pluck('id');
        return PortfolioProject::where('published',true)->whereIn('category_id',$categories)
            ->get(['id','slug','cover','category_id'])->filter(fn ($p) => self::src($p->cover))->values();
    }

    public static function hasPublicProjects(): bool
    {
        return self::publicProjects()->isNotEmpty();
    }

    public function __invoke()
    {
        $categories = PortfolioCategory::where('active',true)->orderBy('position')->orderBy('id')->get();
        $rows = PortfolioProject::with(['category','client'])->where('published',true)->whereIn('category_id',$categories->modelKeys())
            ->orderBy('position')->orderBy('id')->get()->filter(fn ($p) => self::src($p->cover));
        $meta = self::meta($rows->flatMap(fn ($p) => [$p->cover, ...array_column($p->gallery ?? [], 'image'),
            ...array_merge([], ...array_map(fn ($s) => (array) ($s['images'] ?? []), $p->sections ?? []))])->all());
        $projects = $rows->map(function (PortfolioProject $p) use ($meta) {
            $cover = self::src($p->cover);
            $gallery = collect([['image'=>$p->cover,'label'=>$p->title], ...($p->gallery ?? [])])
                ->map(function ($row) {
                    $video = self::videoSrc($row['video'] ?? null);
                    return array_filter(['image'=>is_string($row['image'] ?? null) ? $row['image'] : null,'src'=>self::src($row['image'] ?? null),'video'=>$video,'videoBytes'=>self::videoBytes($video),'label'=>$row['label'] ?? '','cutout'=>!empty($row['cutout']) ? true : null], fn ($v) => $v !== null);
                })
                ->filter(fn ($row) => $row['src'] ?? null)->unique('src')
                ->map(fn ($row) => array_diff_key($row, ['image'=>1]) + ['srcset'=>self::srcset($row['src'], isset($row['image']) ? $meta->get($row['image']) : null)] + self::looks($row['image'], $meta))->values()->all();
            $coverColor = self::looks($p->cover, $meta)['color'] ?? null;
            $client = $p->client?->published && $p->client->hasWrittenConsent() ? $p->client : null;
            $before = self::src($p->before);
            $after = self::src($p->after);
            return [
                'id'=>$p->slug,'slug'=>$p->slug,'category'=>$p->category->slug,'title'=>$p->title,
                'client'=>$client?->name ?? '', 'published'=>true,'summary'=>$p->summary ?? '',
                'url'=>'','art'=>$p->category->slug === 'labels' ? 'label' : 'general','cover'=>$cover,'coverColor'=>$coverColor,'gallery'=>$gallery,
                'caseStudy'=>['clientId'=>$client ? (string)$client->id : '', 'year'=>$p->year,'services'=>$p->services,'challenge'=>$p->challenge,'result'=>$p->result,
                    'before'=>$before && $after ? $before : null,'after'=>$before && $after ? $after : null,
                    'sections'=>collect($p->sections ?? [])->map(fn ($s,$index) => [
                        'id'=>'section-'.($index+1),'title'=>$s['title'] ?? '','text'=>$s['text'] ?? '',
                        'images'=>array_values(array_filter(array_map(fn ($path) => self::src($path), $s['images'] ?? []))),
                        'colors'=>array_values(array_map(fn ($path) => self::looks($path, $meta)['color'] ?? null, array_filter($s['images'] ?? [], fn ($path) => self::src($path)))),
                    ])->filter(fn ($s) => filled($s['title']) && (filled($s['text']) || !empty($s['images'])))->values()->all()],
            ];
        })->values();
        $clients = PortfolioClient::where('published',true)->orderBy('id')->get()->filter(fn ($c) => $c->hasWrittenConsent())
            ->map(fn ($c) => ['id'=>(string)$c->id,'name'=>$c->name,'logo'=>self::src($c->logo),'person'=>$c->person,'quote'=>$c->quote,'portrait'=>self::src($c->portrait),'visible'=>true])->values();
        $packs = PortfolioPack::where('published',true)->orderBy('position')->orderBy('id')->get()
            ->filter(fn ($p) => filled($p->description) && filled($p->items))->map(fn ($p) => [
                'id'=>$p->slug,'name'=>$p->name,'description'=>$p->description,'duration'=>$p->duration,'items'=>$p->items,'recommended'=>$p->recommended,
            ])->values();
        return response()->json(['projects'=>$projects,'categories'=>$categories->map(fn ($c)=>['id'=>$c->slug,'name'=>$c->name]),
            'featuredId'=>$rows->firstWhere('featured',true)?->slug,'clients'=>$clients,'packs'=>$packs,'stats'=>[]])
            ->header('Cache-Control','no-store');
    }
}
