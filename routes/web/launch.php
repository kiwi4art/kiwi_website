<?php

use App\Models\PortfolioProject;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

$root = base_path('release-frontend');
// Indexing needs KIWI_LAUNCH_INDEXABLE=true and KIWI_STAGING_NOINDEX=false; anything else stays noindex.
$indexable = (bool) config('kiwi_launch.indexable') && ! config('kiwi.staging_noindex');
$canonical = config('kiwi_launch.canonical');

$read = static function (string $page) use ($root): string {
    $path = $root.'/'.$page;
    abort_unless(is_file($path), 503);
    return file_get_contents($path);
};
$web = static function (string $html, int $status = 200) use ($indexable, $canonical) {
    $html = str_replace('https://kiwi4art.com', $canonical, $html);
    if (! PortfolioController::hasPublicProjects()) {
        // No published work yet: hide the work link and send the hero CTA to the services section.
        $html = str_replace('<a href="/work/">أعمالنا</a>', '', $html);
        $html = str_replace('<a class="btn primary" href="/work/">شوف أعمالنا</a>', '<a class="btn primary" href="/#services">شوف خدماتنا</a>', $html);
    }
    $locations = config('kiwi_launch.locations', []);
    $cities = array_column($locations, 'city');
    if (str_contains($html, '<!-- KIWI_BUSINESS_SCHEMA -->')) {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'Kiwi4art',
            'url' => $canonical,
            'telephone' => config('kiwi_launch.telephone'),
            'image' => $canonical.'/media/kiwi-social-1200x630.jpg',
            'address' => array_map(fn ($loc) => ['@type'=>'PostalAddress','addressLocality'=>$loc['city'],'addressCountry'=>$loc['code']], $locations),
            'areaServed' => array_map(fn ($loc) => ['@type'=>'Country','name'=>$loc['country']], $locations),
        ];
        $html = str_replace('<!-- KIWI_BUSINESS_SCHEMA -->', '<script type="application/ld+json">'.json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).'</script>', $html);
    }
    $html = str_replace(
        ['<!-- KIWI_FOOTER_CITIES -->','<!-- KIWI_CONTACT_CITIES -->'],
        [e(implode(' · ', $cities)), e('منشتغل من '.implode(' و', $cities).'، ومنخدم زبائن بكل المنطقة.')],
        $html
    );
    return response($html, $status, [
        'Content-Type' => 'text/html; charset=UTF-8',
        'X-Robots-Tag' => $indexable && $status === 200 ? 'index, follow' : 'noindex, nofollow',
        'Cache-Control' => $indexable ? 'public, max-age=60' : 'private, no-store',
    ]);
};
$notFound = static fn () => $web($read('404.html'), 404);
$publishedCase = static function (string $slug): ?PortfolioProject {
    $project = PortfolioProject::with('category')->where('slug', $slug)->where('published', true)->first();
    if (!$project || !in_array($project->category?->slug, ['labels', 'packaging'], true) || !$project->category?->active || !PortfolioController::src($project->cover)) {
        return null;
    }
    return $project;
};
$renderCase = static function (PortfolioProject $project) use ($read, $web, $canonical) {
    $html = $read('case.html');
    $title = e($project->title.' | Kiwi4art');
    $description = e(\Illuminate\Support\Str::limit(trim(strip_tags((string) ($project->summary ?: $project->challenge ?: 'دراسة تصميم لصاقات وتغليف من Kiwi4art.'))), 150, ''));
    $publicUrl = e($canonical.'/work/'.rawurlencode($project->slug).'/');
    $html = preg_replace_callback('/<title>.*?<\/title>/s', fn () => '<title>'.$title.'</title>', $html, 1);
    $html = preg_replace_callback('/(<meta (?:name|property)="(?:description|og:description)" content=")[^"]*(")/', fn ($m) => $m[1].$description.$m[2], $html);
    $html = preg_replace_callback('/(<meta property="og:title" content=")[^"]*(")/', fn ($m) => $m[1].$title.$m[2], $html, 1);
    $html = preg_replace_callback('/(<link rel="canonical" href="|<meta property="og:url" content=")[^"]*(")/', fn ($m) => $m[1].$publicUrl.$m[2], $html);
    $asset = PortfolioController::src($project->cover);
    $srcset = [];
    foreach ([480, 960, 1440, 2560] as $width) {
        $candidate = preg_replace('/-1440\.webp$/', '-'.$width.'.webp', $project->cover);
        if (!PortfolioController::src($candidate)) continue;
        $dims = @getimagesize(\Illuminate\Support\Facades\Storage::disk('public')->path($candidate));
        if ($dims) $srcset[$dims[0]] = e('/storage/'.$candidate).' '.$dims[0].'w';
    }
    $initialCover = '<link rel="preload" as="image" href="'.e($asset).'"'.($srcset ? ' imagesrcset="'.implode(', ', $srcset).'" imagesizes="(max-width: 900px) 90vw, 900px"' : '').' fetchpriority="high">';
    $html = str_replace('</head>', $initialCover.'</head>', $html);
    $html = str_replace('data-case=""', 'data-case="'.e($project->slug).'"', $html);
    return $web($html);
};

