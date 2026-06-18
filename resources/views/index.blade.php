<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Kiwi4Art</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">


    <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}?v={{ filemtime(public_path('assets/css/main.css')) }}" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="assets/img/logo.png" alt=""> -->
                <h1 class="sitename">Kiwi4art</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#templates">Templates</a></li>
                    {{-- <li><a href="#clients">Clients</a></li> --}}
                    {{-- <li><a href="#portfolio">Portfolio</a></li> --}}
                    <li><a href="#team">Team</a></li>
                    {{-- <li><a href="#pricing">Pricing</a></li> --}}
                    {{-- <li class="dropdown"><a href="#"><span>Dropdown</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="#">Dropdown 1</a></li>
                            <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i
                                        class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="#">Deep Dropdown 1</a></li>
                                    <li><a href="#">Deep Dropdown 2</a></li>
                                    <li><a href="#">Deep Dropdown 3</a></li>
                                    <li><a href="#">Deep Dropdown 4</a></li>
                                    <li><a href="#">Deep Dropdown 5</a></li>
                                </ul>
                            </li>
                            <li><a href="#">Dropdown 2</a></li>
                            <li><a href="#">Dropdown 3</a></li>
                            <li><a href="#">Dropdown 4</a></li>
                        </ul>
                    </li> --}}
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a class="btn-getstarted" href="#about">Get Started</a>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background">

            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center"
                        data-aos="zoom-out">
                        <h1>{{ $settings->title }}</h1>
                        <p>{{ $settings->description }}</p>
                        <div class="d-flex">
                            <a href="#about" class="btn-get-started">Get Started</a>
                            <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8"
                                class="glightbox btn-watch-video d-flex align-items-center"><i
                                    class="bi bi-play-circle"></i><span>Watch Video</span></a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
                        <img src="{{ asset('assets/img/hero-img.png') }}" class="img-fluid animated" alt=""
                            loading="lazy">
                    </div>
                </div>
            </div>

            <div class="hero-wave">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
                    <path fill="#ffffff" d="M0,40 C240,80 480,0 720,40 C960,80 1200,10 1440,50 L1440,80 L0,80 Z"/>
                </svg>
            </div>

        </section><!-- /Hero Section -->



        <!-- About Section -->
        <section id="about" class="about section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>About Us</h2>
            </div><!-- End Section Title -->

            <div class="container">
                @php
                    $aboutItem = $about->first();
                @endphp

                <div class="row justify-content-center">
                    @if ($aboutItem)
                        <div class="col-lg-10 col-xl-8" data-aos="fade-up" data-aos-delay="200">
                            <div class="about-card text-center">
                                <p class="about-description mb-0">{{ $aboutItem->description }}</p>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

        </section><!-- /About Section -->

        <!-- Why Us Section -->
        <section id="why-us" class="section why-us light-background" data-builder="section">

            <div class="container-fluid">

                <div class="row gy-4">

                    <div class="col-lg-7 d-flex flex-column justify-content-center order-2 order-lg-1">

                        <div class="content px-xl-5" data-aos="fade-up" data-aos-delay="100">
                            <h3><strong>The Digital Transformation Journey Starts with a Thoughtful Step
                                </strong></h3>
                            <p>
                                We are committed to delivering innovative and comprehensive software solutions, starting
                                with a deep understanding of your needs and continuing through to success at every
                                stage. Our expertise covers every phase of development to ensure a product that meets
                                your expectations and adds real value to your business.
                            </p>
                        </div>

                        <div class="faq-container px-xl-5" data-aos="fade-up" data-aos-delay="200">


                            {{-- @foreach ($questions as $index => $item) --}}
                            <div class="faq-item">
                                {{-- <h3><span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span> --}}
                                <h3><span>01 </span>Requirements Gathering and Analysis</h3>
                                {{-- {{ $item->title }}</h3> --}}
                                <div class="faq-content">
                                    {{-- <p>{{ $item->description }}</p> --}}
                                    <p>
                                        Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus
                                        laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor
                                        rhoncus dolor purus non.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->
                            {{-- @endforeach --}}

                            <div class="faq-item">
                                {{-- <h3><span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span> --}}
                                <h3><span>02 </span>Planning and Design</h3>
                                {{-- {{ $item->title }}</h3> --}}
                                <div class="faq-content">
                                    {{-- <p>{{ $item->description }}</p> --}}
                                    <p>
                                        Feugiat scelerisque varius morbi enim nunc faucibus a pellentesque. Id interdum
                                        velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque
                                        eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris
                                        ultrices eros in cursus turpis massa tincidunt dui.

                                    </p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->


                            <div class="faq-item">
                                {{-- <h3><span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span> --}}
                                <h3><span>03 </span> Development and Implementation</h3>
                                {{-- {{ $item->title }}</h3> --}}
                                <div class="faq-content">
                                    {{-- <p>{{ $item->description }}</p> --}}
                                    <p>
                                        Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Eleifend
                                        mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus
                                        pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit.
                                        Rutrum tellus pellentesque eu tincidunt.
                                    </p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item">
                                {{-- <h3><span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span> --}}
                                <h3><span>04 </span>Testing and Deployment</h3>
                                {{-- {{ $item->title }}</h3> --}}
                                <div class="faq-content">
                                    {{-- <p>{{ $item->description }}</p> --}}
                                    <p>
                                        Sed iusto tempora qu Quaerat possimus. Dignissimos tenetur Sed iusto tempora
                                        Quaerat possimus. Testing ensures the system is error-free, and deployment
                                        involves launching the product with ongoing support and monitoring.
                                    </p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->
                        </div>

                    </div>

                    <div class="col-lg-5 order-1 order-lg-2 why-us-img">
                        <img src="assets/img/developer-team.png" class="img-fluid" alt="" data-aos="zoom-in"
                            data-aos-delay="100">
                    </div>
                </div>

            </div>

        </section><!-- /Why Us Section -->
        <!-- Services Section -->
        <section id="services" class="services section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Services</h2>
                <p>{{ $settings->services_section_text ?? 'We provide a complete set of digital solutions to help your business grow and stay ahead.' }}</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">
                    @foreach ($services as $service)
                        @php
                            $t = strtolower($service->title ?? '');
                            $serviceIcon = match(true) {
                                str_contains($t,'mobile') || str_contains($t,'app')                       => 'bi-phone-fill',
                                str_contains($t,'web')   || str_contains($t,'site')                       => 'bi-globe2',
                                str_contains($t,'graphic')|| str_contains($t,'print')|| str_contains($t,'design') => 'bi-palette-fill',
                                str_contains($t,'social')|| str_contains($t,'media')|| str_contains($t,'market')  => 'bi-megaphone-fill',
                                str_contains($t,'seo')   || str_contains($t,'search')                     => 'bi-search-heart',
                                str_contains($t,'cloud') || str_contains($t,'host')                       => 'bi-cloud-fill',
                                str_contains($t,'secur') || str_contains($t,'cyber')                      => 'bi-shield-fill',
                                str_contains($t,'data')  || str_contains($t,'analyt')                     => 'bi-bar-chart-fill',
                                str_contains($t,'ai')    || str_contains($t,'intellig')                   => 'bi-cpu-fill',
                                str_contains($t,'video') || str_contains($t,'photo')                      => 'bi-camera-video-fill',
                                str_contains($t,'consult')                                                 => 'bi-people-fill',
                                str_contains($t,'support')|| str_contains($t,'help')                      => 'bi-headset',
                                str_contains($t,'email') || str_contains($t,'mail')                       => 'bi-envelope-fill',
                                str_contains($t,'ecommerce')|| str_contains($t,'shop')|| str_contains($t,'store') => 'bi-bag-fill',
                                str_contains($t,'brand') || str_contains($t,'logo')                       => 'bi-stars',
                                default                                                                    => 'bi-gear-fill',
                            };
                        @endphp
                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="service-item position-relative">
                                <div class="icon">
                                    @if ($service->image_path)
                                        <img src="{{ asset('storage/' . $service->image_path) }}"
                                            alt="{{ $service->title }}" width="54" height="54"
                                            style="border-radius: 50px" loading="lazy">
                                    @else
                                        <div class="service-icon-placeholder">
                                            <i class="bi {{ $serviceIcon }}"></i>
                                        </div>
                                    @endif
                                </div>
                                <h4><a href="" class="stretched-link">{{ $service->title }}</a></h4>
                                <p>{{ $service->description }}</p>
                            </div>
                        </div>
                    @endforeach
                    {{-- <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-item position-relative">
                            <div class="icon"><i class="bi bi-activity icon"></i></div>
                            <h4><a href="" class="stretched-link">Lorem Ipsum</a></h4>
                            <p>Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi</p>
                        </div>
                    </div> --}}
                </div>

            </div>

        </section><!-- /Services Section -->

        <!-- Templates Section -->
        <section id="templates" class="templates section">

            <div class="container section-title" data-aos="fade-up">
                <h2>Website Templates</h2>
                <p>Select a category to explore ready-made website directions for your next Kiwi4Art project.</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="template-category-tabs" role="group" aria-label="Website template categories">
                    <button class="template-filter active" type="button" data-template-filter="all" aria-pressed="true">
                        <i class="bi bi-grid-fill"></i>
                        <span>All</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="business-website" aria-pressed="false">
                        <i class="bi bi-briefcase-fill"></i>
                        <span>Business Website</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="restaurant-cafe" aria-pressed="false">
                        <i class="bi bi-cup-hot-fill"></i>
                        <span>Restaurant / Cafe</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="real-estate" aria-pressed="false">
                        <i class="bi bi-house-heart-fill"></i>
                        <span>Real Estate</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="clinic-medical" aria-pressed="false">
                        <i class="bi bi-heart-pulse-fill"></i>
                        <span>Clinic / Medical</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="beauty-salon" aria-pressed="false">
                        <i class="bi bi-flower1"></i>
                        <span>Beauty Salon</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="portfolio" aria-pressed="false">
                        <i class="bi bi-person-workspace"></i>
                        <span>Portfolio</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="app-landing-page" aria-pressed="false">
                        <i class="bi bi-phone-fill"></i>
                        <span>App Landing Page</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="e-commerce" aria-pressed="false">
                        <i class="bi bi-bag-heart-fill"></i>
                        <span>E-commerce</span>
                    </button>
                    <button class="template-filter" type="button" data-template-filter="dashboard-admin-panel" aria-pressed="false">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard / Admin Panel</span>
                    </button>
                </div>

                <div class="templates-grid" data-template-grid>
                    <article class="template-card" data-template-category="e-commerce">
                        <div class="template-preview template-preview-shop">
                            <div class="template-browser-bar">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="template-shop-shell">
                                <div class="template-shop-header">
                                    <div class="template-brand">
                                        <img src="{{ asset('assets/img/kiwi-logo-2026.png') }}" alt="Kiwi4Art logo" loading="lazy">
                                        <strong>Kiwi4Art Store</strong>
                                    </div>
                                    <div class="template-shop-icons">
                                        <i class="bi bi-search"></i>
                                        <i class="bi bi-bag"></i>
                                    </div>
                                </div>
                                <div class="template-shop-hero">
                                    <span>New Collection</span>
                                    <h3>Creative products, clean checkout</h3>
                                    <button type="button">Shop Now</button>
                                </div>
                                <div class="template-product-row">
                                    <div class="template-product-card">
                                        <div></div>
                                        <span>Featured</span>
                                    </div>
                                    <div class="template-product-card">
                                        <div></div>
                                        <span>Best Seller</span>
                                    </div>
                                    <div class="template-product-card">
                                        <div></div>
                                        <span>New Arrival</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="template-card-body">
                            <span class="template-type">E-commerce</span>
                            <h3>Modern Online Store</h3>
                            <p>Product collections, promotional hero area, cart-ready header, and polished storefront blocks.</p>
                            <a href="{{ route('templates.ecommerce') }}" class="template-action">
                                Open live demo
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>

                    <article class="template-card" data-template-category="restaurant-cafe">
                        <div class="template-preview template-preview-cafe">
                            <div class="template-cafe-hero">
                                <div class="template-cafe-nav">
                                    <div class="template-brand">
                                        <img src="{{ asset('assets/img/kiwi-logo-2026.png') }}" alt="Kiwi4Art logo" loading="lazy">
                                        <strong>Saffron & Sage</strong>
                                    </div>
                                    <span>Reserve</span>
                                </div>
                                <div class="template-cafe-copy">
                                    <span>Glass Dining</span>
                                    <h3>Menu, booking, and pre-order flow</h3>
                                </div>
                            </div>
                            <div class="template-menu-panel">
                                <div class="template-menu-item">
                                    <i class="bi bi-stars"></i>
                                    <span>Saffron Sea Bass</span>
                                    <strong>AED 112</strong>
                                </div>
                                <div class="template-menu-item">
                                    <i class="bi bi-calendar2-check"></i>
                                    <span>Table + Pre-order</span>
                                    <strong>8 PM</strong>
                                </div>
                                <div class="template-menu-item">
                                    <i class="bi bi-speedometer2"></i>
                                    <span>Admin Dashboard</span>
                                    <strong>Live</strong>
                                </div>
                            </div>
                        </div>
                        <div class="template-card-body">
                            <span class="template-type">Restaurant / Cafe</span>
                            <h3>Restaurant Menu & Booking</h3>
                            <p>Glassmorphism restaurant demo with menu search, cart, ordering, table booking, pre-order, tracking, and admin preview.</p>
                            <a href="{{ route('templates.restaurant') }}" class="template-action">
                                Open live demo
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>

                <div class="template-empty" data-template-empty hidden>
                    <i class="bi bi-layout-text-window-reverse"></i>
                    <h3>Templates coming soon</h3>
                    <p>This category is ready in the selector. Add your first sample and it will appear here automatically.</p>
                </div>
            </div>

        </section><!-- /Templates Section -->

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section">

            {{-- Decorative background elements --}}
            <div class="cta-bg-grid"></div>
            <div class="cta-orb cta-orb-1"></div>
            <div class="cta-orb cta-orb-2"></div>
            <div class="cta-orb cta-orb-3"></div>

            <div class="container">

                <div class="cta-content" data-aos="fade-up">
                    <span class="cta-badge">
                        <i class="bi bi-stars"></i> Let's Build Something Great
                    </span>

                    <h2 class="cta-title">
                        Ready to Transform<br>
                        <span class="cta-title-accent">Your Business?</span>
                    </h2>

                    <p class="cta-subtitle">
                        Join forward-thinking companies that trust Kiwi4Art to build,
                        grow, and scale their digital presence with cutting-edge solutions.
                    </p>

                    <div class="cta-actions">
                        <a href="#contact" class="cta-btn-primary">
                            <i class="bi bi-rocket-takeoff-fill"></i>
                            Get Started Now
                        </a>
                        <a href="#services" class="cta-btn-secondary">
                            <i class="bi bi-grid-3x3-gap-fill"></i>
                            Explore Services
                        </a>
                    </div>
                </div>

                <div class="cta-stats" data-aos="fade-up" data-aos-delay="200">
                    <div class="cta-stat-item">
                        <span class="cta-stat-number">50+</span>
                        <span class="cta-stat-label">Projects Delivered</span>
                    </div>
                    <div class="cta-stat-divider"></div>
                    <div class="cta-stat-item">
                        <span class="cta-stat-number">3+</span>
                        <span class="cta-stat-label">Years Experience</span>
                    </div>
                    <div class="cta-stat-divider"></div>
                    <div class="cta-stat-item">
                        <span class="cta-stat-number">10+</span>
                        <span class="cta-stat-label">Happy Clients</span>
                    </div>
                    <div class="cta-stat-divider"></div>
                    <div class="cta-stat-item">
                        <span class="cta-stat-number">100%</span>
                        <span class="cta-stat-label">Satisfaction Rate</span>
                    </div>
                </div>

            </div>

        </section><!-- /Call To Action Section -->

        <!-- Portfolio Section -->
        {{-- <section id="portfolio" class="portfolio section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Portfolio</h2>
                <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="isotope-layout" data-default-filter="*" data-layout="masonry"
                    data-sort="original-order">

                    <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                        <li data-filter="*" class="filter-active">All</li>
                        <li data-filter=".filter-app">App</li>
                        <li data-filter=".filter-product">Card</li>
                        <li data-filter=".filter-branding">Web</li>
                    </ul><!-- End Portfolio Filters -->

                    <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-1.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>App 1</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-1.jpg" title="App 1"
                                    data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-2.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>Product 1</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-2.jpg" title="Product 1"
                                    data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-3.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>Branding 1</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-3.jpg" title="Branding 1"
                                    data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-4.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>App 2</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-4.jpg" title="App 2"
                                    data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-5.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>Product 2</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-5.jpg" title="Product 2"
                                    data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-6.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>Branding 2</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-6.jpg" title="Branding 2"
                                    data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-7.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>App 3</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-7.jpg" title="App 3"
                                    data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-8.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>Product 3</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-8.jpg" title="Product 3"
                                    data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                            <img src="assets/img/masonry-portfolio/masonry-portfolio-9.jpg" class="img-fluid"
                                alt="">
                            <div class="portfolio-info">
                                <h4>Branding 3</h4>
                                <p>Lorem ipsum, dolor sit</p>
                                <a href="assets/img/masonry-portfolio/masonry-portfolio-9.jpg" title="Branding 2"
                                    data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i
                                        class="bi bi-zoom-in"></i></a>
                                <a href="portfolio-details.html" title="More Details" class="details-link"><i
                                        class="bi bi-link-45deg"></i></a>
                            </div>
                        </div><!-- End Portfolio Item -->

                    </div><!-- End Portfolio Container -->

                </div>

            </div>

        </section><!-- /Portfolio Section --> --}}

        @if ($team->count() > 0)
            <section id="team" class="team section light-background">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Team</h2>
                    <p>{{ $settings->team_section_text ?? 'Meet the Kiwi4Art experts who combine creativity and technology to deliver impactful results.' }}</p>
                </div><!-- End Section Title -->

                <div class="container">
                    <div class="row gy-4 justify-content-center">
                        @foreach ($team as $item)
                            @php
                                $parts    = preg_split('/\s+/', trim($item->title));
                                $initials = strtoupper(substr($parts[0] ?? '', 0, 1));
                                if (isset($parts[1])) {
                                    $initials .= strtoupper(substr($parts[1], 0, 1));
                                }
                            @endphp
                            <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                                <div class="team-card">

                                    <div class="team-card-header">
                                        <div class="header-glow-circle top-right"></div>
                                        <div class="header-glow-circle bottom-left"></div>
                                        <div class="member-avatar-wrap">
                                            @if ($item->image_path)
                                                <div class="member-avatar has-image">
                                                    <img src="{{ asset('storage/' . $item->image_path) }}"
                                                        alt="{{ $item->title }}">
                                                </div>
                                            @else
                                                <div class="member-avatar no-image">
                                                    <span>{{ $initials }}</span>
                                                </div>
                                            @endif
                                            <div class="avatar-ring"></div>
                                        </div>
                                    </div>

                                    <div class="team-card-body">
                                        <h4>{{ $item->title }}</h4>
                                        <span class="member-role">{{ $item->sub_title }}</span>
                                        <p>{{ $item->description }}</p>
                                    </div>

                                    <div class="team-card-footer">
                                        <a href="" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                                        <a href="" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                                        <a href="" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                                        <a href="" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </section><!-- /Team Section -->
        @endif

        @if ($clients->count() > 0)
            <section id="clients" class="clients section">
                <div class="clients-inner">

                    <div class="container" data-aos="fade-up">
                        <div class="clients-header text-center">
                            <span class="clients-badge">Trusted Partners</span>
                            <h2>Our Clients</h2>
                            <p>Organizations that trust Kiwi4Art to build and grow their digital products.</p>
                            <div class="clients-stat">
                                <span class="clients-stat-number">{{ $clients->count() }}+</span>
                                <span class="clients-stat-label">Happy Clients</span>
                            </div>
                        </div>
                    </div>

                    <div class="container" data-aos="fade-up" data-aos-delay="150">
                        <div class="clients-grid">
                            @foreach ($clients as $client)
                                <div class="client-card" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 80 }}">
                                    <div class="client-card-inner">
                                        @if ($client->image_path)
                                            <div class="client-logo-wrap">
                                                <img src="{{ asset('storage/' . $client->image_path) }}"
                                                    alt="{{ $client->title ?? 'Client' }}"
                                                    class="client-logo" loading="lazy">
                                            </div>
                                        @endif
                                        @if ($client->title)
                                            <span class="client-name">{{ $client->title }}</span>
                                        @endif
                                    </div>
                                    <div class="client-card-shine"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </section><!-- /Clients Section -->
        @endif


        @if ($testimonials->count() > 0)
            <section id="testimonials" class="testimonials section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Testimonials</h2>
                    <p>{{ $settings->testimonials_section_text ?? 'Real stories from our partners about how Kiwi4Art supported their digital journey.' }}</p>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="swiper init-swiper">
                        <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img"
                                        alt="">
                                    <h3>Saul Goodman</h3>
                                    <h4>Ceo &amp; Founder</h4>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span>Proin iaculis purus consequat sem cure digni ssim donec porttitora entum
                                            suscipit rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et.
                                            Maecen aliquam, risus at semper.</span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div><!-- End testimonial item -->

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img"
                                        alt="">
                                    <h3>Sara Wilsson</h3>
                                    <h4>Designer</h4>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span>Export tempor illum tamen malis malis eram quae irure esse labore quem
                                            cillum
                                            quid cillum eram malis quorum velit fore eram velit sunt aliqua noster
                                            fugiat
                                            irure amet legam anim culpa.</span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div><!-- End testimonial item -->

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img"
                                        alt="">
                                    <h3>Jena Karlis</h3>
                                    <h4>Store Owner</h4>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span>Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla
                                            quem veniam duis minim tempor labore quem eram duis noster aute amet eram
                                            fore
                                            quis sint minim.</span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div><!-- End testimonial item -->

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img"
                                        alt="">
                                    <h3>Matt Brandon</h3>
                                    <h4>Freelancer</h4>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span>Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export
                                            minim
                                            fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit
                                            fore
                                            quem dolore labore illum veniam.</span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div><!-- End testimonial item -->

                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img"
                                        alt="">
                                    <h3>John Larson</h3>
                                    <h4>Entrepreneur</h4>
                                    <div class="stars">
                                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i>
                                    </div>
                                    <p>
                                        <i class="bi bi-quote quote-icon-left"></i>
                                        <span>Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam
                                            tempor
                                            noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat
                                            legam
                                            esse veniam culpa fore nisi cillum quid.</span>
                                        <i class="bi bi-quote quote-icon-right"></i>
                                    </p>
                                </div>
                            </div><!-- End testimonial item -->

                        </div>
                        <div class="swiper-pagination"></div>
                    </div>

                </div>

            </section><!-- /Testimonials Section -->
        @endif


        @if ($questions->count() > 0)
            <section id="faq-2" class="faq-2 section light-background">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Frequently Asked Questions</h2>
                    <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit
                        sint
                        consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea.
                        Quia
                        fugiat sit in iste officiis commodi quidem hic quas.</p>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row justify-content-center">

                        <div class="col-lg-10">

                            <div class="faq-container">
                                @foreach ($questions as $question)
                                    <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="200">
                                        <i class="faq-icon bi bi-question-circle"></i>
                                        <h3>{{ $question->title }}</h3>
                                        <div class="faq-content">
                                            <p>{{ $question->description }}</p>
                                        </div>
                                        <i class="faq-toggle bi bi-chevron-right"></i>
                                    </div><!-- End Faq item-->
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </section>
        @endif


        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
                <p>{{ $settings->contact_section_text ?? 'Let us know what you need and we will get back to you with the best way forward.' }}</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-5">

                        <div class="info-wrap">
                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                                <i class="bi bi-geo-alt flex-shrink-0"></i>
                                <div>
                                    <h3>Address</h3>
                                    <p>{{ $settings->address }}</p>
                                </div>
                            </div><!-- End Info Item -->

                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                                <i class="bi bi-telephone flex-shrink-0"></i>
                                <div>
                                    <h3>Call Us</h3>
                                    <p>{{ $settings->phone_number }}</p>
                                </div>
                            </div><!-- End Info Item -->

                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                                <i class="bi bi-envelope flex-shrink-0"></i>
                                <div>
                                    <h3>Email Us</h3>
                                    <p>{{ $settings->email }}</p>
                                </div>
                            </div><!-- End Info Item -->

                            <iframe src="{{ $settings->google_map_url }}" frameborder="0"
                                style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <form action="{{ route('contact.store') }}" method="post" class="php-email-form"
                            data-aos="fade-up" data-aos-delay="200">
                            @csrf
                            <div class="row gy-4">
                                @if (session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <div class="col-md-6">
                                    <label for="name-field" class="pb-2">Your Name</label>
                                    <input type="text" name="name" id="name-field" class="form-control"
                                        required="">
                                </div>

                                <div class="col-md-6">
                                    <label for="email-field" class="pb-2">Your Email</label>
                                    <input type="email" class="form-control" name="email" id="email-field"
                                        required="">
                                </div>
                                <div class="col-md-12">
                                    <label for="phone_number" class="pb-2">Phone Number</label>
                                    <input type="text" class="form-control" name="phone_number"
                                        id="phone_number-field" required="">
                                </div>
                                <div class="col-md-12">
                                    <label for="subject-field" class="pb-2">Subject</label>
                                    <input type="text" class="form-control" name="subject" id="subject-field"
                                        required="">
                                </div>

                                <div class="col-md-12">
                                    <label for="message-field" class="pb-2">Message</label>
                                    <textarea class="form-control" name="message" rows="10" id="message-field" required=""></textarea>
                                </div>

                                <div class="col-md-12 text-center">
                                    <div class="loading">Loading</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Your message has been sent. Thank you!</div>

                                    <button type="submit">
                                        <i class="bi bi-send-fill"></i> Send Message
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div><!-- End Contact Form -->

                </div>

            </div>

        </section><!-- /Contact Section -->

    </main>

    <footer id="footer" class="footer">

        <div class="footer-newsletter">
            <div class="footer-newsletter-bg"></div>
            <div class="container" id="newsletter">
                <div class="row justify-content-center">
                    <div class="col-lg-7 text-center">
                        <div class="newsletter-icon">
                            <i class="bi bi-envelope-paper-fill"></i>
                        </div>
                        <h4>Stay in the Loop</h4>
                        <p>Get the latest updates, insights, and innovations from Kiwi4Art — delivered straight to your inbox.</p>

                        @if (session('error'))
                            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                        @endif
                        @if (session('success_subscriber'))
                            <div class="alert alert-success mt-3">{{ session('success_subscriber') }}</div>
                        @endif

                        <form action="{{ route('subscribers.store') }}" method="post" class="php-email-form">
                            @csrf
                            <div class="newsletter-form">
                                <i class="bi bi-envelope newsletter-input-icon"></i>
                                <input type="email" name="email" placeholder="Enter your email address">
                                <input type="submit" value="Subscribe">
                            </div>
                            <div class="loading">Loading</div>
                            <div class="error-message"></div>
                            <div class="sent-message">Your subscription request has been sent. Thank you!</div>
                        </form>

                        <p class="newsletter-note">
                            <i class="bi bi-shield-check"></i> We respect your privacy. Unsubscribe anytime.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="index.html" class="d-flex align-items-center">
                        <span class="sitename">Kiwi4art</span>
                    </a>
                    <div class="footer-contact pt-3">
                        {{-- <p>A108 Adam Street</p> --}}
                        <p>{{ $settings->address }}</p>
                        <p class="mt-3"><strong>Phone:</strong> <span>{{ $settings->phone_number }}</span></p>
                        <p><strong>Email:</strong> <span>{{ $settings->email }}</span></p>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i> <a href="#hero">Home</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#about">About us</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#services">Services</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Terms of service</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Our Services</h4>
                    <ul>
                        @foreach ($services as $service)
                            <li><i class="bi bi-chevron-right"></i> <a href="#services">{{ $service->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12">
                    <h4>Follow Us</h4>
                    <p>Stay updated with our latest news and innovations.

                    </p>
                    <div class="social-links d-flex">
                        @if ($settings->x_url)
                            <a href="{{ $settings->x_url }}"><i class="bi bi-twitter-x"></i></a>
                        @endif
                        @if ($settings->facebook_url)
                            <a href="{{ $settings->facebook_url }}"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if ($settings->instagram_url)
                            <a href="{{ $settings->instagram_url }}"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if ($settings->linkedin_url)
                            <a href="{{ $settings->linkedin_url }}"><i class="bi bi-linkedin"></i></a>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">Kiwi4art</strong> <span>All Rights
                    Reserved</span>
            </p>
            <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you've purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                {{-- Designed by <a href="https://bootstrapmade.com/">Kiwi4art</a> --}}
                Designed by <a href="#">Kiwi4art</a>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>
    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetassets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

    <!-- Vanta.js Background (Net effect) -->
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"
        integrity="sha512-8Y9qsut0kJjbf2UQ0uOhEXhaVx2Hzkwmo7aX6ixkmKuuNHYsYvwdivgLPgAvFp8Z64KbjDg7sWXBJgp7wa9u0w=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanta/0.5.24/vanta.net.min.js"
        integrity="sha512-ZIuVaoPMdOwBvIG7Vx9EWtwrZC5uMFF4U7x4Pkzr2F+5lwonlUz9tV8OZ9v3nh5XkFlpJ+JmO1V6wgZ5O0OwbQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r121/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.net.min.js"></script>
{{-- <script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.VANTA && window.VANTA.NET) {
                window.VANTA.NET({
                    el: "#hero",
                    mouseControls: true,
                    touchControls: true,
                    gyroControls: false,
                    minHeight: 200.00,
                    minWidth: 200.00,
                    scale: 1.00,
                    scaleMobile: 1.00,
                    color: 0x7bdc4b, // Kiwi green accent
                    backgroundColor: 0x050b1f, // Dark navy background
                    points: 8.00,
                    maxDistance: 25.00,
                    spacing: 18.00
                });
            }
        });
    </script>

    <!-- Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
