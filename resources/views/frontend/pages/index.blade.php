@extends('frontend.layouts.main')


@section('title', 'MyMart: Home')




@section('content')

    <style>
        .offers-banner {
            border: var(--theme_border);
            border-width: 2px;
            border-radius: 10px;
        }
    </style>


  
    <div class="wrapper" style=" padding-top:130px; ">
        <!-- Offers Start -->
        <div class="main-banner-slider">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Start WOWSlider.com BODY section -->
                        <div id="wowslider-container1">
                            <div class="ws_images">
                                <ul>
                                    <li><img src="{{ asset('slider1.png') }}" alt="" title="" id="wows1_0" />
                                    </li>
                                    <li><img src="{{ asset('slider2.png') }}" alt="" title=""
                                            id="wows1_1" /></li>
                                </ul>
                            </div>

                        </div>
                        <script type="text/javascript" src="{{ asset('engine1/wowslider.js') }}"></script>
                        <script type="text/javascript" src="{{ asset('engine1/script.js') }}"></script>
                        <!-- End WOWSlider.com BODY section -->

                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="wrapper">

       
        <div class="main-banner-slider  ">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="main-title-tt">
                            <div class="main-title-left m-auto text-center  ">
                                <span>Explore Our Best Category</span>
                                <h2>Categories With Great Saving !!!</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="owl-carousel offers-banner owl-theme ">
                            <div class="item">
                                <div class="offer-item">
                                    <div class="offer-item-img">
                                        <div class="gambo-overlay"></div>
                                        <img src="{{ asset('advertisement/ads1.png') }}" alt="">
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="offer-item">
                                    <div class="offer-item-img">
                                        <div class="gambo-overlay"></div>
                                        <img src="{{ asset('advertisement/ads2.png') }}" alt="">
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="offer-item">
                                    <div class="offer-item-img">
                                        <div class="gambo-overlay"></div>
                                        <img src="{{ asset('advertisement/ads3.png') }}" alt="">
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="offer-item">
                                    <div class="offer-item-img">
                                        <div class="gambo-overlay"></div>
                                        <img src="{{ asset('advertisement/ads4.png') }}" alt="">
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="offer-item">
                                    <div class="offer-item-img">
                                        <div class="gambo-overlay"></div>
                                        <img src="{{ asset('advertisement/ads5.png') }}" alt="">
                                    </div>

                                </div>
                            </div>
                            <div class="item">
                                <div class="offer-item">
                                    <div class="offer-item-img">
                                        <div class="gambo-overlay"></div>
                                        <img src="{{ asset('advertisement/ads6.png') }}" alt="">
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
        <div class="section145">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-title-tt">
                            <div class="main-title-left">
                                <span>Shop By</span>
                                <h2>Categories</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="owl-carousel cate-slider owl-theme home-categories">


                        </div>
                    </div>


                </div>
            </div>
        </div>

        <div class="section145">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-title-tt">
                            <div class="main-title-left">
                                <span>For You</span>
                                <h2>Top Featured Products</h2>
                            </div>
                            <a href="shop_grid.html" class="see-more-btn">See All</a>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="owl-carousel featured-slider owl-theme">


                            @foreach ($featured_products as $product)
                                <div class="item h-100">
                                    <div class="product-item">
                                        <a href="{{ route('single_product', $product->id) }}" class="product-img">
                                            <img src="{{ asset($product->image) }}" alt="">

                                            <div class="product-absolute-options">
                                                <span
                                                    class="offer-badge-1">{{ round((($product->price - $product->discount_price) * 100) / $product->price) }}
                                                    % off</span>

                                                <span class="like-icon" title="wishlist"></span>
                                            </div>
                                        </a>
                                        <div class="product-text-dt">
                                            <p
                                                class="{{ $product->stock_quantity > 0 ? 'text-success' : 'text-danger' }}      ">
                                                {{ $product->stock_quantity > 0 ? 'Available (In Stock)' : 'Out of Stock' }}
                                            </p>

                                            <h4>{{ $product->name ?? '' }}</h4>
                                            <div class="product-price">₹{{ $product->discount_price ?? '' }} <span>
                                                    ₹{{ $product->price ?? '' }}</span></div>
                                            <div class="qty-cart">


                                                <button class="cart-icon add-to-cart border-0 bg-transparent"
                                                    data-id="{{ $product->id }}">
                                                    <i class="uil uil-shopping-cart-alt"></i>
                                                </button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach



                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Featured Products End -->


        <!-- Best Values Offers Start -->
        <div class="section145">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-title-tt">
                            <div class="main-title-left">
                                <span>Offers</span>
                                <h2>Best Values</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="#" class="best-offer-item">
                            <img src="{{ asset('advertisement/ads8.jpg') }}" alt="">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="#" class="best-offer-item">
                            <img src="{{ asset('advertisement/offer-2 (1).jpg') }}" alt="">
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="#" class="best-offer-item offr-none">
                            <img src="{{ asset('frontend/images') }}/best-offers/offer-3.jpg" alt="">
                            <div class="cmtk_dt">
                                <div class="product_countdown-timer offer-counter-text" data-countdown="2022/08/09"></div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-12">
                        <a href="#" class="code-offer-item">
                            <img src="{{ asset('advertisement/long_banner.png') }}" alt="">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Best Values Offers End -->

        <!-- Vegetables and Fruits Start -->

        @if (isset($vegeAndFruit) && $vegeAndFruit->isNotEmpty())
            <div class="section145">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-title-tt">
                                <div class="main-title-left">
                                    <span>For You</span>
                                    <h2>Fresh Vegetables & Fruits</h2>
                                </div>
                                <a href="shop_grid.html" class="see-more-btn">See All</a>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="owl-carousel featured-slider owl-theme">

                                @foreach ($vegeAndFruit as $data)
                                    <div class="item">
                                        <div class="product-item">
                                            <a href="single_product_view.html" class="product-img">
                                                <img src="{{ asset($data->image) }}" alt="">
                                                <div class="product-absolute-options">
                                                    <span
                                                        class="offer-badge-1">{{ round((($data->price - $data->discount_price) * 100) / 100) }}%
                                                        off</span>
                                                    {{-- <span class="like-icon" title="wishlist"></span> --}}
                                                    <span class="like-icon" title="Add to Wishlist"
                                                        data-id="{{ $data->id }}"></span>
                                                </div>
                                            </a>
                                            <div class="product-text-dt">
                                                <p
                                                    class="{{ $data->stock_quantity > 0 ? 'text-success' : 'text-danger' }}      ">
                                                    {{ $data->stock_quantity > 0 ? 'Available (In Stock)' : 'Out of Stock' }}
                                                </p>
                                                <h4>{{ $data->title }}</h4>
                                                <div class="product-price">₹{{ $data->discount_price }}
                                                    <span>₹{{ $data->price }}</span>
                                                </div>
                                                <div class="qty-cart">

                                                    <button class="cart-icon add-to-cart border-0 bg-transparent"
                                                        data-id="{{ $data->id }}">
                                                        <i class="uil uil-shopping-cart-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach


                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Vegetables and Fruits Products End -->
        @endif


        @if (isset($newProducts) && $newProducts->isNotEmpty())
            <!-- New Products Start -->
            <div class="section145">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-title-tt">
                                <div class="main-title-left">
                                    <span>For You</span>
                                    <h2>Added New Products</h2>
                                </div>
                                <a href="shop_grid.html" class="see-more-btn">See All</a>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="owl-carousel featured-slider owl-theme">

                                @foreach ($newProducts as $data)
                                    <div class="item">
                                        <div class="product-item">
                                            <a href="single_product_view.html" class="product-img">
                                                <img src="{{ asset($data->image) }}" alt="">
                                                <div class="product-absolute-options">
                                                    <span
                                                        class="offer-badge-1">{{ round((($data->price - $data->discount_price) * 100) / 100) }}%
                                                        off</span>
                                                    <span class="like-icon" title="wishlist"></span>
                                                </div>
                                            </a>
                                            <div class="product-text-dt">
                                                <p
                                                    class="{{ $data->stock_quantity > 0 ? 'text-success' : 'text-danger' }}      ">
                                                    {{ $data->stock_quantity > 0 ? 'Available (In Stock)' : 'Out of Stock' }}
                                                </p>
                                                <h4>{{ $data->name ?? '' }}</h4>
                                                <div class="product-price">₹{{ $data->discount_price }}
                                                    <span>₹{{ $data->price }}</span>
                                                </div>
                                                <div class="qty-cart">

                                                    <button class="cart-icon add-to-cart border-0 bg-transparent"
                                                        data-id="{{ $data->id }}">
                                                        <i class="uil uil-shopping-cart-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- New Products End -->

        @endif




    </div>
    <!-- Body End -->




@endsection
