<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $product['name'] }} / {{ $store['name'] }}</title>
    <meta name="description" content="{{ $product['description'] }}">

    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/ecommerce-template.css') }}?v={{ filemtime(public_path('assets/css/ecommerce-template.css')) }}" rel="stylesheet">
</head>

<body class="commerce-template-page commerce-product-detail-page">
    <header class="commerce-header">
        <nav class="commerce-nav">
            <a class="commerce-brand" href="{{ route('templates.ecommerce') }}" aria-label="{{ $store['name'] }} home">
                <span class="brand-mark">LC</span>
                <span>{{ $store['name'] }}</span>
            </a>

            <div class="commerce-nav-links" aria-label="Product navigation">
                <a href="{{ route('templates.ecommerce') }}#products">Products</a>
                <a href="{{ route('templates.ecommerce') }}#top-rated">Top Rated</a>
                <a href="{{ route('templates.ecommerce') }}#new-products">New</a>
                <a href="#similar-products">Similar</a>
            </div>

            <div class="commerce-nav-actions">
                <a class="commerce-back-link" href="{{ route('templates.ecommerce') }}#products">
                    <i class="bi bi-arrow-left"></i>
                    <span>Store</span>
                </a>
                <button class="icon-action icon-action-cart" type="button" data-cart-open title="Cart" aria-label="Open cart">
                    <i class="bi bi-bag"></i>
                    <span class="action-badge" data-cart-count>0</span>
                </button>
            </div>
        </nav>
    </header>

    <main>
        <section
            class="commerce-section product-detail-shell"
            data-product-detail
            data-product-id="{{ $product['id'] }}"
            data-product-name="{{ $product['name'] }}"
            data-product-category="{{ $product['category'] }}"
            data-product-price="{{ $product['price'] }}"
            data-product-rating="{{ $product['rating'] }}"
            data-product-image="{{ asset($product['image']) }}"
            aria-labelledby="product-detail-title"
        >
            <div class="product-detail-gallery" data-aos="fade-right">
                <div class="product-main-image">
                    <img src="{{ asset($galleryImages[0] ?? $product['image']) }}" alt="{{ $product['name'] }}" data-detail-main-image>
                    <span class="product-badge">{{ $product['badge'] }}</span>
                </div>
                <div class="product-thumb-grid" aria-label="{{ $product['name'] }} pictures">
                    @foreach ($galleryImages as $image)
                        <button class="product-thumb{{ $loop->first ? ' active' : '' }}" type="button" data-detail-thumb="{{ asset($image) }}" aria-label="Show picture {{ $loop->iteration }}">
                            <img src="{{ asset($image) }}" alt="{{ $product['name'] }} picture {{ $loop->iteration }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="product-detail-info" data-aos="fade-left" data-aos-delay="120">
                <a class="product-detail-crumb" href="{{ route('templates.ecommerce.section', 'products') }}">
                    <i class="bi bi-grid"></i>
                    Full catalog
                </a>
                <span class="commerce-eyebrow">{{ $categoryLabel }}</span>
                <h1 id="product-detail-title">{{ $product['name'] }}</h1>
                <p>{{ $product['description'] }}</p>

                <div class="product-detail-price-row">
                    <strong>${{ number_format($product['price'], 2) }}</strong>
                    <span><i class="bi bi-star-fill"></i> {{ number_format($product['rating'], 1) }} from {{ $product['reviews'] }} reviews</span>
                </div>

                <div class="product-detail-stats" aria-label="Product statistics">
                    <div>
                        <strong>{{ number_format($orderedCount) }}</strong>
                        <span>Times ordered</span>
                    </div>
                    <div>
                        <strong>24h</strong>
                        <span>Demo dispatch</span>
                    </div>
                    <div>
                        <strong>4</strong>
                        <span>Picture views</span>
                    </div>
                </div>

                <div class="product-detail-panel">
                    <div>
                        <span>Good for</span>
                        <p>{{ ucfirst($product['category']) }} setups, gifting, and everyday use.</p>
                    </div>
                    <div>
                        <span>Included</span>
                        <p>Product, care card, demo warranty note, and simple launch-ready packaging.</p>
                    </div>
                    <div>
                        <span>Demo account</span>
                        <p>Add it to cart, favorite it, then track the order from the store profile.</p>
                    </div>
                </div>

                <div class="product-detail-actions">
                    <button class="commerce-btn commerce-btn-primary" type="button" data-add-to-cart>
                        <i class="bi bi-bag-plus"></i>
                        Add to cart
                    </button>
                    <button class="commerce-btn commerce-btn-soft" type="button" data-favorite-btn aria-label="Save {{ $product['name'] }}">
                        <i class="bi bi-heart"></i>
                        Favorite
                    </button>
                </div>
            </div>
        </section>

        <section class="commerce-section product-detail-notes" aria-label="Product information">
            <article data-aos="fade-up">
                <i class="bi bi-box-seam"></i>
                <h2>Product information</h2>
                <p>Clean product copy, rating, price, category, and order count are ready for a real catalog build.</p>
            </article>
            <article data-aos="fade-up" data-aos-delay="80">
                <i class="bi bi-images"></i>
                <h2>Picture gallery</h2>
                <p>Multiple preview images help customers inspect the look before adding the item to cart.</p>
            </article>
            <article data-aos="fade-up" data-aos-delay="160">
                <i class="bi bi-truck"></i>
                <h2>Order journey</h2>
                <p>The cart and checkout demo connect this product page back to the existing order tracking flow.</p>
            </article>
        </section>

        <section id="similar-products" class="commerce-section product-similar-section" aria-labelledby="similar-products-title">
            <div class="commerce-section-head" data-aos="fade-up">
                <span class="commerce-eyebrow">Similar products</span>
                <h2 id="similar-products-title">More picks like {{ $product['name'] }}</h2>
                <p>Related products are selected from the same category first, then filled with top-rated catalog items.</p>
            </div>
            <div class="commerce-card-grid commerce-product-grid">
                @foreach ($similarProducts as $similarProduct)
                    @include('templates.partials.ecommerce-product-card', ['product' => $similarProduct, 'catalog' => false, 'delay' => ($loop->index % 3) * 80])
                @endforeach
            </div>
        </section>
    </main>

    <div class="product-hidden-catalog" hidden aria-hidden="true">
        @foreach ($allProducts as $catalogProduct)
            <span
                data-product-id="{{ $catalogProduct['id'] }}"
                data-product-name="{{ $catalogProduct['name'] }}"
                data-product-category="{{ $catalogProduct['category'] }}"
                data-product-price="{{ $catalogProduct['price'] }}"
                data-product-rating="{{ $catalogProduct['rating'] }}"
                data-product-image="{{ asset($catalogProduct['image']) }}"
            ></span>
        @endforeach
    </div>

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

    <div class="commerce-toast" data-commerce-toast role="status" aria-live="polite"></div>

    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/js/ecommerce-template.js') }}?v={{ filemtime(public_path('assets/js/ecommerce-template.js')) }}"></script>
</body>

</html>
