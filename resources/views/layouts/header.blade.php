@php
    $navCategories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->get();
    $cartCount = 0;
    $cart = \App\Models\Cart::where('session_id', session()->getId())->first();
    if($cart && $cart->items) {
        $cartCount = $cart->items->sum('quantity');
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
    <title>FAM Fashion Hub</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/magnific-popup/magnific-popup.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/animate/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/lightgallery/dist/css/lightgallery.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/lightgallery/dist/css/lg-thumbnail.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/lightgallery/dist/css/lg-zoom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link class="skin" type="text/css" rel="stylesheet" href="{{ asset('css/skin/skin-1.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">

    <style>
        /* ===== RESET ===== */
        .sticky-header { position: relative !important; top: auto !important; }
        .offcanvas { z-index: 9999 !important; }
        .offcanvas-backdrop { z-index: 9998 !important; }
        .shop-card img { width: 100%; height: 250px; object-fit: cover; }

        /* ===== TOP BAR — ALL IN ONE LINE ===== */
        .fam-topbar { background: #f4e492; width: 100%; }
        .fam-topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            height: 72px;
            padding: 0 24px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .fam-logo img { height: 66px; width: auto; display: block; }

        .fam-search { flex: 1; max-width: 520px; }
        .fam-search form {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 10px;
            border: 1.5px solid #ddd;
            overflow: hidden;
        }
        .fam-search input {
            border: none; outline: none;
            padding: 10px 16px; font-size: 14px;
            flex: 1; background: transparent;
        }
        .fam-search button {
            background: none; border: none;
            padding: 10px 14px; cursor: pointer;
            font-size: 17px; color: #555;
        }
        .fam-search button:hover { color: #111; }

        /* ===== VOICE SEARCH BUTTON ===== */
        .fam-voice-btn {
            background: none !important;
            border: none !important;
            border-left: 1px solid #eee !important;
            padding: 10px 12px !important;
            cursor: pointer;
            font-size: 17px;
            color: #555;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
            flex-shrink: 0;
        }
        .fam-voice-btn:hover { color: #111 !important; }
        .fam-voice-btn.listening {
            color: #e53e3e !important;
            animation: pulse-mic 1s infinite;
        }
        @keyframes pulse-mic {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* ===== VOICE TOAST NOTIFICATION ===== */
        #voiceToast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: #111;
            color: #fff;
            padding: 10px 22px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 99999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s, transform 0.25s;
            white-space: nowrap;
        }
        #voiceToast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        #voiceToast .toast-dot {
            width: 9px; height: 9px;
            border-radius: 50%;
            background: #e53e3e;
            flex-shrink: 0;
            animation: pulse-mic 1s infinite;
        }

        /* ===== USER DROPDOWN ===== */
        .fam-topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-shrink: 0;
        }

        .fam-phone {
            display: flex; align-items: center; gap: 8px;
            white-space: nowrap;
        }
        .fam-phone .ph-label { font-size: 11px; color: #555; display: block; line-height: 1.2; }
        .fam-phone .ph-num { font-size: 13px; font-weight: 700; color: #111; display: block; line-height: 1.2; }

        .fam-user { position: relative; }

        .fam-user-btn {
            display: flex; align-items: center; gap: 7px;
            padding: 8px 14px;
            background: #fff;
            border: 1.5px solid #ccc;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px; font-weight: 600; color: #111;
            transition: all 0.2s;
            white-space: nowrap;
            font-family: inherit;
        }
        .fam-user-btn:hover { border-color: #111; }
        .fam-user-btn .fa-chevron-down { font-size: 10px; color: #777; transition: transform 0.2s; }
        .fam-user.open .fam-user-btn .fa-chevron-down { transform: rotate(180deg); }

        .fam-user-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 215px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
            border: 1px solid #eee;
            z-index: 99999;
            display: none;
            overflow: hidden;
        }
        .fam-user.open .fam-user-dropdown { display: block; }

        .fam-drop-header {
            padding: 14px 16px 12px;
            background: #fafafa;
            border-bottom: 1px solid #eee;
        }
        .fam-drop-header .dh-name { font-weight: 700; font-size: 14px; color: #111; }
        .fam-drop-header .dh-email { font-size: 12px; color: #888; margin-top: 1px; }
        .fam-role-badge {
            display: inline-block; margin-top: 5px;
            padding: 2px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600; color: #fff;
        }
        .fam-role-badge.admin { background: #7c3aed; }
        .fam-role-badge.vendor { background: #ea7b1a; }
        .fam-role-badge.customer { background: #16a34a; }

        .fam-drop-item {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 16px;
            font-size: 14px; color: #222;
            text-decoration: none;
            transition: background 0.15s;
            width: 100%; background: none;
            border: none; cursor: pointer;
            text-align: left; font-family: inherit;
        }
        .fam-drop-item:hover { background: #f5f5f5; color: #111; text-decoration: none; }
        .fam-drop-item i { width: 17px; font-size: 13px; color: #666; flex-shrink: 0; }
        .fam-drop-item.danger { color: #dc2626; }
        .fam-drop-item.danger i { color: #dc2626; }
        .fam-drop-item.danger:hover { background: #fff5f5; }

        .fam-drop-divider { height: 1px; background: #eee; margin: 3px 0; }

        /* Guest buttons */
        .fam-auth-btns { display: flex; gap: 8px; align-items: center; }
        .fam-btn-login {
            padding: 8px 18px; border-radius: 8px;
            font-size: 14px; font-weight: 600;
            background: #111; color: #fff; border: none;
            text-decoration: none; cursor: pointer;
            transition: background 0.2s;
        }
        .fam-btn-login:hover { background: #333; color: #fff; }
        .fam-btn-register {
            padding: 8px 16px; border-radius: 8px;
            font-size: 14px; font-weight: 500;
            background: transparent; color: #111;
            border: 1.5px solid #bbb;
            text-decoration: none; transition: border-color 0.2s;
        }
        .fam-btn-register:hover { border-color: #111; color: #111; }

        /* ===== NAVBAR ===== */
        .navbar-nav .nav-link { font-weight: 500; padding: 0.5rem 1rem; transition: all 0.3s; }
        .navbar-nav .nav-link:hover { opacity: 0.7; }
        .mega-menu { border: none !important; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border-radius: 12px; }
        .mega-menu a:hover { padding-left: 5px; opacity: 0.7; }
        .category-btn { background: transparent; border: 1px solid #e0e0e0; border-radius: 8px; padding: 8px 16px; transition: all 0.3s; }
        .category-btn:hover { border-color: #000; }
        .category-menu-items { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border-radius: 12px; }
    </style>
</head>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>
<div class="page-wraper">
    <div id="loading-area" class="preloader-wrapper-2">
        <div class="loader"></div>
    </div>

    <header class="site-header mo-left header style-2">

        {{-- ===== TOP BAR (SINGLE LINE) ===== --}}
        <div class="fam-topbar">
            <div class="fam-topbar-inner">

                {{-- Logo --}}
                <div class="fam-logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo1.png') }}" alt="FAM Fashion Hub" style="height: 90px; width: auto;">
                    </a>
                </div>

                {{-- Search with Voice --}}
                <div class="fam-search">
                    <form action="{{ route('products.search') }}" method="GET" id="searchForm">
                        <input type="text" name="q" id="searchInput"
                               placeholder="Search for products..."
                               value="{{ request('q') }}">

                        {{-- Voice Search Button --}}
                        <button type="button"
                                id="voiceSearchBtn"
                                class="fam-voice-btn"
                                title="Search by voice">
                            <i class="fas fa-microphone" id="voiceIcon"></i>
                        </button>

                        {{-- Submit --}}
                        <button type="submit">
                            <i class="iconly-Light-Search"></i>
                        </button>
                    </form>
                </div>

                {{-- Right: Phone + User --}}
                <div class="fam-topbar-right">

                    {{-- Phone --}}
                    <div class="fam-phone d-none d-lg-flex">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="22" height="22" style="flex-shrink:0">
                            <path style="fill:#3cc" d="M489.343 210.251c-4.827-105.317-92.01-189.513-198.498-189.513h-69.689c-106.488 0-193.67 84.197-198.498 189.513C9.495 214.747 0 227.228 0 241.894v78.61c0 18.436 15 33.436 33.437 33.436h60.996c6.075 0 11-4.925 11-11V219.458c0-6.075-4.925-11-11-11H44.789c5.699-92.338 82.618-165.72 176.366-165.72h69.689c93.749 0 170.667 73.381 176.366 165.72h-49.644c-6.075 0-11 4.925-11 11V342.94c0 6.075 4.925 11 11 11h60.996c18.436 0 33.436-15 33.436-33.436v-78.61c.002-14.666-9.493-27.147-22.655-31.643z"/>
                        </svg>
                        <div>
                            <span class="ph-label">24/7 SUPPORT</span>
                            <span class="ph-num">+92 3023444571</span>
                        </div>
                    </div>

                    {{-- USER DROPDOWN --}}
                    @auth
                    <div class="fam-user" id="famUserMenu">

                        <button class="fam-user-btn" type="button" onclick="toggleFamMenu(event)">
                            <i class="fas fa-user-circle" style="font-size:16px;"></i>
                            {{ auth()->user()->name }}
                            <i class="fas fa-chevron-down"></i>
                        </button>

                        <div class="fam-user-dropdown">

                            {{-- Header --}}
                            <div class="fam-drop-header">
                                <div class="dh-name">{{ auth()->user()->name }}</div>
                                <div class="dh-email">{{ auth()->user()->email }}</div>
                                @if(auth()->user()->role === 'admin')
                                    <span class="fam-role-badge admin">&#9679; Admin</span>
                                @elseif(auth()->user()->role === 'vendor')
                                    <span class="fam-role-badge vendor">&#9679; Vendor</span>
                                @else
                                    <span class="fam-role-badge customer">&#9679; Customer</span>
                                @endif
                            </div>

                            {{-- Panel Link --}}
                            @if(auth()->user()->role === 'admin')
                            <a class="fam-drop-item" href="{{ url('/admin/dashboard') }}">
                                <i class="fas fa-shield-alt"></i> Admin Panel
                            </a>
                            <div class="fam-drop-divider"></div>
                            @elseif(auth()->user()->role === 'vendor')
                            <a class="fam-drop-item" href="{{ url('/vendor/dashboard') }}">
                                <i class="fas fa-store"></i> Vendor Panel
                            </a>
                            <div class="fam-drop-divider"></div>
                            @endif

                            <a class="fam-drop-item" href="{{ url('/profile') }}">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a class="fam-drop-item" href="{{ url('/orders/history') }}">
                                <i class="fas fa-box"></i> My Orders
                            </a>
                            <a class="fam-drop-item" href="{{ url('/wishlist') }}">
                                <i class="fas fa-heart"></i> My Wishlist
                            </a>

                            <div class="fam-drop-divider"></div>

                            {{-- LOGOUT --}}
                            <form action="{{ url('/logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="fam-drop-item danger">
                                    <i class="fas fa-sign-out-alt"></i> Logout &amp; Switch Account
                                </button>
                            </form>

                        </div>
                    </div>
                    @else
                    {{-- Guest --}}
                    <div class="fam-auth-btns">
                        <a href="{{ url('/login') }}" class="fam-btn-login">Login</a>
                        <a href="{{ url('/register') }}" class="fam-btn-register">Register</a>
                    </div>
                    @endauth

                </div>
            </div>
        </div>
        {{-- ===== END TOP BAR ===== --}}

        {{-- MAIN NAVBAR --}}
        <div class="main-bar-wraper navbar-expand-lg">
            <div class="main-bar clearfix">
                <div class="container clearfix d-lg-flex d-block">

                    <div class="logo-header logo-dark" style="width:140px;height:auto;">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('images/logo1.png') }}" alt="FAM">
                        </a>
                    </div>

                    <button class="navbar-toggler collapsed navicon" type="button"
                        data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
                        <span></span><span></span><span></span>
                    </button>

                    <div class="header-nav w3menu navbar-collapse collapse justify-content-start" id="navbarNavDropdown">

                        <div class="logo-header">
                            <a href="{{ url('/') }}"><img src="{{ asset('images/logo.svg') }}" alt=""></a>
                        </div>

                        {{-- Browse Categories --}}
                        <div class="browse-category-menu">
                            <a href="javascript:void(0);" class="category-btn">
                                <div class="category-menu me-3">
                                    <span></span><span></span><span></span>
                                </div>
                                <span class="category-btn-title">Browse Categories</span>
                                <span class="toggle-arrow ms-auto">
                                    <i class="icon feather icon-chevron-down"></i>
                                </span>
                            </a>
                            <div class="category-menu-items" style="display:none;">
                                <ul class="nav navbar-nav">
                                    @forelse($navCategories as $cat)
                                    <li class="cate-drop">
                                        <a href="{{ route('category.filter', $cat->slug) }}">
                                            <i class="icon feather icon-arrow-right"></i>
                                            <span>{{ $cat->name }}</span>
                                        </a>
                                    </li>
                                    @empty
                                    <li>
                                        <a href="{{ route('products.index') }}">
                                            <i class="icon feather icon-arrow-right"></i>
                                            <span>All Products</span>
                                        </a>
                                    </li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        {{-- Nav Links --}}
                        <ul class="nav navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/shop-standard') }}">Brands</a>
                            </li>
                            <li class="nav-item has-mega-menu sub-menu-down" style="position:relative;">
                                <a class="nav-link" href="javascript:void(0)" style="display:flex;align-items:center;gap:5px;">
                                    Pages <i class="fas fa-chevron-down" style="font-size:10px;"></i>
                                </a>
                                <div class="mega-menu shop-menu p-3" style="min-width:220px;">
                                    <ul class="list-unstyled m-0">
                                        <li><a href="{{ url('/about-us') }}" class="d-block py-2 px-3 text-decoration-none">About Us</a></li>
                                        <li><a href="{{ url('/faqs') }}" class="d-block py-2 px-3 text-decoration-none">FAQs</a></li>
                                        <li><a href="{{ url('/our-team') }}" class="d-block py-2 px-3 text-decoration-none">Our Team</a></li>
                                        <li><hr class="my-1"></li>
                                        <li><a href="{{ url('/contact') }}" class="d-block py-2 px-3 text-decoration-none">Contact Us</a></li>
                                    </ul>
                                </div>
                            </li>
                        </ul>

                        {{-- Icons --}}
                        <div class="extra-nav">
                            <div class="extra-cell">
                                <ul class="header-right">
                                    {{-- Mobile login --}}
                                    <li class="nav-item d-lg-none">
                                        @auth
                                        <a class="nav-link" href="{{ url('/profile') }}">
                                            <i class="fas fa-user me-1"></i>{{ auth()->user()->name }}
                                        </a>
                                        <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="nav-link btn btn-link p-0" style="text-decoration:none;color:#dc2626;">
                                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                                            </button>
                                        </form>
                                        @else
                                        <a class="nav-link" href="{{ url('/login') }}">Login</a>
                                        <a class="nav-link" href="{{ url('/register') }}">Register</a>
                                        @endauth
                                    </li>
                                    <li class="nav-item search-link">
                                        <a class="nav-link" href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop">
                                            <i class="iconly-Light-Search"></i>
                                        </a>
                                    </li>
                                    <li class="nav-item wishlist-link">
                                        <a class="nav-link" href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" onclick="showWishlistTab()">
                                            <i class="iconly-Light-Heart2"></i>
                                        </a>
                                    </li>
                                    <li class="nav-item cart-link">
                                        <a href="javascript:void(0);" class="nav-link cart-btn" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" onclick="showCartTab()">
                                            <i class="iconly-Broken-Buy"></i>
                                            <span class="badge badge-circle">{{ $cartCount > 0 ? $cartCount : 0 }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Search Offcanvas --}}
        <div class="dz-search-area dz-offcanvas offcanvas offcanvas-top" tabindex="-1" id="offcanvasTop">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas">&times;</button>
            <div class="container">
                <form class="header-item-search" action="{{ route('products.search') }}" method="GET">
                    <div class="input-group search-input">
                        <select name="category" class="default-select">
                            <option value="">All Categories</option>
                            @foreach($navCategories as $cat)
                            <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <input type="search" name="q" class="form-control" placeholder="Search Product">
                        <button class="btn" type="submit"><i class="iconly-Light-Search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Cart/Wishlist Offcanvas --}}
        <div class="offcanvas dz-offcanvas offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas">&times;</button>
            <div class="offcanvas-body">
                <div class="product-description">
                    <div class="dz-tabs">
                        <ul class="nav nav-tabs center" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="shopping-cart-tab" data-bs-toggle="tab"
                                    data-bs-target="#shopping-cart-pane" type="button" role="tab">Shopping Cart</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="wishlist-tab" data-bs-toggle="tab"
                                    data-bs-target="#wishlist-pane" type="button" role="tab">Wishlist</button>
                            </li>
                        </ul>
                        <div class="tab-content pt-4" id="dz-shopcart-sidebar">
                            <div class="tab-pane fade show active" id="shopping-cart-pane" role="tabpanel">
                                <p class="text-center py-4">
                                    <a href="{{ route('cart.index') }}" class="btn btn-secondary btn-block">View Cart</a>
                                </p>
                            </div>
                            <div class="tab-pane fade" id="wishlist-pane" role="tabpanel">
                                <p class="text-center py-4">
                                    <a href="{{ route('wishlist.index') }}" class="btn btn-secondary btn-block">View Wishlist</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter Sidebar --}}
        <div class="offcanvas dz-offcanvas offcanvas offcanvas-end" tabindex="-1" id="offcanvasLeft">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas">&times;</button>
            <div class="offcanvas-body">
                <div class="product-description">
                    <div class="widget">
                        <h6 class="widget-title">Categories</h6>
                        <ul class="list-unstyled">
                            @foreach($navCategories as $cat)
                            <li class="cat-item">
                                <a href="{{ route('category.filter', $cat->slug) }}">{{ $cat->name }}</a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </header>

    {{-- ===== VOICE TOAST ===== --}}
    <div id="voiceToast">
        <span class="toast-dot"></span>
        <span id="voiceToastText">Listening…</span>
    </div>

    <script>
        // ===== USER MENU =====
        function toggleFamMenu(e) {
            e.stopPropagation();
            document.getElementById('famUserMenu').classList.toggle('open');
        }
        document.addEventListener('click', function(e) {
            var m = document.getElementById('famUserMenu');
            if (m && !m.contains(e.target)) m.classList.remove('open');
        });

        // ===== TABS =====
        function showCartTab() {
            setTimeout(function() {
                var t = document.getElementById('shopping-cart-tab');
                if (t) new bootstrap.Tab(t).show();
            }, 100);
        }
        function showWishlistTab() {
            setTimeout(function() {
                var t = document.getElementById('wishlist-tab');
                if (t) new bootstrap.Tab(t).show();
            }, 100);
        }

        // ===== VOICE SEARCH =====
        (function () {
            var btn       = document.getElementById('voiceSearchBtn');
            var icon      = document.getElementById('voiceIcon');
            var input     = document.getElementById('searchInput');
            var form      = document.getElementById('searchForm');
            var toast     = document.getElementById('voiceToast');
            var toastText = document.getElementById('voiceToastText');

            if (!btn) return;

            var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

            // Hide mic button if browser doesn't support it
            if (!SpeechRecognition) {
                btn.style.display = 'none';
                return;
            }

            var recognition = new SpeechRecognition();
            recognition.lang            = 'en-US';
            recognition.continuous      = false;
            recognition.interimResults  = false;
            recognition.maxAlternatives = 1;

            var listening = false;

            function showToast(msg) {
                toastText.textContent = msg;
                toast.classList.add('show');
            }
            function hideToast() {
                toast.classList.remove('show');
            }

            function startListening() {
                recognition.start();
            }
            function stopListening() {
                recognition.stop();
            }

            btn.addEventListener('click', function () {
                if (listening) {
                    stopListening();
                } else {
                    startListening();
                }
            });

            recognition.onstart = function () {
                listening = true;
                btn.classList.add('listening');
                icon.className        = 'fas fa-microphone-alt';
                input.placeholder     = 'Listening… speak now';
                btn.title             = 'Stop listening';
                showToast('Listening… say a product name');
            };

            recognition.onresult = function (e) {
                var transcript = e.results[0][0].transcript.trim();
                input.value = transcript;
                toastText.textContent = '🔍 Searching for "' + transcript + '"…';
                setTimeout(function () {
                    hideToast();
                    form.submit();
                }, 700);
            };

            recognition.onspeechend = function () {
                recognition.stop();
            };

            recognition.onerror = function (e) {
                var msg = 'Could not hear you. Try again.';
                if (e.error === 'not-allowed') {
                    msg = 'Microphone access denied.';
                } else if (e.error === 'no-speech') {
                    msg = 'No speech detected. Try again.';
                }
                showToast(msg);
                setTimeout(hideToast, 2500);
                resetBtn();
            };

            recognition.onend = function () {
                resetBtn();
            };

            function resetBtn() {
                listening             = false;
                btn.classList.remove('listening');
                icon.className        = 'fas fa-microphone';
                input.placeholder     = 'Search for products…';
                btn.title             = 'Search by voice';
            }
        })();
    </script>

</div>{{-- .page-wraper --}}