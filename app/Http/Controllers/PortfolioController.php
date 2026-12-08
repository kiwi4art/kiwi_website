<?php
namespace App\Http\Controllers;

use App\Models\PortfolioCategory;
use App\Models\PortfolioClient;
use App\Models\PortfolioPack;
use App\Models\PortfolioProject;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public static function src(?string $path): ?string
    {
        if (!$path || !preg_match('#^portfolio/[a-f0-9-]{36}-(480|960|1440)\.webp$#D', $path)) return null;
        return Storage::disk('public')->exists($path) ? '/storage/'.$path : null;
    }

    public static function videoSrc(?string $path): ?string
    {
        if (!$path || !preg_match('#^portfolio/videos/[a-f0-9-]{36}\.mp4$#D', $path)) return null;
        return Storage::disk('public')->exists($path) ? '/storage/'.$path : null;
    }

    private static function srcset(string $src): string
    {
        return collect([480,960,1440])->map(function ($w) use ($src) {
            $path = preg_replace('/-1440\.webp$/', "-{$w}.webp", substr($src,9));
            if (!self::src($path)) return null;
            $dim = @getimagesizefromstring(Storage::disk('public')->get($path));
            return $dim ? ['src'=>'/storage/'.$path, 'width'=>$dim[0]] : null;
        })->filter()->unique('width')->map(fn ($v) => $v['src'].' '.$v['width'].'w')->implode(', ');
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
        $projects = $rows->map(function (PortfolioProject $p) {
            $cover = self::src($p->cover);
            $gallery = collect([['image'=>$p->cover,'label'=>$p->title], ...($p->gallery ?? [])])
                ->map(fn ($row) => array_filter(['src'=>self::src($row['image'] ?? null),'video'=>self::videoSrc($row['video'] ?? null),'label'=>$row['label'] ?? '','cutout'=>!empty($row['cutout']) ? true : null], fn ($v) => $v !== null))
                ->filter(fn ($row) => $row['src'] ?? null)->unique('src')->map(fn ($row) => $row + ['srcset'=>self::srcset($row['src'])])->values()->all();
            $client = $p->client?->published && $p->client->hasWrittenConsent() ? $p->client : null;
            $before = self::src($p->before);
            $after = self::src($p->after);
            return [
                'id'=>$p->slug,'slug'=>$p->slug,'category'=>$p->category->slug,'title'=>$p->title,
                'client'=>$client?->name ?? '', 'published'=>true,'summary'=>$p->summary ?? '',
                'url'=>'','art'=>$p->category->slug === 'labels' ? 'label' : 'general','cover'=>$cover,'gallery'=>$gallery,
                'caseStudy'=>['clientId'=>$client ? (string)$client->id : '', 'year'=>$p->year,'services'=>$p->services,'challenge'=>$p->challenge,'result'=>$p->result,
                    'before'=>$before && $after ? $before : null,'after'=>$before && $after ? $after : null,
                    'sections'=>collect($p->sections ?? [])->map(fn ($s,$index) => [
                        'id'=>'section-'.($index+1),'title'=>$s['title'] ?? '','text'=>$s['text'] ?? '',
                        'images'=>array_values(array_filter(array_map(fn ($path) => self::src($path), $s['images'] ?? []))),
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
