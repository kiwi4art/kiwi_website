<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $restaurant['name'] }} Restaurant Menu & Booking Demo</title>
    <meta name="description" content="{{ $restaurant['name'] }} glassmorphism restaurant website demo with menu, cart, online ordering, table booking, pre-order, customer profile, and admin operations preview.">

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

<body class="restaurant-template-page">
    <header class="restaurant-header" id="top">
        <nav class="restaurant-nav">
            <a class="restaurant-brand" href="{{ route('templates.restaurant') }}" aria-label="{{ $restaurant['name'] }} home">
                <span class="restaurant-brand-mark">SS</span>
                <span>{{ $restaurant['name'] }}</span>
            </a>

            <div class="restaurant-nav-links" aria-label="Restaurant navigation">
                <a href="#menu">Menu</a>
                <a href="{{ route('templates.restaurant.menu') }}">Real Menu</a>
                <a href="#booking">Booking</a>
                <a href="#tracking">Tracking</a>
                <a href="#admin">Admin</a>
            </div>

            <div class="restaurant-nav-actions">
                <a class="restaurant-back-link" href="{{ route('home') }}#templates">
                    <i class="bi bi-arrow-left"></i>
                    <span>Templates</span>
                </a>
                <button class="restaurant-icon-button" type="button" data-profile-open title="Customer profile" aria-label="Open customer profile">
                    <i class="bi bi-person-circle"></i>
                </button>
                <button class="restaurant-icon-button" type="button" data-theme-toggle title="Switch theme" aria-label="Switch theme">
                    <i class="bi bi-brightness-high"></i>
                </button>
                <button class="restaurant-icon-button" type="button" data-cart-open title="Pre-order cart" aria-label="Open pre-order cart">
                    <i class="bi bi-basket2"></i>
                    <span class="restaurant-action-badge" data-cart-count>0</span>
                </button>
            </div>
        </nav>
    </header>

    <main>
        <section class="restaurant-hero" aria-labelledby="restaurant-hero-title">
            <div class="restaurant-animated-field" aria-hidden="true">
                <svg class="restaurant-ribbon-svg" viewBox="0 0 1200 720" role="presentation" focusable="false">
                    <defs>
                        <linearGradient id="heroRibbonOne" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#67e8f9" />
                            <stop offset="0.48" stop-color="#f25572" />
                            <stop offset="1" stop-color="#ffb657" />
                        </linearGradient>
                        <linearGradient id="heroRibbonTwo" x1="1" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#d8ff72" />
                            <stop offset="0.55" stop-color="#35d8a5" />
                            <stop offset="1" stop-color="#efe7ff" />
                        </linearGradient>
                    </defs>
                    <path class="ribbon ribbon-one" d="M-30 228 C160 94 314 384 498 254 C695 116 806 260 1234 72" />
                    <path class="ribbon ribbon-two" d="M-50 562 C166 404 324 684 526 522 C710 374 882 498 1240 362" />
                    <path class="ribbon ribbon-three" d="M76 692 C272 520 426 602 590 432 C782 232 994 358 1158 172" />
                    <g class="glass-grid">
                        <path d="M100 110 H1120" />
                        <path d="M100 610 H1120" />
                        <path d="M180 70 V650" />
                        <path d="M1020 70 V650" />
                    </g>
                </svg>
            </div>

            <div class="restaurant-hero-copy" data-aos="fade-up">
                <span class="restaurant-eyebrow">Menu, booking, pre-order</span>
                <h1 id="restaurant-hero-title">Restaurant orders and table bookings inside one glass-lit journey.</h1>
                <p>{{ $restaurant['tagline'] }}</p>
                <div class="restaurant-hero-actions">
                    <a class="restaurant-btn restaurant-btn-primary" href="#menu">
                        <i class="bi bi-basket2"></i>
                        Order Now
                    </a>
                    <a class="restaurant-btn restaurant-btn-ghost" href="#booking">
                        <i class="bi bi-calendar2-check"></i>
                        Book a Table
                    </a>
                    <a class="restaurant-btn restaurant-btn-soft" href="{{ route('templates.restaurant.menu') }}">
                        <i class="bi bi-journal-richtext"></i>
                        View Real Menu
                    </a>
                    <a class="restaurant-btn restaurant-btn-soft" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $restaurant['whatsapp']) }}">
                        <i class="bi bi-whatsapp"></i>
                        WhatsApp
                    </a>
                </div>
            </div>

            <div class="restaurant-hero-stage" data-aos="zoom-in" data-aos-delay="120" aria-label="Restaurant preview">
                <div class="restaurant-hero-phone glass-panel">
                    <div class="phone-status">
                        <span>Today</span>
                        <strong>8:00 PM</strong>
                    </div>
                    <div class="animated-dish" aria-hidden="true">
                        <svg viewBox="0 0 260 220" role="presentation" focusable="false">
                            <defs>
                                <linearGradient id="plateGradient" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#ffffff" stop-opacity="0.95" />
                                    <stop offset="1" stop-color="#67e8f9" stop-opacity="0.62" />
                                </linearGradient>
                                <linearGradient id="sauceGradient" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#f25572" />
                                    <stop offset="1" stop-color="#ffb657" />
                                </linearGradient>
                            </defs>
                            <path class="steam steam-a" d="M88 58 C70 36 106 28 92 8" />
                            <path class="steam steam-b" d="M128 58 C108 32 150 28 136 8" />
                            <path class="steam steam-c" d="M168 58 C148 36 184 26 172 8" />
                            <ellipse class="plate-shadow" cx="130" cy="158" rx="96" ry="28" />
                            <ellipse class="plate" cx="130" cy="136" rx="96" ry="58" />
                            <ellipse class="plate-inner" cx="130" cy="136" rx="62" ry="34" />
                            <path class="sauce" d="M80 130 C108 92 164 94 186 132 C156 160 110 164 80 130Z" />
                            <path class="leaf leaf-a" d="M116 124 C98 106 106 86 132 84 C134 104 130 118 116 124Z" />
                            <path class="leaf leaf-b" d="M144 132 C150 108 174 104 190 122 C172 138 156 142 144 132Z" />
                            <circle class="garnish garnish-a" cx="112" cy="146" r="6" />
                            <circle class="garnish garnish-b" cx="148" cy="118" r="5" />
                            <circle class="garnish garnish-c" cx="166" cy="146" r="4" />
                        </svg>
                    </div>
                    <div class="phone-order-card">
                        <span>Linked booking</span>
                        <strong>Table + pre-order</strong>
                        <small>Deposit, full pay, or pay at restaurant</small>
                    </div>
                </div>

                <div class="floating-ticket glass-panel">
                    <span>Live order</span>
                    <strong>Preparing</strong>
                    <small>ETA 18 min</small>
                </div>

                <div class="floating-menu glass-panel">
                    @foreach (array_slice($popularItems, 0, 3) as $item)
                        <div>
                            <span style="--dish-a: {{ $item['accent'][0] }}; --dish-b: {{ $item['accent'][1] }}"></span>
                            <strong>{{ $item['name'] }}</strong>
                            <small>AED {{ number_format($item['price']) }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="restaurant-strip" aria-label="Restaurant highlights">
            <div data-aos="fade-up">
                <i class="bi bi-clock"></i>
                <span>{{ $restaurant['hours'] }}</span>
            </div>
            <div data-aos="fade-up" data-aos-delay="80">
                <i class="bi bi-geo-alt"></i>
                <span>{{ $restaurant['address'] }}</span>
            </div>
            <div data-aos="fade-up" data-aos-delay="160">
                <i class="bi bi-stars"></i>
                <span>4.8 guest rating</span>
            </div>
        </section>

        <section class="restaurant-section restaurant-flow" aria-labelledby="flow-title">
            <div class="restaurant-section-head" data-aos="fade-up">
                <span class="restaurant-eyebrow">Customer flow</span>
                <h2 id="flow-title">Order, reserve, pre-order, and track from the same table.</h2>
                <p>Guest checkout, customer accounts, booking requests, menu notes, coupons, payment choices, and status updates are all represented in the demo.</p>
            </div>

            <div class="flow-grid">
                <article class="flow-step" data-aos="fade-up">
                    <span>01</span>
                    <i class="bi bi-menu-button-wide"></i>
                    <h3>Browse menu</h3>
                    <p>Categories, search, allergen notes, availability, spicy and vegan labels, and bestseller states.</p>
                </article>
                <article class="flow-step" data-aos="fade-up" data-aos-delay="80">
                    <span>02</span>
                    <i class="bi bi-basket2"></i>
                    <h3>Build cart</h3>
                    <p>Quantities, line notes, delivery fee, discount, and a live AED total for delivery, pickup, or dine-in.</p>
                </article>
                <article class="flow-step" data-aos="fade-up" data-aos-delay="160">
                    <span>03</span>
                    <i class="bi bi-calendar2-heart"></i>
                    <h3>Book with pre-order</h3>
                    <p>Date, time, guests, seating, special request, linked food items, deposit, full payment, or pay later.</p>
                </article>
                <article class="flow-step" data-aos="fade-up" data-aos-delay="240">
                    <span>04</span>
                    <i class="bi bi-activity"></i>
                    <h3>Track status</h3>
                    <p>Pending, accepted, preparing, ready, out for delivery, completed, cancelled, and rejected states.</p>
                </article>
            </div>
        </section>

        <section id="menu" class="restaurant-section restaurant-menu-section" aria-labelledby="menu-title">
            <div class="restaurant-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="restaurant-eyebrow">Digital menu</span>
                    <h2 id="menu-title">Tonight's menu</h2>
                    <p>Item details stay visible while unavailable dishes remain on the menu without cart access.</p>
                </div>
                <a class="restaurant-mini-link" href="#booking">
                    Reserve with pre-order
                    <i class="bi bi-arrow-up-right"></i>
                </a>
                <a class="restaurant-mini-link" href="{{ route('templates.restaurant.menu') }}">
                    Real animated menu
                    <i class="bi bi-journal-richtext"></i>
                </a>
            </div>

            <div class="menu-toolbar" data-aos="fade-up" data-aos-delay="80">
                <label class="restaurant-search">
                    <i class="bi bi-search"></i>
                    <input id="restaurantMenuSearch" type="search" placeholder="Search dishes, ingredients, allergens..." autocomplete="off">
                </label>
                <div class="restaurant-category-list" aria-label="Menu categories">
                    @foreach ($categories as $categoryKey => $categoryName)
                        <button class="restaurant-chip {{ $categoryKey === 'all' ? 'active' : '' }}" type="button" data-menu-filter="{{ $categoryKey }}" aria-pressed="{{ $categoryKey === 'all' ? 'true' : 'false' }}">{{ $categoryName }}</button>
                    @endforeach
                </div>
            </div>

            <div class="restaurant-menu-grid" data-menu-grid>
                @foreach ($menuItems as $item)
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
                        class="restaurant-menu-card {{ ! $item['available'] ? 'is-unavailable' : '' }}"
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
                        data-aos="fade-up"
                        data-aos-delay="{{ ($loop->index % 3) * 70 }}"
                    >
                        <div class="dish-preview" style="--dish-a: {{ $item['accent'][0] }}; --dish-b: {{ $item['accent'][1] }};">
                            <svg viewBox="0 0 180 130" role="img" aria-label="{{ $item['name'] }} dish illustration">
                                <path class="dish-glass-stroke" d="M16 88 C40 34 130 26 164 82" />
                                <ellipse class="dish-plate" cx="90" cy="86" rx="70" ry="30" />
                                <ellipse class="dish-core" cx="90" cy="80" rx="38" ry="18" />
                                <path class="dish-swish" d="M54 82 C72 52 112 50 132 80" />
                                <circle cx="72" cy="78" r="5" />
                                <circle cx="105" cy="68" r="4" />
                                <circle cx="119" cy="86" r="4" />
                            </svg>
                            <span><i class="bi {{ $item['icon'] }}"></i></span>
                        </div>
                        <div class="menu-card-body">
                            <div class="menu-card-title">
                                <div>
                                    <span>{{ $categories[$item['category']] ?? ucfirst($item['category']) }}</span>
                                    <h3>{{ $item['name'] }}</h3>
                                </div>
                                <strong>AED {{ number_format($item['price']) }}</strong>
                            </div>
                            <p>{{ $item['description'] }}</p>
                            <dl class="menu-card-meta">
                                <div>
                                    <dt>Ingredients</dt>
                                    <dd>{{ $item['ingredients'] }}</dd>
                                </div>
                                <div>
                                    <dt>Allergens</dt>
                                    <dd>{{ $item['allergens'] }}</dd>
                                </div>
                            </dl>
                            <div class="menu-tags">
                                <span><i class="bi bi-star-fill"></i> {{ $item['rating'] }} ({{ $item['reviews'] }})</span>
                                <span><i class="bi bi-stopwatch"></i> {{ $item['prep_time'] }}</span>
                                @foreach ($tags as $tag)
                                    <span>{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="menu-card-actions">
                                <button class="restaurant-btn restaurant-btn-primary" type="button" data-add-menu-item {{ ! $item['available'] ? 'disabled' : '' }}>
                                    <i class="bi bi-plus-lg"></i>
                                    {{ $item['available'] ? 'Add' : 'Unavailable' }}
                                </button>
                                <button class="restaurant-icon-button favorite-dish" type="button" data-favorite-menu-item aria-pressed="false" title="Favorite {{ $item['name'] }}" aria-label="Favorite {{ $item['name'] }}">
                                    <i class="bi bi-heart"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="restaurant-empty-state" data-menu-empty hidden>
                <i class="bi bi-search-heart"></i>
                <h3>No menu items found</h3>
                <p>Try another category or search term.</p>
            </div>
        </section>

        <section id="booking" class="restaurant-section restaurant-booking-section" aria-labelledby="booking-title">
            <div class="restaurant-section-head" data-aos="fade-up">
                <span class="restaurant-eyebrow">Table booking</span>
                <h2 id="booking-title">Reserve a table with a linked pre-order.</h2>
                <p>The booking request and selected menu items stay together so staff can see the table, payment choice, notes, and food plan in one place.</p>
            </div>

            <div class="booking-layout">
                <form class="booking-form glass-tool" data-booking-form data-aos="fade-up">
                    <div class="tool-head">
                        <div>
                            <span>Reservation details</span>
                            <h3>New table request</h3>
                        </div>
                        <i class="bi bi-calendar2-check"></i>
                    </div>

                    <div class="restaurant-form-grid">
                        <label>
                            Date
                            <input type="date" name="booking_date" value="{{ now()->addDay()->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required>
                        </label>
                        <label>
                            Guests
                            <select name="guests" required>
                                <option value="2">2 guests</option>
                                <option value="3">3 guests</option>
                                <option value="4" selected>4 guests</option>
                                <option value="5">5 guests</option>
                                <option value="6">6 guests</option>
                                <option value="8">8 guests</option>
                            </select>
                        </label>
                    </div>

                    <div class="time-slots" aria-label="Available booking times">
                        @foreach ($bookingTimes as $slot)
                            <button class="time-slot {{ $slot['available'] && $loop->first ? 'active' : '' }}" type="button" data-booking-time="{{ $slot['time'] }}" {{ ! $slot['available'] ? 'disabled' : '' }} aria-pressed="{{ $slot['available'] && $loop->first ? 'true' : 'false' }}">
                                {{ $slot['time'] }}
                            </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="time" value="{{ collect($bookingTimes)->firstWhere('available', true)['time'] ?? '' }}" data-selected-booking-time>

                    <div class="restaurant-form-grid">
                        <label>
                            Seating
                            <select name="seating" required>
                                <option value="Indoor dining" selected>Indoor dining</option>
                                <option value="Outdoor terrace">Outdoor terrace</option>
                                <option value="Chef counter">Chef counter</option>
                            </select>
                        </label>
                        <label>
                            Payment
                            <select name="payment" required>
                                <option value="Booking deposit" selected>Booking deposit</option>
                                <option value="Full pre-order payment">Full pre-order payment</option>
                                <option value="Pay at restaurant">Pay at restaurant</option>
                            </select>
                        </label>
                    </div>

                    <label>
                        Special request
                        <textarea name="request" rows="3">Quiet table near the window. Bring starters after arrival.</textarea>
                    </label>

                    <div class="booking-preorder-summary">
                        <div>
                            <span>Linked pre-order</span>
                            <strong data-booking-cart-total>AED 0</strong>
                        </div>
                        <button class="restaurant-btn restaurant-btn-ghost" type="button" data-cart-open>
                            <i class="bi bi-basket2"></i>
                            Review cart
                        </button>
                    </div>

                    <button class="restaurant-btn restaurant-btn-primary full-width" type="submit">
                        <i class="bi bi-check2-circle"></i>
                        Confirm Booking
                    </button>
                </form>

                <div class="booking-side" data-aos="fade-up" data-aos-delay="120">
                    <div class="glass-tool booking-calendar-preview">
                        <div class="tool-head">
                            <div>
                                <span>Today's floor</span>
                                <h3>Live booking board</h3>
                            </div>
                            <i class="bi bi-columns-gap"></i>
                        </div>
                        <div class="table-map" aria-label="Table map preview">
                            <span class="table-node is-booked">T2</span>
                            <span class="table-node is-open">T4</span>
                            <span class="table-node is-arrived">T6</span>
                            <span class="table-node is-open">T8</span>
                            <span class="table-node is-booked">T10</span>
                            <span class="table-node is-open">T12</span>
                        </div>
                    </div>

                    <div class="booking-list glass-tool">
                        <div class="tool-head">
                            <div>
                                <span>Upcoming</span>
                                <h3>Guest reservations</h3>
                            </div>
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div data-booking-list></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tracking" class="restaurant-section restaurant-tracking-section" aria-labelledby="tracking-title">
            <div class="restaurant-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="restaurant-eyebrow">Order tracking</span>
                    <h2 id="tracking-title">Clear status updates for every channel.</h2>
                    <p>Delivery, pickup, dine-in, and scheduled orders move through the same operational status system.</p>
                </div>
                <button class="restaurant-btn restaurant-btn-primary" type="button" data-order-panel-open>
                    <i class="bi bi-receipt"></i>
                    Start Checkout
                </button>
            </div>

            <div class="tracking-layout">
                <div class="tracking-status glass-tool" data-aos="fade-up">
                    <div class="tool-head">
                        <div>
                            <span>Status ladder</span>
                            <h3>Order #SS-2048</h3>
                        </div>
                        <strong data-live-status>Preparing</strong>
                    </div>
                    <div class="status-rail" data-status-rail>
                        @foreach ($orderStatuses as $status)
                            <span class="{{ $loop->index < 3 ? 'done' : '' }}">{{ $status }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="tracking-orders glass-tool" data-aos="fade-up" data-aos-delay="120">
                    <div class="tool-head">
                        <div>
                            <span>Customer history</span>
                            <h3>Recent orders</h3>
                        </div>
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div data-order-list></div>
                </div>
            </div>
        </section>

        <section class="restaurant-section restaurant-reviews" aria-labelledby="reviews-title">
            <div class="restaurant-section-head" data-aos="fade-up">
                <span class="restaurant-eyebrow">Reviews</span>
                <h2 id="reviews-title">What guests notice first.</h2>
            </div>
            <div class="review-grid">
                @foreach ($reviews as $review)
                    <article class="review-card glass-panel" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                        <strong>{{ $review['rating'] }}</strong>
                        <p>{{ $review['quote'] }}</p>
                        <span>{{ $review['name'] }}</span>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="admin" class="restaurant-section restaurant-admin-section" aria-labelledby="admin-title">
            <div class="restaurant-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="restaurant-eyebrow">Admin dashboard</span>
                    <h2 id="admin-title">Operations, CRUD, coupons, users, and reports.</h2>
                    <p>A restaurant admin can manage users, menus, orders, bookings, offers, payments, settings, and reports from one dashboard.</p>
                </div>
                <div class="admin-role-strip" aria-label="Staff roles">
                    @foreach ($staffRoles as $role)
                        <span>{{ $role }}</span>
                    @endforeach
                </div>
            </div>

            <div class="admin-layout">
                <div class="admin-tabs glass-tool" data-aos="fade-up">
                    <button class="admin-tab active" type="button" data-admin-tab="dashboard" aria-pressed="true">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </button>
                    <button class="admin-tab" type="button" data-admin-tab="users" aria-pressed="false">
                        <i class="bi bi-people"></i>
                        Users
                    </button>
                    <button class="admin-tab" type="button" data-admin-tab="menu" aria-pressed="false">
                        <i class="bi bi-card-list"></i>
                        Menu
                    </button>
                    <button class="admin-tab" type="button" data-admin-tab="orders" aria-pressed="false">
                        <i class="bi bi-receipt-cutoff"></i>
                        Orders
                    </button>
                    <button class="admin-tab" type="button" data-admin-tab="bookings" aria-pressed="false">
                        <i class="bi bi-calendar2-week"></i>
                        Bookings
                    </button>
                    <button class="admin-tab" type="button" data-admin-tab="reports" aria-pressed="false">
                        <i class="bi bi-graph-up-arrow"></i>
                        Reports
                    </button>
                </div>

                <div class="admin-preview glass-tool" data-aos="fade-up" data-aos-delay="120">
                    <section class="admin-panel active" data-admin-panel="dashboard">
                        <div class="admin-metric-grid">
                            @foreach ($adminMetrics as $metric)
                                <div class="admin-metric">
                                    <span>{{ $metric['label'] }}</span>
                                    <strong>{{ $metric['value'] }}</strong>
                                    <small>{{ $metric['trend'] }}</small>
                                </div>
                            @endforeach
                        </div>
                        <div class="admin-chart" aria-label="Revenue chart preview">
                            <span style="height: 42%"></span>
                            <span style="height: 58%"></span>
                            <span style="height: 48%"></span>
                            <span style="height: 76%"></span>
                            <span style="height: 68%"></span>
                            <span style="height: 88%"></span>
                            <span style="height: 72%"></span>
                        </div>
                    </section>

                    <section class="admin-panel" data-admin-panel="users">
                        <div class="admin-list">
                            <div><strong>Amina Hassan</strong><span>Customer / Active / Loyalty Silver</span><em>Edit</em></div>
                            <div><strong>Yousef Ali</strong><span>Booking Manager / Active / Floor permissions</span><em>Update</em></div>
                            <div><strong>Nora Haddad</strong><span>Kitchen Staff / Pending verification</span><em>Invite</em></div>
                            <div><strong>Archived user</strong><span>Soft deleted / Orders retained</span><em>Restore</em></div>
                        </div>
                    </section>

                    <section class="admin-panel" data-admin-panel="menu">
                        <div class="admin-list">
                            <div><strong>{{ $menuItems[0]['name'] }}</strong><span>Signature / AED {{ $menuItems[0]['price'] }} / Available</span><em>Edit</em></div>
                            <div><strong>{{ $menuItems[7]['name'] }}</strong><span>Vegan / Spicy / Bestseller</span><em>Update</em></div>
                            <div><strong>{{ $menuItems[11]['name'] }}</strong><span>Pasta / Unavailable</span><em>Mark live</em></div>
                            <div><strong>Add-ons</strong><span>Extra sauce, gluten-free bread, side salad</span><em>Manage</em></div>
                        </div>
                    </section>

                    <section class="admin-panel" data-admin-panel="orders">
                        <div class="admin-kanban">
                            <div><span>New</span><strong>SS-3117</strong><small>Delivery / AED 224</small></div>
                            <div><span>Preparing</span><strong>SS-3099</strong><small>Dine-in / 4 items</small></div>
                            <div><span>Ready</span><strong>SS-3088</strong><small>Pickup / Paid</small></div>
                        </div>
                    </section>

                    <section class="admin-panel" data-admin-panel="bookings">
                        <div class="admin-list">
                            <div><strong>Table 6 / 7:30 PM</strong><span>4 guests / Pre-order linked / Deposit paid</span><em>Accept</em></div>
                            <div><strong>Table 10 / 8:00 PM</strong><span>2 guests / Anniversary note</span><em>Modify</em></div>
                            <div><strong>Patio / 9:30 PM</strong><span>6 guests / Outdoor terrace</span><em>Confirm</em></div>
                            <div><strong>No-show report</strong><span>2 this week / Staff marked</span><em>Review</em></div>
                        </div>
                    </section>

                    <section class="admin-panel" data-admin-panel="reports">
                        <div class="report-grid">
                            <div><i class="bi bi-cash-stack"></i><strong>Daily sales</strong><span>AED 24,800</span></div>
                            <div><i class="bi bi-award"></i><strong>Best seller</strong><span>{{ $popularItems[0]['name'] }}</span></div>
                            <div><i class="bi bi-ticket-perforated"></i><strong>Coupon usage</strong><span>{{ $offers[0]['label'] }} used 18x</span></div>
                            <div><i class="bi bi-download"></i><strong>Export</strong><span>CSV, PDF, dashboard reports</span></div>
                        </div>
                    </section>
                </div>
            </div>
        </section>

        <section id="contact" class="restaurant-section restaurant-contact" aria-labelledby="contact-title">
            <div class="restaurant-section-head" data-aos="fade-up">
                <span class="restaurant-eyebrow">Contact</span>
                <h2 id="contact-title">Ready for a restaurant build like this?</h2>
                <p>Use the demo contact panel for a restaurant website, ordering system, booking flow, and admin dashboard request.</p>
            </div>
            <div class="contact-layout">
                <div class="contact-stack glass-tool" data-aos="fade-up">
                    <a href="mailto:{{ $restaurant['email'] }}"><i class="bi bi-envelope"></i>{{ $restaurant['email'] }}</a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $restaurant['phone']) }}"><i class="bi bi-telephone"></i>{{ $restaurant['phone'] }}</a>
                    <span><i class="bi bi-geo-alt"></i>{{ $restaurant['address'] }}</span>
                    @foreach ($offers as $offer)
                        <div class="offer-chip">
                            <strong>{{ $offer['label'] }}</strong>
                            <span>{{ $offer['description'] }}</span>
                        </div>
                    @endforeach
                </div>
                <form class="contact-form glass-tool" data-contact-form data-aos="fade-up" data-aos-delay="120">
                    <div class="restaurant-form-grid">
                        <label>
                            Name
                            <input type="text" value="Demo Visitor" required>
                        </label>
                        <label>
                            Email
                            <input type="email" value="hello@example.com" required>
                        </label>
                    </div>
                    <label>
                        Message
                        <textarea rows="4" required>I want a restaurant menu and booking website with ordering, pre-order, users, coupons, payments, and admin reports.</textarea>
                    </label>
                    <button class="restaurant-btn restaurant-btn-primary" type="submit">
                        <i class="bi bi-send"></i>
                        Send Demo Request
                    </button>
                </form>
            </div>
        </section>
    </main>

    <aside class="restaurant-cart" data-restaurant-cart aria-label="Pre-order cart" aria-hidden="true">
        <div class="restaurant-cart-panel glass-tool">
            <div class="tool-head">
                <div>
                    <span>Pre-order cart</span>
                    <h2>Selected dishes</h2>
                </div>
                <button class="restaurant-icon-button" type="button" data-cart-close title="Close cart" aria-label="Close cart">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="cart-items" data-cart-items></div>
            <div class="cart-empty" data-cart-empty>
                <i class="bi bi-basket2"></i>
                <p>Your pre-order cart is empty.</p>
            </div>
            <div class="cart-summary">
                <label>
                    Coupon
                    <div class="coupon-row">
                        <input type="text" data-coupon-input value="TABLE10" aria-label="Coupon code">
                        <button type="button" data-apply-coupon>Apply</button>
                    </div>
                </label>
                <div><span>Subtotal</span><strong data-cart-subtotal>AED 0</strong></div>
                <div><span>Delivery fee</span><strong data-cart-delivery>AED 0</strong></div>
                <div><span>Discount</span><strong data-cart-discount>AED 0</strong></div>
                <div class="summary-total"><span>Total</span><strong data-cart-total>AED 0</strong></div>
                <div class="cart-actions">
                    <button class="restaurant-btn restaurant-btn-primary" type="button" data-order-panel-open>
                        <i class="bi bi-credit-card"></i>
                        Checkout
                    </button>
                    <a class="restaurant-btn restaurant-btn-ghost" href="#booking" data-cart-close-link>
                        <i class="bi bi-calendar2-check"></i>
                        Book Table
                    </a>
                </div>
            </div>
        </div>
    </aside>

    <section class="restaurant-panel-shell" data-order-panel hidden aria-label="Online order checkout">
        <div class="restaurant-panel-card glass-tool">
            <div class="tool-head">
                <div>
                    <span>Checkout</span>
                    <h2>Online order</h2>
                </div>
                <button class="restaurant-icon-button" type="button" data-order-panel-close title="Close checkout" aria-label="Close checkout">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form data-order-form>
                <div class="order-type-row" aria-label="Order type">
                    <label><input type="radio" name="order_type" value="Delivery" checked> Delivery</label>
                    <label><input type="radio" name="order_type" value="Pickup"> Pickup</label>
                    <label><input type="radio" name="order_type" value="Dine-in"> Dine-in</label>
                    <label><input type="radio" name="order_type" value="Scheduled"> Scheduled</label>
                </div>
                <div class="restaurant-form-grid">
                    <label>
                        Full name
                        <input type="text" name="name" value="Amina Hassan" required>
                    </label>
                    <label>
                        Phone
                        <input type="tel" name="phone" value="+971 50 482 1190" required>
                    </label>
                    <label>
                        Email
                        <input type="email" name="email" value="amina@example.com" required>
                    </label>
                    <label>
                        Pickup or delivery time
                        <input type="time" name="schedule" value="19:45" required>
                    </label>
                </div>
                <label>
                    Delivery address
                    <input type="text" name="address" value="DIFC Gate Avenue, Dubai">
                </label>
                <label>
                    Order notes
                    <textarea name="notes" rows="3">Please keep spicy sauce on the side.</textarea>
                </label>
                <div class="order-type-row payment-row" aria-label="Payment method">
                    <label><input type="radio" name="payment" value="Online card" checked> Card</label>
                    <label><input type="radio" name="payment" value="Apple Pay"> Apple Pay</label>
                    <label><input type="radio" name="payment" value="Cash on delivery"> Cash</label>
                </div>
                <button class="restaurant-btn restaurant-btn-primary full-width" type="submit">
                    <i class="bi bi-check2-circle"></i>
                    Place Demo Order
                </button>
            </form>
        </div>
    </section>

    <section class="restaurant-panel-shell" data-profile-panel hidden aria-label="Customer profile">
        <div class="profile-panel-card glass-tool">
            <div class="tool-head">
                <div>
                    <span>Customer profile</span>
                    <h2>Amina Hassan</h2>
                </div>
                <button class="restaurant-icon-button" type="button" data-profile-close title="Close profile" aria-label="Close profile">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="profile-metrics">
                <div><strong data-profile-order-count>2</strong><span>Orders</span></div>
                <div><strong data-profile-booking-count>2</strong><span>Bookings</span></div>
                <div><strong data-favorite-count>0</strong><span>Favorites</span></div>
                <div><strong>420</strong><span>Loyalty points</span></div>
            </div>
            <div class="profile-grid">
                <form class="profile-form" data-profile-form>
                    <h3>Personal details</h3>
                    <div class="restaurant-form-grid">
                        <label>
                            Full name
                            <input type="text" name="name" value="Amina Hassan" required>
                        </label>
                        <label>
                            Phone
                            <input type="tel" name="phone" value="+971 50 482 1190" required>
                        </label>
                    </div>
                    <label>
                        Saved address
                        <input type="text" name="address" value="DIFC Gate Avenue, Dubai" required>
                    </label>
                    <button class="restaurant-btn restaurant-btn-primary" type="submit">
                        <i class="bi bi-save"></i>
                        Save Profile
                    </button>
                </form>
                <div class="profile-history">
                    <h3>Order and booking history</h3>
                    <div data-profile-history></div>
                </div>
            </div>
        </div>
    </section>

    <div class="restaurant-toast" data-restaurant-toast role="status" aria-live="polite"></div>

    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/js/restaurant-template.js') }}?v={{ filemtime(public_path('assets/js/restaurant-template.js')) }}"></script>
</body>

</html>