Route::get('/', fn () => $web($read('index.html')))->name('home');
Route::get('/work', function () use ($read, $web) {
    $html = $read('work/index.html');
    if (! PortfolioController::hasPublicProjects()) {
        $message = 'مرحبا، بدي شوف أمثلة من أعمالكم مناسبة لمشروعي.';
        $whatsapp = 'https://wa.me/'.preg_replace('/\D/', '', (string) config('kiwi_launch.telephone')).'?text='.rawurlencode($message);
        $empty = '<div class="empty work-empty"><p>عم نجهّز الأعمال المنشورة. احكِ معنا لنشاركك أمثلة مناسبة لمشروعك.</p>'
            .'<div class="actions"><a class="btn primary" href="/contact/?service=packaging">ابدأ مشروعك</a>'
            .'<a class="btn ghost" href="'.e($whatsapp).'" data-whatsapp target="_blank" rel="noopener noreferrer">واتساب</a></div></div>';
        $html = str_replace('<div class="cards" id="cards" aria-live="polite"></div>', '<div class="cards" id="cards" aria-live="polite">'.$empty.'</div>', $html);
        $html = str_replace('</head>', '<meta name="robots" content="noindex, nofollow"></head>', $html);
    }
    return $web($html);
})->name('kiwi.work');
Route::get('/work/{slug}', function (string $slug) use ($publishedCase, $renderCase, $notFound) {
    $project = $publishedCase($slug);
    return $project ? $renderCase($project) : $notFound();
})->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('kiwi.case');
Route::get('/contact', fn () => $web($read('contact/index.html')))->name('kiwi.contact');

Route::get('/portfolio-details', fn () => response('', 301, ['Location'=>'/work/']));
Route::get('/service-details', fn () => response('', 301, ['Location'=>'/#services']));
Route::get('/starter-page', fn () => response('', 301, ['Location'=>'/']));

Route::get('/robots.txt', fn () => \App\Support\KiwiRobots::response($indexable, $canonical));
Route::get('/sitemap.xml', function () use ($canonical, $indexable) {
    // Always list the static pages; /work/ and case studies appear once something is published.
    $pages = ['/', '/contact/'];
    $public = PortfolioController::publicProjects();
    if ($public->isNotEmpty()) {
        $pages[] = '/work/';
        $caseCategories = \App\Models\PortfolioCategory::whereIn('slug', ['labels', 'packaging'])->pluck('id')->all();
        foreach ($public->whereIn('category_id', $caseCategories) as $project) $pages[] = '/work/'.rawurlencode($project->slug).'/';
    }
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
    foreach ($pages as $page) $xml .= '  <url><loc>'.htmlspecialchars($canonical.$page, ENT_QUOTES | ENT_XML1, 'UTF-8').'</loc></url>'."\n";
    return response($xml.'</urlset>'."\n", 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
        'X-Robots-Tag' => $indexable ? 'index, follow' : 'noindex, nofollow',
    ]);
});

$assets = [
    'site.css'=>'text/css','style.css'=>'text/css','round3.css'=>'text/css','launch.css'=>'text/css',
    'config.js'=>'application/javascript','launch-data.js'=>'application/javascript',
    'launch-site.js'=>'application/javascript','launch-case.js'=>'application/javascript',
    'favicon.ico'=>'image/x-icon','favicon.png'=>'image/png','apple-touch-icon.png'=>'image/png',
];
foreach ($assets as $name => $type) {
    Route::get('/'.$name, fn () => response($read($name), 200, ['Content-Type'=>$type, 'Cache-Control'=>'public, max-age=3600']));
}
Route::get('/media/{asset}', function (string $asset) use ($root, $notFound) {
    if (str_starts_with($asset, 'proof/')) return $notFound();
    $path = $root.'/media/'.$asset;
    if (!is_file($path)) return $notFound();
    $type = str_ends_with($asset, '.jpg') ? 'image/jpeg' : 'image/webp';
    return response()->file($path, ['Content-Type'=>$type,'Cache-Control'=>'public, max-age=3600']);
})->where('asset', '(?:[a-z0-9_-]+/)*[a-z0-9_-]+\.(?:webp|jpg)');

Route::get('/fonts/{font}', function (string $font) use ($root, $notFound) {
    $path = $root.'/fonts/'.$font;
    if (!is_file($path)) return $notFound();
    return response()->file($path, ['Content-Type'=>'font/woff2','Cache-Control'=>'public, max-age=31536000, immutable']);
})->where('font', '[a-z0-9-]+\\.woff2');

Route::fallback($notFound);
