<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, shrink-to-fit=9">
    <meta name="description" content="Gambolthemes">
    <meta name="author" content="Gambolthemes">
    <title>Gambo - Index</title>

    <!-- Favicon Icon -->
    <link rel="icon" type="image/png" href="{{ asset('frontend/images') }}/fav.png">
    <meta name="csrf-token" content="{{ csrf_token() }}">



    <!-- Stylesheets -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet">
    <link href='{{ asset('frontend/vendor') }}/unicons-2.0.1/css/unicons.css' rel='stylesheet'>
    <link href="{{ asset('frontend/css') }}/style.css" rel="stylesheet">
    <link href="{{ asset('frontend/css') }}/responsive.css" rel="stylesheet">
    <link href="{{ asset('frontend/css') }}/night-mode.css" rel="stylesheet">
    <link href="{{ asset('frontend/css/step-wizard.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/bootstrap-tagsinput.css') }}" rel="stylesheet">

    <!-- Vendor Stylesheets -->
    <link href="{{ asset('frontend/vendor') }}/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/vendor') }}/OwlCarousel/assets/owl.carousel.css" rel="stylesheet">
    <link href="{{ asset('frontend/vendor') }}/OwlCarousel/assets/owl.theme.default.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/vendor') }}/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/vendor') }}/bootstrap-select/css/bootstrap-select.min.css" rel="stylesheet">


    <!-- Start WOWSlider.com HEAD section -->
    <link rel="stylesheet" type="text/css" href="{{ asset('engine1/style.css') }}" />
    <script type="text/javascript" src="{{ asset('engine1/jquery.js') }}"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .like-icon {
            position: relative;
            z-index: 10;
            cursor: pointer;
        }

        .product-img {
            position: relative;
            display: block;
            z-index: 1;
        }
    </style>

    <!-- End WOWSlider.com HEAD section -->


</head>

