<?php

use App\Enums\TypeEnum;
use App\Models\Content;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

// Home page 
Route::get('/', function () {
    $settings = Setting::find(1);
    if (!$settings) {
        $settings = new Setting();
        $settings->title = 'Kiwi4Art';
        $settings->description = '';
        $settings->phone_number = '';
        $settings->email = '';
        $settings->address = '';
        $settings->google_map_url = '';
    }
    $services = Content::where('type', TypeEnum::SERVICE->value)->get();
    $about = Content::where('type', TypeEnum::ABOUT->value)->get();
    $questions = Content::where('type', TypeEnum::QUESTION->value)->get();
    $testimonials = Content::where('type', TypeEnum::TESTIMONIALS->value)->get();
    $team = Content::where('type', TypeEnum::TEAM->value)->get();
    $clients = Content::where('type', TypeEnum::CLIENT->value)->get();

    // Log::info('Home page data', [
    //     'services_count' => $services->count(),
    //     'about_count' => $about->count(),
    //     'questions_count' => $questions->count(),
    //     'testimonials_count' => $testimonials->count(),
    //     'team_count' => $team->count(),
    //     'clients_count' => $clients->count(),
    //     'clients_sample' => $clients->take(5)->toArray(),
    // ]);

    return view('index', compact('settings', 'services', 'about', 'questions', 'testimonials', 'team', 'clients'));
})->name('home');

Route::get('/portfolio-details', function () {
    return view('portfolio-details');
});

Route::get('/service-details', function () {
    return view('service-details');
});

Route::get('/starter-page', function () {
    return view('starter-page');
});

Route::get('/templates/e-commerce', function () {
    $template = config('ecommerce_template');
    $products = collect($template['products']);

    return view('templates.ecommerce', [
        'store' => $template['store'],
        'categories' => $template['categories'],
        'products' => $template['products'],
        'topRatedProducts' => $products->where('is_top', true)->values()->all(),
        'newProducts' => $products->where('is_new', true)->values()->all(),
        'news' => $template['news'],
        'poll' => $template['poll'],
    ]);
})->name('templates.ecommerce');

Route::get('/templates/e-commerce/product/{product}', function (string $product) {
    $template = config('ecommerce_template');
    $products = collect($template['products']);
    $currentProduct = $products->firstWhere('id', $product);

    abort_unless($currentProduct, 404);

    $sameCategory = $products
        ->where('category', $currentProduct['category'])
        ->where('id', '!=', $currentProduct['id'])
        ->values();

    $galleryImages = collect([$currentProduct])
        ->merge($sameCategory)
        ->merge($products->where('is_top', true))
        ->unique('image')
        ->take(4)
        ->pluck('image')
        ->values()
        ->all();

    $similarProducts = $sameCategory
        ->merge($products->where('id', '!=', $currentProduct['id'])->sortByDesc('rating'))
        ->unique('id')
        ->take(3)
        ->values()
        ->all();

    $orderedCount = $currentProduct['ordered_count'] ?? (int) round(($currentProduct['reviews'] * 3.8) + ($currentProduct['price'] * 1.6) + 120);

    return view('templates.ecommerce-product', [
        'store' => $template['store'],
        'categories' => $template['categories'],
        'product' => $currentProduct,
        'allProducts' => $template['products'],
        'galleryImages' => $galleryImages,
        'orderedCount' => $orderedCount,
        'similarProducts' => $similarProducts,
        'categoryLabel' => $template['categories'][$currentProduct['category']] ?? ucfirst($currentProduct['category']),
    ]);
})->name('templates.ecommerce.product');

Route::get('/templates/e-commerce/view/{section}', function (string $section) {
    $template = config('ecommerce_template');
    $products = collect($template['products']);

    $sections = [
        'products' => [
            'title' => 'All Products',
            'eyebrow' => 'Full catalog',
            'description' => 'Browse every Luma & Co. product across home, wellness, office, travel, and tech.',
            'type' => 'products',
            'items' => $template['products'],
        ],
        'top-rated' => [
            'title' => 'Top Rated Products',
            'eyebrow' => 'Customer favorites',
            'description' => 'The highest-rated pieces in the store, ranked by customer reviews.',
            'type' => 'products',
            'items' => $products->where('is_top', true)->values()->all(),
        ],
        'new-products' => [
            'title' => 'New Products',
            'eyebrow' => 'Latest arrivals',
            'description' => 'Freshly added products from the current Luma & Co. seasonal drop.',
            'type' => 'products',
            'items' => $products->where('is_new', true)->values()->all(),
        ],
        'news' => [
            'title' => 'Store News',
            'eyebrow' => 'Journal',
            'description' => 'Guides, launch notes, and practical ideas from the Luma & Co. team.',
            'type' => 'news',
            'items' => $template['news'],
        ],
        'poll' => [
            'title' => 'Community Poll',
            'eyebrow' => 'Vote with customers',
            'description' => 'A demo poll page for collecting product launch feedback.',
            'type' => 'poll',
            'items' => $template['poll']['options'],
            'question' => $template['poll']['question'],
        ],
    ];

    abort_unless(isset($sections[$section]), 404);

    return view('templates.ecommerce-section', [
        'store' => $template['store'],
        'sectionKey' => $section,
        'section' => $sections[$section],
    ]);
})->name('templates.ecommerce.section');

Route::get('/templates/restaurant-menu-booking', function () {
    $template = config('restaurant_template');
    $menuItems = collect($template['menu_items']);

    return view('templates.restaurant-menu-booking', [
        'restaurant' => $template['restaurant'],
        'categories' => $template['categories'],
        'menuItems' => $template['menu_items'],
        'popularItems' => $menuItems->where('bestseller', true)->values()->take(4)->all(),
        'bookingTimes' => $template['booking_times'],
        'reviews' => $template['reviews'],
        'offers' => $template['offers'],
        'adminMetrics' => $template['admin_metrics'],
        'staffRoles' => $template['staff_roles'],
        'orderStatuses' => $template['order_statuses'],
    ]);
})->name('templates.restaurant');

Route::get('/templates/restaurant-menu-booking/menu', function () {
    $template = config('restaurant_template');
    $menuItems = collect($template['menu_items']);
    $categoryNames = collect($template['categories'])->except('all');

    return view('templates.restaurant-menu', [
        'restaurant' => $template['restaurant'],
        'categories' => $template['categories'],
        'categoryNames' => $categoryNames,
        'menuItems' => $template['menu_items'],
        'menuGroups' => $categoryNames->mapWithKeys(fn ($label, $key) => [
            $key => $menuItems->where('category', $key)->values()->all(),
        ])->all(),
        'popularItems' => $menuItems->where('bestseller', true)->values()->all(),
    ]);
})->name('templates.restaurant.menu');
