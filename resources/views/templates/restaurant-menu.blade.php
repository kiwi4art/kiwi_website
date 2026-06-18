<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $restaurant['name'] }} Real Animated Menu</title>
    <meta name="description" content="{{ $restaurant['name'] }} animated glassmorphism restaurant menu with categories, dish details, allergens, labels, and availability.">

    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <script>
        try {
            document.documentElement.dataset.restaurantTheme = localStorage.getItem('saffron-sage-theme') || 'dark';
        } catch (error) {
            document.documentElement.dataset.restaurantTheme = 'dark';
        }
    </script>
    <link href="{{ asset('assets/css/restaurant-template.css') }}?v={{ filemtime(public_path('assets/css/restaurant-template.css')) }}" rel="stylesheet">
</head>

<body class="restaurant-template-page restaurant-menu-book-page">
    <header class="restaurant-header" id="top">
        <nav class="restaurant-nav">
            <a class="restaurant-brand" href="{{ route('templates.restaurant.menu') }}" aria-label="{{ $restaurant['name'] }} menu">
                <span class="restaurant-brand-mark">SS</span>
                <span>{{ $restaurant['name'] }}</span>
            </a>

            <div class="restaurant-nav-links" aria-label="Menu navigation">
                <a href="{{ route('templates.restaurant') }}">Full Demo</a>
                <a href="#menu-book">Menu Book</a>
                <a href="#chef-notes">Chef Notes</a>
                <a href="{{ route('templates.restaurant') }}#booking">Booking</a>
            </div>

            <div class="restaurant-nav-actions">
                <a class="restaurant-back-link" href="{{ route('templates.restaurant') }}">
                    <i class="bi bi-arrow-left"></i>
                    <span>Full Demo</span>
                </a>
                <button class="restaurant-icon-button" type="button" data-theme-toggle title="Switch theme" aria-label="Switch theme">
                    <i class="bi bi-brightness-high"></i>
                </button>
            </div>
        </nav>
    </header>

    <main>
        <section class="real-menu-hero" aria-labelledby="real-menu-title">
            <div class="restaurant-animated-field" aria-hidden="true">
                <svg class="restaurant-ribbon-svg real-menu-ribbon" viewBox="0 0 1200 720" role="presentation" focusable="false">
                    <defs>
                        <linearGradient id="menuRibbonOne" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#ffb657" />
                            <stop offset="0.42" stop-color="#f25572" />
                            <stop offset="1" stop-color="#67e8f9" />
                        </linearGradient>
                        <linearGradient id="menuRibbonTwo" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#d8ff72" />
                            <stop offset="0.52" stop-color="#35d8a5" />
                            <stop offset="1" stop-color="#efe7ff" />
                        </linearGradient>
                    </defs>
                    <path class="ribbon ribbon-one" stroke="url(#menuRibbonOne)" d="M-40 182 C142 92 274 306 458 222 C658 130 838 310 1246 108" />
                    <path class="ribbon ribbon-two" stroke="url(#menuRibbonTwo)" d="M-58 594 C190 376 374 642 604 476 C798 336 952 460 1244 284" />
                    <path class="ribbon ribbon-three" d="M70 690 C238 508 452 616 622 404 C790 194 1020 324 1170 134" />
                </svg>
            </div>

            <div class="real-menu-hero-copy" data-aos="fade-up">
                <span class="restaurant-eyebrow">Animated real menu</span>
                <h1 id="real-menu-title">A full restaurant menu that opens like a polished dining book.</h1>
                <p>Browse dishes by category, scan allergens and dietary labels, and see unavailable items without losing the menu rhythm.</p>
                <div class="restaurant-hero-actions">
                    <a class="restaurant-btn restaurant-btn-primary" href="#menu-book">
                        <i class="bi bi-journal-richtext"></i>
                        Open Menu
                    </a>
                    <a class="restaurant-btn restaurant-btn-ghost" href="{{ route('templates.restaurant') }}#booking">
                        <i class="bi bi-calendar2-check"></i>
                        Book Table
                    </a>
                </div>
            </div>

            <div class="real-menu-cover glass-panel" data-aos="zoom-in" data-aos-delay="120">
                <div class="menu-cover-topline">
                    <span>{{ $restaurant['hours'] }}</span>
                    <strong>DIFC Dubai</strong>
                </div>
                <div class="menu-cover-art" aria-hidden="true">
                    <svg viewBox="0 0 340 280" role="presentation" focusable="false">
                        <defs>
                            <linearGradient id="menuPlate" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#ffffff" stop-opacity="0.9" />
                                <stop offset="1" stop-color="#67e8f9" stop-opacity="0.62" />
                            </linearGradient>
                            <linearGradient id="menuSauce" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#f25572" />
                                <stop offset="1" stop-color="#ffb657" />
                            </linearGradient>
                        </defs>
                        <path class="steam steam-a" d="M120 84 C92 54 142 42 122 16" />
                        <path class="steam steam-b" d="M172 82 C142 46 206 42 184 14" />
                        <path class="steam steam-c" d="M222 84 C194 54 244 40 226 16" />
                        <ellipse class="menu-book-shadow" cx="172" cy="206" rx="128" ry="34" />
                        <ellipse class="menu-book-plate" cx="172" cy="178" rx="124" ry="72" />
                        <path class="menu-book-sauce" d="M96 170 C132 112 220 112 254 174 C210 210 142 216 96 170Z" />
                        <path class="menu-book-leaf leaf-a" d="M148 164 C126 136 136 110 170 108 C174 138 166 156 148 164Z" />
                        <path class="menu-book-leaf leaf-b" d="M190 176 C196 142 232 136 256 160 C232 184 206 190 190 176Z" />
                        <circle class="garnish-a" cx="142" cy="190" r="7" />
                        <circle class="garnish-b" cx="190" cy="154" r="6" />
                        <circle class="garnish-c" cx="222" cy="190" r="5" />
                    </svg>
                </div>
                <div class="menu-cover-title">
                    <span>{{ $restaurant['name'] }}</span>
                    <strong>Signature Menu</strong>
                </div>
            </div>
        </section>

        <section class="real-menu-tools restaurant-section" aria-label="Menu filters">
            <div class="menu-toolbar real-menu-toolbar" data-aos="fade-up">
                <label class="restaurant-search">
                    <i class="bi bi-search"></i>
                    <input id="restaurantMenuSearch" type="search" placeholder="Search menu, ingredients, allergens..." autocomplete="off">
                </label>
                <div class="restaurant-category-list" aria-label="Menu categories">
                    @foreach ($categories as $categoryKey => $categoryName)
                        <button class="restaurant-chip {{ $categoryKey === 'all' ? 'active' : '' }}" type="button" data-menu-filter="{{ $categoryKey }}" aria-pressed="{{ $categoryKey === 'all' ? 'true' : 'false' }}">{{ $categoryName }}</button>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="menu-book" class="real-menu-book-wrap" aria-labelledby="menu-book-title">
            <div class="restaurant-section-head real-menu-book-head" data-aos="fade-up">
                <span class="restaurant-eyebrow">Menu book</span>
                <h2 id="menu-book-title">Chef-selected plates, priced and ready for service.</h2>
                <p>Each dish includes ingredients, allergens, dietary labels, prep time, availability, and guest rating.</p>
            </div>

            <div class="real-menu-book glass-tool">
                @foreach ($menuGroups as $categoryKey => $items)
                    @continue(empty($items))
                    <section class="real-menu-page" id="menu-{{ $categoryKey }}" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 2) * 80 }}">
                        <div class="real-menu-page-head">
                            <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $categoryNames[$categoryKey] }}</h3>
                        </div>

                        <div class="real-menu-list">
                            @foreach ($items as $item)
                                @php
                                    $tags = [];
                                    if ($item['bestseller']) {
                                        $tags[] = 'Bestseller';
                                    }
                                    if ($item['spicy']) {
                                        $tags[] = 'Spicy';
                                    }
                                    if ($item['vegetarian']) {
                                        $tags[] = 'Vegetarian';
                                    }
                                    if ($item['vegan']) {
                                        $tags[] = 'Vegan';
                                    }
                                    if (! $item['available']) {
                                        $tags[] = 'Unavailable';
                                    }
                                @endphp
                                <article
                                    class="real-menu-item {{ ! $item['available'] ? 'is-unavailable' : '' }}"
                                    data-menu-card
                                    data-item-id="{{ $item['id'] }}"
                                    data-item-name="{{ $item['name'] }}"
                                    data-item-category="{{ $item['category'] }}"
                                    data-item-price="{{ $item['price'] }}"
                                    data-item-available="{{ $item['available'] ? 'true' : 'false' }}"
                                    data-item-icon="{{ $item['icon'] }}"
                                    data-item-accent-a="{{ $item['accent'][0] }}"
                                    data-item-accent-b="{{ $item['accent'][1] }}"
                                    data-item-tags="{{ implode(' ', $tags) }}"
                                    style="--dish-a: {{ $item['accent'][0] }}; --dish-b: {{ $item['accent'][1] }};"
                                >
                                    <div class="real-menu-item-mark">
                                        <i class="bi {{ $item['icon'] }}"></i>
                                    </div>
                                    <div class="real-menu-item-main">
                                        <div class="real-menu-item-title">
                                            <h4>{{ $item['name'] }}</h4>
                                            <span>AED {{ number_format($item['price']) }}</span>
                                        </div>
                                        <p>{{ $item['description'] }}</p>
                                        <div class="real-menu-fineprint">
                                            <span>{{ $item['ingredients'] }}</span>
                                            <span>Allergens: {{ $item['allergens'] }}</span>
                                            <span>{{ $item['prep_time'] }}</span>
                                        </div>
                                        <div class="menu-tags">
                                            <span><i class="bi bi-star-fill"></i> {{ $item['rating'] }} ({{ $item['reviews'] }})</span>
                                            @foreach ($tags as $tag)
                                                <span>{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="restaurant-empty-state real-menu-empty" data-menu-empty hidden>
                <i class="bi bi-search-heart"></i>
                <h3>No dishes found</h3>
                <p>Try another search or category.</p>
            </div>
        </section>

        <section id="chef-notes" class="restaurant-section chef-notes-section" aria-labelledby="chef-notes-title">
            <div class="restaurant-section-head" data-aos="fade-up">
                <span class="restaurant-eyebrow">Chef notes</span>
                <h2 id="chef-notes-title">A real menu still connects back to ordering and booking.</h2>
                <p>This separate page can be used as a QR menu, a standalone menu preview, or a handoff into the table booking and pre-order flow.</p>
            </div>

            <div class="chef-notes-grid">
                <article class="glass-panel" data-aos="fade-up">
                    <i class="bi bi-phone"></i>
                    <h3>QR-friendly layout</h3>
                    <p>Large sections, clean dish rows, and quick category filters work well on phones at the table.</p>
                </article>
                <article class="glass-panel" data-aos="fade-up" data-aos-delay="80">
                    <i class="bi bi-shield-check"></i>
                    <h3>Clear food details</h3>
                    <p>Ingredients, allergens, spicy, vegetarian, vegan, bestseller, and availability labels stay visible.</p>
                </article>
                <article class="glass-panel" data-aos="fade-up" data-aos-delay="160">
                    <i class="bi bi-calendar2-check"></i>
                    <h3>Booking handoff</h3>
                    <p>Guests can jump from browsing into a reservation or pre-order flow without searching around.</p>
                </article>
            </div>
        </section>
    </main>

    <div class="restaurant-toast" data-restaurant-toast role="status" aria-live="polite"></div>

    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/js/restaurant-template.js') }}?v={{ filemtime(public_path('assets/js/restaurant-template.js')) }}"></script>
</body>

</html>
