<article
    class="commerce-product"
    data-product-id="{{ $product['id'] }}"
    data-product-name="{{ $product['name'] }}"
    data-product-category="{{ $product['category'] }}"
    data-product-price="{{ $product['price'] }}"
    data-product-rating="{{ $product['rating'] }}"
    data-product-image="{{ asset($product['image']) }}"
    @if (!empty($catalog)) data-catalog-product @endif
    data-page-item
    data-aos="fade-up"
    data-aos-delay="{{ $delay ?? 0 }}"
>
    <div class="product-media">
        <a class="product-image-link" href="{{ route('templates.ecommerce.product', $product['id']) }}" aria-label="View {{ $product['name'] }}">
            <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" loading="lazy">
        </a>
        <span class="product-badge">{{ $product['badge'] }}</span>
        <button class="favorite-btn" type="button" data-favorite-btn title="Save favorite" aria-label="Save {{ $product['name'] }}">
            <i class="bi bi-heart"></i>
        </button>
    </div>
    <div class="product-body">
        <div class="product-meta">
            <span>{{ ucfirst($product['category']) }}</span>
            <strong><i class="bi bi-star-fill"></i> {{ number_format($product['rating'], 1) }} ({{ $product['reviews'] }})</strong>
        </div>
        <h3>{{ $product['name'] }}</h3>
        <p>{{ $product['description'] }}</p>
        <div class="product-bottom">
            <strong>${{ number_format($product['price'], 2) }}</strong>
            <div class="product-actions">
                <a class="product-view-link" href="{{ route('templates.ecommerce.product', $product['id']) }}">
                    <i class="bi bi-eye"></i>
                    View
                </a>
                <button class="add-to-cart-btn" type="button" data-add-to-cart>
                    <i class="bi bi-plus-lg"></i>
                    Add
                </button>
            </div>
        </div>
    </div>
</article>
