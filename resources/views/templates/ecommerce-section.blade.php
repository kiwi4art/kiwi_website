<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $section['title'] }} / {{ $store['name'] }}</title>
    <meta name="description" content="{{ $section['description'] }}">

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

<body class="commerce-template-page commerce-list-page">
    <header class="commerce-header">
        <nav class="commerce-nav">
            <a class="commerce-brand" href="{{ route('templates.ecommerce') }}" aria-label="{{ $store['name'] }} home">
                <span class="brand-mark">LC</span>
                <span>{{ $store['name'] }}</span>
            </a>

            <div class="commerce-nav-links" aria-label="View more navigation">
                <a href="{{ route('templates.ecommerce') }}#products">Products</a>
                <a href="{{ route('templates.ecommerce') }}#top-rated">Top Rated</a>
                <a href="{{ route('templates.ecommerce') }}#new-products">New</a>
                <a href="{{ route('templates.ecommerce') }}#news">News</a>
                <a href="{{ route('templates.ecommerce') }}#poll">Poll</a>
            </div>

            <div class="commerce-nav-actions">
                <a class="commerce-back-link" href="{{ route('templates.ecommerce') }}#{{ $sectionKey === 'new-products' ? 'new-products' : ($sectionKey === 'top-rated' ? 'top-rated' : $sectionKey) }}">
                    <i class="bi bi-arrow-left"></i>
                    <span>Back</span>
                </a>
            </div>
        </nav>
    </header>

    <main>
        <section class="commerce-section commerce-list-hero">
            <div class="commerce-section-head" data-aos="fade-up">
                <span class="commerce-eyebrow">{{ $section['eyebrow'] }}</span>
                <h1>{{ $section['title'] }}</h1>
                <p>{{ $section['description'] }}</p>
            </div>
        </section>

        <section class="commerce-section paginated-section" data-section-pagination data-page-size="{{ $section['type'] === 'news' ? 4 : ($section['type'] === 'poll' ? 2 : ($sectionKey === 'new-products' ? 3 : 6)) }}">
            @if ($section['type'] === 'products')
                <div class="commerce-card-grid commerce-product-grid" data-page-items>
                    @foreach ($section['items'] as $product)
                        @include('templates.partials.ecommerce-product-card', ['product' => $product, 'catalog' => false, 'delay' => ($loop->index % 3) * 80])
                    @endforeach
                </div>
            @elseif ($section['type'] === 'news')
                <div class="commerce-news-grid" data-page-items>
                    @foreach ($section['items'] as $article)
                        <article class="news-card" data-page-item data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                            <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" loading="lazy">
                            <div>
                                <span>{{ $article['category'] }} / {{ $article['date'] }}</span>
                                <h3>{{ $article['title'] }}</h3>
                                <p>{{ $article['summary'] }}</p>
                                <a href="{{ route('templates.ecommerce') }}#contact">Ask about this <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="commerce-section-head compact-head" data-aos="fade-up">
                    <h2>{{ $section['question'] }}</h2>
                </div>
                <div class="poll-options poll-options-large" data-page-items>
                    @foreach ($section['items'] as $option)
                        <button class="poll-option" type="button" data-page-item data-poll-option data-votes="{{ $option['votes'] }}" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 2) * 80 }}">
                            <span>{{ $option['label'] }}</span>
                            <strong>{{ $option['votes'] }}%</strong>
                            <i style="--poll-width: {{ $option['votes'] }}%"></i>
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="section-pagination" data-pagination-controls></div>
        </section>
    </main>

    <div class="commerce-toast" data-commerce-toast role="status" aria-live="polite"></div>

    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/js/ecommerce-template.js') }}?v={{ filemtime(public_path('assets/js/ecommerce-template.js')) }}"></script>
</body>

</html>
