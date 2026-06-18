<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $store['name'] }} E-commerce Demo</title>
    <meta name="description" content="{{ $store['name'] }} modern light-mode e-commerce demo with product sections, guided order steps, search, favorites, cart, checkout, news, and poll.">

    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/ecommerce-template.css') }}?v={{ filemtime(public_path('assets/css/ecommerce-template.css')) }}" rel="stylesheet">
</head>

<body class="commerce-template-page">
    <header class="commerce-header" id="top">
        <nav class="commerce-nav">
            <a class="commerce-brand" href="{{ route('templates.ecommerce') }}" aria-label="{{ $store['name'] }} home">
                <span class="brand-mark">LC</span>
                <span>{{ $store['name'] }}</span>
            </a>

            <div class="commerce-nav-links" aria-label="Store navigation">
                <a href="#products">Products</a>
                <a href="#top-rated">Top Rated</a>
                <a href="#new-products">New</a>
                <a href="#news">News</a>
                <a href="#poll">Poll</a>
            </div>

            <div class="commerce-nav-actions">
                <a class="commerce-back-link" href="{{ route('home') }}#templates">
                    <i class="bi bi-arrow-left"></i>
                    <span>Templates</span>
                </a>
                <button class="icon-action" type="button" data-account-open title="Demo account" aria-label="Open demo account">
                    <i class="bi bi-person-circle"></i>
                </button>
                <button class="icon-action" type="button" data-favorites-jump title="Favorites" aria-label="Show favorite products">
                    <i class="bi bi-heart"></i>
                    <span class="action-badge" data-wishlist-count>0</span>
                </button>
                <button class="icon-action icon-action-cart" type="button" data-cart-open title="Cart" aria-label="Open cart">
                    <i class="bi bi-bag"></i>
                    <span class="action-badge" data-cart-count>0</span>
                </button>
            </div>
        </nav>
    </header>

    <main>
        <section class="commerce-hero" aria-labelledby="commerce-hero-title">
            <canvas class="hero-orbit-canvas" data-orbit-canvas aria-hidden="true"></canvas>
            <div class="hero-svg-field" aria-hidden="true">
                <svg viewBox="0 0 840 520" role="presentation" focusable="false">
                    <path d="M50 418C112 292 220 240 330 262C472 290 508 120 642 98C744 82 800 158 816 252" />
                    <path d="M18 238C148 196 202 72 350 78C492 84 542 214 676 198C744 190 796 148 830 96" />
                    <circle cx="190" cy="154" r="64" />
                    <circle cx="632" cy="346" r="92" />
                </svg>
            </div>

            <div class="commerce-hero-content" data-aos="fade-up">
                <span class="commerce-eyebrow">Light-mode store demo</span>
                <h1 id="commerce-hero-title">Useful products, guided by a smooth order journey.</h1>
                <p>{{ $store['tagline'] }}</p>
                <div class="commerce-hero-actions">
                    <a class="commerce-btn commerce-btn-primary" href="#products">
                        <i class="bi bi-bag-heart"></i>
                        Browse Products
                    </a>
                    <a class="commerce-btn commerce-btn-soft" href="{{ route('templates.ecommerce.section', 'products') }}">
                        <i class="bi bi-grid"></i>
                        View Full Catalog
                    </a>
                </div>
            </div>

            <div class="commerce-hero-stage" data-aos="zoom-in" data-aos-delay="140" aria-label="Featured store preview">
                <div class="mini-shop-card mini-shop-card-main" data-scroll-float>
                    <img src="{{ asset($topRatedProducts[0]['image']) }}" alt="{{ $topRatedProducts[0]['name'] }}">
                    <div>
                        <span>{{ $topRatedProducts[0]['badge'] }}</span>
                        <strong>{{ $topRatedProducts[0]['name'] }}</strong>
                        <small>${{ number_format($topRatedProducts[0]['price'], 2) }}</small>
                    </div>
                </div>
                <div class="mini-shop-card mini-shop-card-side" data-scroll-float>
                    <img src="{{ asset($newProducts[0]['image']) }}" alt="{{ $newProducts[0]['name'] }}">
                    <div>
                        <span>Just arrived</span>
                        <strong>{{ $newProducts[0]['name'] }}</strong>
                    </div>
                </div>
                <div class="hero-score-card">
                    <span>Customer rating</span>
                    <strong>4.8/5</strong>
                    <small>Average across {{ count($products) }} demo products</small>
                </div>
            </div>
        </section>

        <section class="commerce-strip" aria-label="Store highlights">
            <div data-aos="fade-up">
                <i class="bi bi-truck"></i>
                <span>2-day UAE delivery</span>
            </div>
            <div data-aos="fade-up" data-aos-delay="80">
                <i class="bi bi-credit-card-2-front"></i>
                <span>Demo checkout flow</span>
            </div>
            <div data-aos="fade-up" data-aos-delay="160">
                <i class="bi bi-arrow-repeat"></i>
                <span>30-day return window</span>
            </div>
        </section>

        <section id="story" class="commerce-section commerce-scroll-story" aria-labelledby="story-title">
            <div class="commerce-section-head" data-aos="fade-up">
                <span class="commerce-eyebrow">Order steps</span>
                <h2 id="story-title">A guided path from product choice to order confirmation.</h2>
                <p>The left preview stays with the customer while each step explains the order flow.</p>
            </div>

            <div class="scroll-story-layout">
                <div class="scroll-story-stage" aria-hidden="true">
                    <div class="story-device">
                        <div class="story-device-bar">
                            <span></span><span></span><span></span>
                        </div>
                        <div class="story-progress-track">
                            <span data-story-progress></span>
                        </div>
                        <div class="story-scene-card" data-story-scene-card>
                            <i class="bi bi-bag-plus"></i>
                            <strong>Choose</strong>
                            <small>Step 1 of 4</small>
                        </div>
                    </div>
                </div>

                <div class="scroll-story-steps">
                    <article class="story-step" data-story-step data-story-icon="bi-bag-plus" data-story-title="Choose" data-aos="fade-up">
                        <span>01</span>
                        <h3>Choose the right products</h3>
                        <p>Search, category chips, top-rated picks, and new arrivals help customers find the items they want faster.</p>
                    </article>
                    <article class="story-step" data-story-step data-story-icon="bi-cart-check" data-story-title="Cart" data-aos="fade-up">
                        <span>02</span>
                        <h3>Review the cart</h3>
                        <p>The cart drawer shows product photos, quantity controls, subtotal, shipping, and the final demo total.</p>
                    </article>
                    <article class="story-step" data-story-step data-story-icon="bi-person-lines-fill" data-story-title="Details" data-aos="fade-up">
                        <span>03</span>
                        <h3>Add customer details</h3>
                        <p>The checkout panel collects contact, address, delivery, and payment choices in one focused flow.</p>
                    </article>
                    <article class="story-step" data-story-step data-story-icon="bi-patch-check" data-story-title="Confirm" data-aos="fade-up">
                        <span>04</span>
                        <h3>Confirm the order</h3>
                        <p>The final step gives shoppers a clear confirmation moment before they continue through the rest of the site.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="products" class="commerce-section commerce-shop paginated-section" data-section-pagination data-page-size="6" aria-labelledby="products-title">
            <div class="commerce-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="commerce-eyebrow">Products</span>
                    <h2 id="products-title">Full product collection</h2>
                    <p>Search, filter by category, favorite products, and add items to a live demo cart.</p>
                </div>
                <a class="view-more-link" href="{{ route('templates.ecommerce.section', 'products') }}">
                    View more
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="commerce-shop-tools" data-aos="fade-up" data-aos-delay="80">
                <label class="commerce-search">
                    <i class="bi bi-search"></i>
                    <input id="productSearch" type="search" placeholder="Search lamps, candles, desk, travel..." autocomplete="off">
                </label>

                <div class="commerce-categories" aria-label="Product categories">
                    @foreach ($categories as $categoryKey => $categoryName)
                        <button class="category-chip {{ $categoryKey === 'all' ? 'active' : '' }}" type="button" data-category-filter="{{ $categoryKey }}" aria-pressed="{{ $categoryKey === 'all' ? 'true' : 'false' }}">{{ $categoryName }}</button>
                    @endforeach
                </div>
            </div>

            <div class="commerce-card-grid commerce-product-grid" data-product-grid data-page-items>
                @foreach ($products as $product)
                    @include('templates.partials.ecommerce-product-card', ['product' => $product, 'catalog' => true, 'delay' => ($loop->index % 3) * 80])
                @endforeach
            </div>

            <div class="commerce-empty" data-product-empty hidden>
                <i class="bi bi-search-heart"></i>
                <h3>No products found</h3>
                <p>Try another search or category.</p>
            </div>

            <div class="section-pagination" data-pagination-controls></div>
        </section>

        <section id="top-rated" class="commerce-section commerce-feature-section paginated-section" data-section-pagination data-page-size="3" aria-labelledby="top-rated-title">
            <div class="commerce-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="commerce-eyebrow">Top rated</span>
                    <h2 id="top-rated-title">Loved by customers</h2>
                    <p>Highest-rated products from Luma & Co. shoppers.</p>
                </div>
                <a class="view-more-link" href="{{ route('templates.ecommerce.section', 'top-rated') }}">
                    View more
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="commerce-card-grid" data-page-items>
                @foreach ($topRatedProducts as $product)
                    @include('templates.partials.ecommerce-product-card', ['product' => $product, 'catalog' => false, 'delay' => ($loop->index % 3) * 80])
                @endforeach
            </div>
            <div class="section-pagination" data-pagination-controls></div>
        </section>

        <section id="new-products" class="commerce-section commerce-feature-section commerce-soft-section paginated-section" data-section-pagination data-page-size="3" aria-labelledby="new-products-title">
            <div class="commerce-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="commerce-eyebrow">New products</span>
                    <h2 id="new-products-title">Fresh arrivals this month</h2>
                    <p>Newly added products ready for launch-focused shoppers.</p>
                </div>
                <a class="view-more-link" href="{{ route('templates.ecommerce.section', 'new-products') }}">
                    View more
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="commerce-card-grid" data-page-items>
                @foreach ($newProducts as $product)
                    @include('templates.partials.ecommerce-product-card', ['product' => $product, 'catalog' => false, 'delay' => ($loop->index % 3) * 80])
                @endforeach
            </div>
            <div class="section-pagination" data-pagination-controls></div>
        </section>

        <section id="about" class="commerce-section commerce-about" aria-labelledby="about-title">
            <div class="about-media" data-aos="zoom-in">
                <img src="{{ asset('assets/img/get_started.webp') }}" alt="Bright studio with e-commerce products">
            </div>
            <div class="about-copy" data-aos="fade-up">
                <span class="commerce-eyebrow">About us</span>
                <h2 id="about-title">{{ $store['name'] }} curates calm, useful pieces for modern routines.</h2>
                <p>We focus on products that earn their space: lighting that softens a room, desk tools that reduce friction, travel organizers that simplify movement, and wellness goods that make daily rituals easier.</p>
                <div class="about-stats">
                    <div>
                        <strong>12</strong>
                        <span>Curated products</span>
                    </div>
                    <div>
                        <strong>4.8</strong>
                        <span>Average rating</span>
                    </div>
                    <div>
                        <strong>30d</strong>
                        <span>Returns</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="news" class="commerce-section commerce-news paginated-section" data-section-pagination data-page-size="3" aria-labelledby="news-title">
            <div class="commerce-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="commerce-eyebrow">News</span>
                    <h2 id="news-title">Store journal and buying guides</h2>
                    <p>Useful product care notes, launch updates, and practical shopping guides.</p>
                </div>
                <a class="view-more-link" href="{{ route('templates.ecommerce.section', 'news') }}">
                    View more
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="commerce-news-grid" data-page-items>
                @foreach ($news as $article)
                    <article class="news-card" data-page-item data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                        <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}">
                        <div>
                            <span>{{ $article['category'] }} / {{ $article['date'] }}</span>
                            <h3>{{ $article['title'] }}</h3>
                            <p>{{ $article['summary'] }}</p>
                            <a href="{{ route('templates.ecommerce.section', 'news') }}">Read more <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="section-pagination" data-pagination-controls></div>
        </section>

        <section id="poll" class="commerce-section commerce-poll paginated-section" data-section-pagination data-page-size="2" aria-labelledby="poll-title">
            <div class="commerce-section-head section-head-row" data-aos="fade-up">
                <div>
                    <span class="commerce-eyebrow">Poll</span>
                    <h2 id="poll-title">{{ $poll['question'] }}</h2>
                    <p>Let customers vote on the next collection and show live-looking results.</p>
                </div>
                <a class="view-more-link" href="{{ route('templates.ecommerce.section', 'poll') }}">
                    View more
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="poll-options" data-page-items>
                @foreach ($poll['options'] as $option)
                    <button class="poll-option" type="button" data-page-item data-poll-option data-votes="{{ $option['votes'] }}" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 2) * 80 }}">
                        <span>{{ $option['label'] }}</span>
                        <strong>{{ $option['votes'] }}%</strong>
                        <i style="--poll-width: {{ $option['votes'] }}%"></i>
                    </button>
                @endforeach
            </div>
            <div class="section-pagination" data-pagination-controls></div>
        </section>

        <section id="contact" class="commerce-section commerce-contact" aria-labelledby="contact-title">
            <div class="commerce-section-head" data-aos="fade-up">
                <span class="commerce-eyebrow">Contact us</span>
                <h2 id="contact-title">Need this template customized?</h2>
                <p>Use the demo form to see how contact interactions can work without leaving the page.</p>
            </div>
            <div class="contact-layout">
                <div class="contact-info" data-aos="fade-up">
                    <a href="mailto:{{ $store['email'] }}">
                        <i class="bi bi-envelope"></i>
                        {{ $store['email'] }}
                    </a>
                    <a href="tel:+971524186090">
                        <i class="bi bi-telephone"></i>
                        {{ $store['phone'] }}
                    </a>
                    <span>
                        <i class="bi bi-geo-alt"></i>
                        {{ $store['address'] }}
                    </span>
                </div>
                <form class="contact-form" data-aos="fade-up" data-contact-form novalidate>
                    <div class="form-grid">
                        <label>
                            Name
                            <input type="text" name="name" value="Demo Visitor" required>
                        </label>
                        <label>
                            Email
                            <input type="email" name="email" value="buyer@example.com" required>
                        </label>
                    </div>
                    <label>
                        Message
                        <textarea name="message" rows="4" required>I want an e-commerce website like Luma & Co.</textarea>
                    </label>
                    <button class="commerce-btn commerce-btn-primary" type="submit">
                        <i class="bi bi-send"></i>
                        Send Demo Message
                    </button>
                </form>
            </div>
        </section>
    </main>

    <aside class="cart-drawer" data-cart-drawer aria-label="Shopping cart" aria-hidden="true">
        <div class="cart-drawer-panel">
            <div class="drawer-head">
                <div>
                    <span class="commerce-eyebrow">Your cart</span>
                    <h2>Demo order</h2>
                </div>
                <button class="icon-action" type="button" data-cart-close title="Close cart" aria-label="Close cart">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="cart-items" data-cart-items></div>
            <div class="cart-empty" data-cart-empty>
                <i class="bi bi-bag"></i>
                <p>Your cart is empty.</p>
            </div>

            <div class="cart-summary">
                <div>
                    <span>Subtotal</span>
                    <strong data-cart-subtotal>$0.00</strong>
                </div>
                <div>
                    <span>Shipping</span>
                    <strong data-cart-shipping>$0.00</strong>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <strong data-cart-total>$0.00</strong>
                </div>
                <button class="commerce-btn commerce-btn-primary" type="button" data-checkout-open>
                    <i class="bi bi-credit-card"></i>
                    Checkout
                </button>
            </div>
        </div>
    </aside>

    <section class="checkout-panel" data-checkout-panel hidden aria-label="Checkout">
        <div class="checkout-card">
            <div class="drawer-head">
                <div>
                    <span class="commerce-eyebrow">Checkout</span>
                    <h2>Complete demo order</h2>
                </div>
                <button class="icon-action" type="button" data-checkout-close title="Close checkout" aria-label="Close checkout">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <form data-checkout-form>
                <div class="form-grid">
                    <label>
                        Full name
                        <input type="text" value="Amina Hassan" required>
                    </label>
                    <label>
                        Email
                        <input type="email" value="buyer@example.com" required>
                    </label>
                    <label>
                        Phone number
                        <input type="tel" value="+971 50 482 1190" required>
                    </label>
                    <label>
                        City
                        <input type="text" value="Dubai" required>
                    </label>
                </div>
                <label>
                    Street address
                    <input type="text" value="Dubai Design District, Dubai" required>
                </label>
                <div class="form-grid">
                    <label>
                        Building / villa
                        <input type="text" value="Building 7, Luma Residence" required>
                    </label>
                    <label>
                        Apartment / floor
                        <input type="text" value="Apt 1204, Floor 12" required>
                    </label>
                </div>
                <label>
                    Delivery notes
                    <textarea rows="3">Call when arriving at reception.</textarea>
                </label>
                <div class="payment-options" aria-label="Payment method">
                    <label>
                        <input type="radio" name="payment" checked>
                        Demo card
                    </label>
                    <label>
                        <input type="radio" name="payment">
                        Cash on delivery
                    </label>
                </div>
                <button class="commerce-btn commerce-btn-primary" type="submit">
                    <i class="bi bi-check2-circle"></i>
                    Place Demo Order
                </button>
            </form>
        </div>
    </section>

    <section class="account-modal" data-account-modal hidden aria-label="Customer profile">
        <div class="account-card">
            <div class="drawer-head">
                <div>
                    <span class="commerce-eyebrow">Profile</span>
                    <h2 data-profile-title>Amina Hassan</h2>
                </div>
                <button class="icon-action" type="button" data-account-close title="Close profile" aria-label="Close profile">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="demo-login">
                <div>
                    <span>Email</span>
                    <strong data-profile-summary-email>buyer@example.com</strong>
                </div>
                <div>
                    <span>Phone</span>
                    <strong data-profile-summary-phone>+971 50 482 1190</strong>
                </div>
                <div>
                    <span>Password</span>
                    <strong>luma2026</strong>
                </div>
            </div>
            <div class="account-metrics">
                <div>
                    <strong data-account-orders>2</strong>
                    <span>Orders</span>
                </div>
                <div>
                    <strong data-account-favorites>2</strong>
                    <span>Favorites</span>
                </div>
                <div>
                    <strong data-account-addresses>2</strong>
                    <span>Addresses</span>
                </div>
                <div>
                    <strong>Silver</strong>
                    <span>Status</span>
                </div>
            </div>

            <div class="profile-grid">
                <form class="profile-panel profile-panel-details" data-profile-form>
                    <div class="account-panel-head">
                        <div>
                            <span>Update information</span>
                            <h3>Personal details</h3>
                        </div>
                    </div>
                    <div class="profile-identity">
                        <span class="profile-avatar" data-profile-avatar>AH</span>
                        <div>
                            <strong data-profile-card-name>Amina Hassan</strong>
                            <p>Demo shopper profile for saved addresses, orders, and favorites.</p>
                        </div>
                    </div>
                    <div class="profile-form-body">
                        <div class="form-grid">
                            <label>
                                Full name
                                <input type="text" name="name" data-profile-name value="Amina Hassan" required>
                            </label>
                            <label>
                                Email
                                <input type="email" name="email" data-profile-email value="buyer@example.com" required>
                            </label>
                        </div>
                        <label>
                            Phone number
                            <input type="tel" name="phone" data-profile-phone value="+971 50 482 1190" required>
                        </label>
                    </div>
                    <button class="commerce-btn commerce-btn-primary" type="submit">
                        <i class="bi bi-save"></i>
                        Save information
                    </button>
                </form>

                <section class="profile-panel">
                    <div class="account-panel-head">
                        <div>
                            <span>Address management</span>
                            <h3>Delivery addresses</h3>
                        </div>
                        <button class="commerce-btn commerce-btn-soft mini-action" type="button" data-address-toggle>
                            <i class="bi bi-plus-lg"></i>
                            Add
                        </button>
                    </div>
                    <form class="address-form address-composer" data-address-form hidden>
                        <div class="address-form-head">
                            <span class="address-form-icon"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <h4>Add delivery address</h4>
                                <p>Save a complete address with phone number and delivery notes.</p>
                            </div>
                        </div>
                        <div class="address-field-group">
                            <h4>Contact</h4>
                            <div class="form-grid">
                                <label>
                                    Address label
                                    <input type="text" name="label" value="Weekend home" required>
                                </label>
                                <label>
                                    Recipient
                                    <input type="text" name="recipient" value="Amina Hassan" required>
                                </label>
                                <label>
                                    Phone number
                                    <input type="tel" name="phone" value="+971 55 220 8841" required>
                                </label>
                                <label>
                                    City
                                    <input type="text" name="city" value="Dubai" required>
                                </label>
                            </div>
                        </div>
                        <div class="address-field-group">
                            <h4>Location</h4>
                            <div class="form-grid">
                                <label>
                                    Building / villa
                                    <input type="text" name="building" value="Villa 18, Palm View" required>
                                </label>
                                <label>
                                    Apartment / floor
                                    <input type="text" name="unit" value="Ground floor" required>
                                </label>
                            </div>
                            <label>
                                Street address
                                <input type="text" name="street" value="Al Wasl Road, Jumeirah" required>
                            </label>
                            <label>
                                Delivery notes
                                <textarea name="notes" rows="3">Leave package with security after calling.</textarea>
                            </label>
                        </div>
                        <div class="address-form-actions">
                            <button class="commerce-btn commerce-btn-primary" type="submit">
                                <i class="bi bi-check2"></i>
                                Save address
                            </button>
                            <button class="commerce-btn commerce-btn-soft" type="button" data-address-cancel>
                                Cancel
                            </button>
                        </div>
                    </form>
                    <div class="address-list" data-address-list></div>
                </section>
            </div>

            <section class="profile-panel">
                <div class="account-panel-head">
                    <div>
                        <span>Track orders</span>
                        <h3>Recent orders</h3>
                    </div>
                </div>
                <div class="order-list" data-order-list></div>
            </section>

            <section class="profile-panel" data-history-section hidden>
                <div class="account-panel-head">
                    <div>
                        <span>History view</span>
                        <h3>Recently viewed</h3>
                    </div>
                </div>
                <div class="mini-product-list" data-history-list></div>
            </section>

            <section class="profile-panel">
                <div class="account-panel-head">
                    <div>
                        <span>Saved products</span>
                        <h3>Favorites</h3>
                    </div>
                    <button class="commerce-btn commerce-btn-soft mini-action" type="button" data-profile-show-favorites>
                        <i class="bi bi-heart"></i>
                        View
                    </button>
                </div>
                <div class="mini-product-list" data-profile-favorites-list></div>
            </section>
        </div>
    </section>

    <div class="commerce-toast" data-commerce-toast role="status" aria-live="polite"></div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/js/ecommerce-template.js') }}?v={{ filemtime(public_path('assets/js/ecommerce-template.js')) }}"></script>
</body>

</html>