<body>


    {{--  custom css --}}


    <style>
        .login {
            background: #8AA624;
        }
    </style>




    <!-- Category Sidebar Offcanvas Start -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasCategory"
        aria-labelledby="offcanvasCategoryLabel">
        <div class="offcanvas-header p-3">
            <h5 class="offcanvas-title" id="offcanvasCategoryLabel">Categories</h5>
            <button type="button" class="close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="uil uil-multiply"></i>
            </button>
        </div>
        <div class="offcanvas-body px-4 w-100 ">
            <ul class="list-unstyled d-flex flex-column gap-3 category-by-cat" id="category-list">

            </ul>
        </div>
        <div class="offcanvas-footer p-3">
            <a href="/categories" class="btn btn-sm btn-outline-primary w-100">
                <i class="uil uil-apps"></i> More Categories
            </a>
        </div>
    </div>


    {{--  cart start here --}}

    @if (Auth::user() !== null)


        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header bs-canvas-header side-cart-header p-3">
                <div class="d-inline-block main-cart-title" id="offcanvasRightLabel">
                    My Cart <span id="cart-item-count">(0 Items)</span>
                </div>
                <button type="button" class="close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
                    <i class="uil uil-multiply"></i>
                </button>
            </div>
            <div class="offcanvas-body p-0">


                <div class="cart-top-total p-4" id="cart-summary">

                </div>
                <div class="side-cart-items" id="cart-items">

                </div>

            </div>
            <div class="offcanvas-footer" id="cart-footer">
                @if (Auth::user() !== null)
                    <div class="cart-total-dil saving-total">
                        <h4>Total Saving</h4>
                        <span>₹0</span>
                    </div>
                    <div class="main-total-cart">
                        <h2>Total</h2>
                        <span id="total-card-amount"></span>
                    </div>
                @endif
                <div class="checkout-cart">
                    @if (Auth::user() !== null)
                        <a href="#" class="promo-code">Have a promocode?</a>
                    @endif
                    @if (Auth::user() === null)
                        <a href="{{ route('client.login') }}" class="cart-checkout-btn hover-btn">Login</a>
                    @else
                        <a href="/checkout" class="cart-checkout-btn hover-btn">Proceed to Checkout</a>
                    @endif
                </div>
            </div>
        </div>

    @endif

    <!-- Filter Sidebar Offcanvas Start-->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasFilter" aria-labelledby="offcanvasFilterLabel">
        <div class="offcanvas-header bs-canvas-header side-cart-header p-3">
            <div class="d-inline-block main-cart-title" id="offcanvasFilterLabel">Filter</div>
            <button type="button" class="close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="uil uil-multiply"></i>
            </button>
        </div>
        <div class="offcanvas-body p-0">


            <div class="filter-items">
                <div class="filtr-cate-title">
                    <h4>Price</h4>
                </div>
                <div class="price-pack-item-body scrollstyle_4">
                    <div class="brand-list">
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="001100" id="price1">
                            <label class="form-check-label" for="price1">
                                0 - 100
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="100149" id="price1">
                            <label class="form-check-label" for="price1">
                                100 - 149
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="150199" id="price2">
                            <label class="form-check-label" for="price2">
                                150 - 199 <span class="webproduct">(8)</span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="200249" id="price3">
                            <label class="form-check-label" for="price3">
                                200 - 249
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="250299" id="price3">
                            <label class="form-check-label" for="price3">
                                250 - 299
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="300399" id="price3">
                            <label class="form-check-label" for="price3">
                                300 - 399
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="400499" id="price4">
                            <label class="form-check-label" for="price4">
                                400 - 499
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceRange" name="filterPriceRange" type="radio"
                                value="500999" id="price5">
                            <label class="form-check-label" for="price5">
                                More Than 500
                            </label>
                        </div>

                    </div>
                </div>
            </div>
            <div class="filter-items">
                <div class="filtr-cate-title">
                    <h4>Discount</h4>
                </div>
                <div class="offer-item-body scrollstyle_4">
                    <div class="brand-list">
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceSaving" name="filterPriceSaving" type="radio"
                                value="25" id="discount1">
                            <label class="form-check-label" for="discount1">
                                2% - 5% <span class="webproduct">(9)</span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceSaving" name="filterPriceSaving" type="radio"
                                value="0610" id="discount2">
                            <label class="form-check-label" for="discount2">
                                6% - 10% <span class="webproduct">(5)</span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceSaving" name="filterPriceSaving" type="radio"
                                value="1115" id="discount3">
                            <label class="form-check-label" for="discount3">
                                11% - 15% <span class="webproduct">(11)</span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceSaving" name="filterPriceSaving" type="radio"
                                value="1625" id="discount4">
                            <label class="form-check-label" for="discount4">
                                16% - 25% <span class="webproduct">(27)</span>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input filterPriceSaving" name="filterPriceSaving" type="radio"
                                value="2599" id="discount4">
                            <label class="form-check-label" for="discount4">
                                More Than 25%<span class="webproduct">(27)</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="filter-items">
                <div class="filtr-cate-title">
                    <h4>Categories</h4>
                </div>
                <div class="filter-item-body scrollstyle_4">
                    <div class="cart-radio">
                        <ul class="cte-select" id="filterCategory">

                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Filter Sidebar Offcanvas End-->

    <!-- Search Model Start-->
    <div id="search_model" class="header-cate-model main-gambo-model modal fade" tabindex="-1" role="dialog"
        aria-modal="false">
        <div class="modal-dialog search-ground-area" role="document">
            <div class="category-area-inner">
                <div class="modal-header">
                    <button type="button" class="close btn-close" data-dismiss="modal" aria-label="Close">
                        <i class="uil uil-multiply"></i>
                    </button>
                </div>
                <div class="category-model-content modal-content">

                    <div class="search-by-cat">
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-1.svg" alt="">
                            </div>
                            <div class="text">
                                Fruits and Vegetables
                            </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-2.svg" alt="">
                            </div>
                            <div class="text"> Grocery & Staples </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-3.svg" alt="">
                            </div>
                            <div class="text"> Dairy & Eggs </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-4.svg" alt="">
                            </div>
                            <div class="text"> Beverages </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-5.svg" alt="">
                            </div>
                            <div class="text"> Snacks </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-6.svg" alt="">
                            </div>
                            <div class="text"> Home Care </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-7.svg" alt="">
                            </div>
                            <div class="text"> Noodles & Sauces </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-8.svg" alt="">
                            </div>
                            <div class="text"> Personal Care </div>
                        </a>
                        <a href="#" class="single-cat">
                            <div class="icon">
                                <img src="images/category/icon-9.svg" alt="">
                            </div>
                            <div class="text"> Pet Care </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Search Model End-->



    <!-- Header Start -->
    <header class="header clearfix">
        <div class="top-header-group">
            <div class="top-header">
                <div class="main_logo" id="logo">
                    <a href="{{ asset('home') }}"><img src="{{ asset('logos/image.png') }}" alt=""></a>
                    {{-- <a href="{{asset('home')}}"><img src="{{asset('frontend/images')}}/logo.svg" alt=""></a> --}}
                    <a href="{{ asset('home') }}"><img class="logo-inverse"
                            src="{{ asset('frontend/images') }}/dark-logo.svg" alt=""></a>
                </div>

                <div class="header_right">
                    <ul>
                        <li>
                            <a href="#" class="offer-link"><i
                                    class="uil uil-fast-mail-alt"></i>help.krishna@gmail.com</a>
                        </li>
                        <li>
                            <a href="#" class="offer-link"><i class="uil uil-phone-alt"></i>+91-9368238692</a>
                        </li>
                        <li>
                            <a href="{{ route('offerspage') }}" class="offer-link"><i
                                    class="uil uil-gift"></i>Offers</a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('faq') }}" class="offer-link"><i
                                    class="uil uil-question-circle"></i>Help</a>
                        </li> --}}
                        <li>
                            <a href="{{ route('user.wishlist') }}" class="option_links" title="Wishlist"><i
                                    class='uil uil-heart icon_wishlist'></i><span
                                    class="noti_count1 total_wishlist_items">0</span></a>
                        </li>
                        <li class="dropdown account-dropdown">
                            @if (Auth::user() !== null)
                                <a href="#" class="opts_account" role="button" id="accountClick"
                                    data-bs-auto-close="outside" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ asset('frontend/images') }}/avatar/img-5.jpg" alt="">
                                    <span class="user__name">{{ Auth::user()->name ?? '' }}</span>
                                    <i class="uil uil-angle-down"></i>
                                </a>
                            @else
                                <a href="{{ route('client.login') }}"
                                    class=" btn  login cart__btn hover-btn">Login</a>
                            @endif

                            <div class="dropdown-menu dropdown-menu-account dropdown-menu-end"
                                aria-labelledby="accountClick" data-bs-popper="none">
                                <div class="night_mode_switch__btn">
                                    <a href="#" id="night-mode" class="btn-night-mode">
                                        <i class="uil uil-moon"></i> Night mode
                                        <span class="btn-night-mode-switch">
                                            <span class="uk-switch-button"></span>
                                        </span>
                                    </a>
                                </div>
                                <a href="{{ route('user.overview') }}" class="channel_item"><i
                                        class="uil uil-apps icon__1"></i>Dashbaord</a>
                                <a href="{{ route('user.orders') }}" class="channel_item"><i
                                        class="uil uil-box icon__1"></i>My Orders</a>
                                <a href="{{ route('user.wishlist') }}" class="channel_item"><i
                                        class="uil uil-heart icon__1"></i>My Wishlist</a>
                                <a href="{{ route('user.wallet') }}" class="channel_item"><i
                                        class="uil uil-usd-circle icon__1"></i>My Wallet</a>
                                <a href="{{ route('user.addresses') }}" class="channel_item"><i
                                        class="uil uil-location-point icon__1"></i>My Address</a>
                                <a href="{{ route('offerspage') }}" class="channel_item"><i
                                        class="uil uil-gift icon__1"></i>Offers</a>
                            
                                <button id="logoutbtn" type="button"
                                    class="channel_item border-0 text-start w-100 btn-block  bg-transparent ">
                                    <i class="uil uil-exit me-2 "></i> Logout
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="sub-header-group">
            <div class="sub-header">
                <nav class="navbar navbar-expand-lg bg-gambo gambo-head navbar justify-content-lg-start pt-0 pb-0">
                    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                        <span class="navbar-toggler-icon">
                            <i class="uil uil-bars"></i>
                        </span>
                    </button>
                    <a href="#" class="category_drop hover-btn" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasCategory" aria-controls="offcanvasCategory" title="Categories">
                        <i class="uil uil-apps"></i>
                        <span class="cate__icon">Categories</span>
                        <i class="uil uil-angle-down"></i>
                    </a>
                    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                        aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header">
                            <div class="offcanvas-logo" id="offcanvasNavbarLabel">
                                <img src="{{ asset('frontend/images') }}/dark-logo-1.svg" alt="">
                            </div>
                            <button type="button" class="close-btn" data-bs-dismiss="offcanvas" aria-label="Close">
                                <i class="uil uil-multiply"></i>
                            </button>
                        </div>
                        <div class="offcanvas-body">
                           
                            <ul class="navbar-nav justify-content-start flex-grow-1 pe_5">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page"
                                        href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('new_products') }}">New Products</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('shop') }}">Your Shop </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('about') }}">About Us</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                                </li>
                            </ul>
                            <div class="d-block d-lg-none">
                                <ul class="offcanvas-help-links">
                                    <li><a href="#" class="offer-link"><i
                                                class="uil uil-phone-alt"></i>+91-9368238692</a></li>
                                    <li><a href="{{ route('offerspage') }}" class="offer-link"><i
                                                class="uil uil-gift"></i>Offers</a></li>
                             
                                </ul>
                                <div class="offcanvas-copyright"  >
                                    <i class="uil uil-copyright"></i>Copyright {{now()->year}} <b>KTR Soft Tech</b> . All rights
                                    reserved
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sub_header_right">
                        <div class="header_cart">
                            @if (Auth::check())
                                <!-- Agar login hai to offcanvas open kare -->
                                <a href="#" class="cart__btn hover-btn" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                                    <i class="uil uil-shopping-cart-alt"></i>
                                    <span>Cart</span>
                                    <ins class="total_cart_items"></ins>
                                    <i class="uil uil-angle-down"></i>
                                </a>
                            @else
                                <!-- Agar login nahi hai to login route par bhejo -->
                                <a href="{{ route('client.login') }}" class="cart__btn hover-btn">
                                    <i class="uil uil-shopping-cart-alt"></i>
                                    <span>Cart</span>
                                    <ins class="total_cart_items"></ins>
                                    <i class="uil uil-angle-down"></i>
                                </a>
                            @endif
                        </div>

                    </div>
                </nav>
            </div>
        </div>
    </header>
    <!-- Header End -->
