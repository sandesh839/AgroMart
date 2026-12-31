<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>AgroMart — Fresh Farm Products & Agricultural Supplies</title>
    <meta name="description" content="Shop fresh farm products, agricultural supplies, and quality goods for better farming and everyday living." />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Stylesheets -->
    <link rel="stylesheet" type="text/css" href="{{ asset('front-assets/css/slick.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('front-assets/css/slick-theme.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('front-assets/css/ion.rangeSlider.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('front-assets/css/style.css') }}" />

    <!-- Google Fonts & Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --am-dark: #14532d;       /* Deep Agro Green */
            --am-dark-light: #166534; /* Forest Nav Green */
            --am-primary: #16a34a;    /* Fresh Leaf Green */
            --am-accent: #ea580c;     /* Harvest Orange */
            --am-text: #334155;       /* Slate 700 */
            --am-light: #f8fafc;      /* Background Light */
            --am-border: #e2e8f0;     /* Soft Border */
        }

        body {
            color: var(--am-text);
            background-color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        /* Top Announcement Bar */
        .shop-announcement {
            background: var(--am-dark);
            color: #dcfce7;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.04em;
        }
        .shop-announcement .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 38px;
        }
        .shop-announcement a {
            color: #fdba74;
            text-decoration: none;
            font-weight: 600;
        }

        /* Main Header */
        .shop-header {
            background: #ffffff;
            border-bottom: 1px solid var(--am-border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .shop-header-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 16px 0;
        }

        /* AgroMart Brand Logo */
        .shop-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none !important;
        }
        .shop-brand-mark {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--am-primary), #15803d);
            color: #ffffff;
            font-weight: 800;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);
        }
        .shop-brand-name {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--am-dark);
            letter-spacing: -0.02em;
            line-height: 1;
        }
        .shop-brand-name span {
            color: var(--am-accent);
        }

        /* Search Bar */
        .shop-search {
            flex: 1;
            max-width: 580px;
            position: relative;
        }
        .shop-search input {
            height: 46px;
            width: 100%;
            border: 1px solid var(--am-border);
            border-radius: 8px;
            background: var(--am-light);
            padding: 0 50px 0 16px;
            color: var(--am-dark);
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }
        .shop-search input:focus {
            border-color: var(--am-primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
            outline: 0;
        }
        .shop-search button {
            position: absolute;
            right: 4px;
            top: 4px;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 6px;
            background: var(--am-primary);
            color: #ffffff;
            transition: background 0.2s ease;
        }
        .shop-search button:hover {
            background: #15803d;
        }

        /* Action Buttons (Account & Cart) */
        .shop-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .shop-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--am-dark);
            text-decoration: none !important;
            font-size: 0.85rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }
        .shop-action i {
            color: var(--am-primary);
            font-size: 1.15rem;
        }
        .shop-action:hover {
            color: var(--am-accent);
        }

        /* Navigation Bar */
        .shop-nav {
            background: var(--am-dark-light);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .shop-nav-inner {
            display: flex;
            align-items: center;
            min-height: 48px;
        }
        .shop-nav .nav-link, .shop-nav .dropdown-toggle {
            color: #f0fdf4 !important;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            padding: 12px 18px;
            border: 0;
            background: transparent;
            transition: color 0.2s ease;
        }
        .shop-nav .nav-link:hover, .shop-nav .dropdown-toggle:hover {
            color: #fdba74 !important;
        }
        .shop-nav .dropdown-menu {
            border: 1px solid var(--am-border);
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 8px 0;
        }
        .shop-nav .dropdown-item {
            padding: 8px 20px;
            color: var(--am-dark);
            font-size: 0.82rem;
            font-weight: 500;
        }
        .shop-nav .dropdown-item:hover {
            background: #f0fdf4;
            color: var(--am-primary);
        }
        .shop-menu-button {
            display: none;
            border: 0;
            background: transparent;
            color: #ffffff;
            font-size: 1.25rem;
        }

        /* Footer */
        .shop-footer {
            margin-top: 80px;
            background: #0f291e;
            color: #bbf7d0;
        }
        .shop-footer-main {
            padding: 60px 0 40px;
        }
        .shop-footer-brand {
            color: #ffffff;
            font-size: 1.4rem;
            font-weight: 800;
        }
        .shop-footer-brand span {
            color: var(--am-accent);
        }
        .shop-footer p {
            color: #a7f3d0;
            font-size: 0.85rem;
            line-height: 1.8;
        }
        .shop-footer h3 {
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .shop-footer ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .shop-footer li {
            margin-bottom: 10px;
        }
        .shop-footer li a {
            color: #a7f3d0;
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .shop-footer li a:hover {
            color: #ffffff;
        }
        .shop-footer-social {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .shop-footer-social a {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            color: #ffffff;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .shop-footer-social a:hover {
            background: var(--am-accent);
            border-color: var(--am-accent);
        }
        .shop-footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px 0;
            color: #86efac;
            font-size: 0.78rem;
        }

        /* Mobile Responsive adjustments */
        @media (max-width: 991px) {
            .shop-announcement .container { justify-content: center; }
            .shop-announcement span:last-child { display: none; }
            .shop-header-main { padding: 12px 0; flex-wrap: wrap; gap: 12px; }
            .shop-search { order: 3; flex-basis: 100%; max-width: none; }
            .shop-actions { margin-left: auto; }
            .shop-nav-inner { justify-content: space-between; }
            .shop-menu-button { display: block; }
            .shop-nav .navbar-collapse { width: 100%; }
        }
    </style>

    <link rel="shortcut icon" type="image/x-icon" href="#" />
</head>
<body>

<!-- Announcement Bar -->
<div class="shop-announcement">
    @php
        $contactPage = staticPages()->firstWhere('slug', 'contact-us');
    @endphp
    <div class="container">
        <span><i class="fas fa-seedling me-1"></i> Fresh Farm Produce & Reliable Agro Delivery Across Nepal</span>
        @if($contactPage)
            <span>Questions? <a href="{{ route('front.page', $contactPage->slug) }}">{{ $contactPage->name }}</a></span>
        @endif
    </div>
</div>

<!-- Main Header -->
<header class="shop-header">
    <div class="container">
        <div class="shop-header-main">
            <!-- Brand Logo -->
            <a href="{{ route('front.home') }}" class="shop-brand">
                <span class="shop-brand-mark"><i class="fas fa-shopping-basket"></i></span>
                <span class="shop-brand-name">Agro<span>Mart</span></span>
            </a>

            <!-- Search Form -->
            <form action="{{ route('front.shop') }}" method="GET" class="shop-search">
                <input value="{{ Request::get('search') }}" type="search" placeholder="Search fresh vegetables, seeds, fertilizers, grains..." name="search" aria-label="Search farm products">
                <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
            </form>

            <!-- User & Cart Actions -->
            <div class="shop-actions">
                @if(Auth::check())
                    <a href="{{ route('account.profile') }}" class="shop-action"><i class="far fa-user"></i><span>Account</span></a>
                    <a href="{{ route('account.logout') }}" class="shop-action"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
                @else
                    <a href="{{ route('account.login') }}" class="shop-action"><i class="far fa-user"></i><span>Sign In</span></a>
                @endif
                <a href="{{ route('front.cart') }}" class="shop-action" aria-label="Shopping cart">
                    <i class="fas fa-cart-shopping"></i><span>Cart</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="shop-nav" id="navbar">
        <div class="container shop-nav-inner">
            <button class="shop-menu-button" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{ route('front.home') }}">Home</a></li>
                    @if (getCategories()->isNotEmpty())
                        @foreach (getCategories() as $category)
                            <li class="nav-item dropdown">
                                <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">{{ $category->name }}</button>
                                @if($category->sub_category->isNotEmpty())
                                    <ul class="dropdown-menu">
                                        @foreach ($category->sub_category as $sub_category)
                                            <li><a class="dropdown-item" href="{{ route('front.shop', [$category->slug, $sub_category->slug]) }}">{{ $sub_category->name }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- Dynamic Content Area -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="shop-footer">
    <div class="container shop-footer-main">
        <div class="row">
            <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                <div class="shop-footer-brand">Agro<span>Mart</span></div>
                <p class="mt-3 mb-0">Connecting local farmers and kitchens across Nepal with fresh produce, organic staples, and quality agricultural essentials.</p>
                <div class="shop-footer-social">
                    <a href="https://www.instagram.com/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://github.com/" aria-label="GitHub"><i class="fab fa-github"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-6">
                <h3>Explore Store</h3>
                <ul>
                    <li><a href="{{ route('front.home') }}">Home</a></li>
                    <li><a href="{{ route('front.shop') }}">All Products</a></li>
                    <li><a href="{{ route('front.cart') }}">Shopping Cart</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-3 col-6">
                <h3>Customer Support</h3>
                <ul>
                    @if(staticPages()->isNotEmpty())
                        @foreach (staticPages() as $page)
                            <li><a href="{{ route('front.page', $page->slug) }}">{{ $page->name }}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="shop-footer-bottom">
        <div class="container d-flex justify-content-between align-items-center">
            <span>© {{ date('Y') }} AgroMart. All rights reserved.</span>
            <span>Fresh from farm to table across Nepal.</span>
        </div>
    </div>
</footer>

<!-- Wishlist Toast Notification -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="wishlistToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center">
                <i class="fas fa-heart me-2"></i>
                <span id="toastMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('front-assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('front-assets/js/bootstrap.bundle.5.1.3.min.js') }}"></script>
<script src="{{ asset('front-assets/js/instantpages.5.1.0.min.js') }}"></script>
<script src="{{ asset('front-assets/js/lazyload.17.6.0.min.js') }}"></script>
<script src="{{ asset('front-assets/js/slick.min.js') }}"></script>
<script src="{{ asset('front-assets/js/custom.js') }}"></script>
<script src="{{ asset('front-assets/js/ion.rangeSlider.min.js') }}"></script>

<script>
    // CSRF Token Setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Add to Cart Function
    function addToCart(id) {
        $.ajax({
            url: "{{ route('front.addToCart') }}",
            method: "POST",
            dataType: "json",
            data: {
                product_id: id,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.status === 'true') {
                    window.location.href = "{{ route('front.cart') }}";
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Something went wrong. Please try again.');
            }
        });
    }

    // Add to Wishlist Function
    function addToWishlist(id) {
        $.ajax({
            url: "{{ route('front.addToWishlist') }}",
            method: "POST",
            dataType: "json",
            data: {
                id: id,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.status === true) {
                    $('#toastMessage').text(response.message);
                    var toastEl = document.getElementById('wishlistToast');
                    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                    toast.show();
                } else {
                    window.location.href = "{{ route('account.login') }}";
                }
            },
            error: function() {
                alert('Something went wrong. Please try again.');
            }
        });
    }
</script>

@yield('customJs')
</body>
</html>
