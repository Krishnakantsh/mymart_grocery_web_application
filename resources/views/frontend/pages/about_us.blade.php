@extends('frontend.layouts.main')

@section('title', 'MyMart: Home')

@section('content')

<style>
	.text-justify {
  text-align: justify !important;
}
</style>

   
    <div class="wrapper">
        <div class="default-dt">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="default_tabs">
                            <nav>
                                <div class="nav nav-tabs tab_default  justify-content-center">
                                    <a class="nav-item nav-link active" href="about_us.html">About</a>
                                    <a class="nav-item nav-link" href="our_blog.html">Blog</a>
                                    <a class="nav-item nav-link" href="career.html">Careers</a>
                                    <a class="nav-item nav-link" href="press.html">Press</a>
                                </div>
                            </nav>
                        </div>
                        <div class="title129">
                            <h2>About Us</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="life-gambo">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="default-title left-text">
                            <h2>About MyMart</h2>
                            <p>The Easy Grocery</p>
                            <img src="{{ asset('frontend/images') }}/line.svg" alt="">
                        </div>
                        <div class="about-content">
                            <p   class="text-justify"     >MyMart is your trusted neighborhood grocery and supermarket store, where quality meets
                                convenience.
                                From fresh fruits and vegetables to daily essentials, dairy, bakery, beverages, household
                                products,
                                and personal care items – we bring everything you need under one roof. </p>

                            <p   class="text-justify">At MyMart, we believe shopping should be simple, affordable, and enjoyable.
                                That’s why we focus on offering the finest products, competitive prices, and a clean,
                                customer-friendly environment. Whether you are doing your weekly grocery run or
                                looking for last-minute essentials, we make sure you always find better options at MyMart.
                            </p>

                            <p   class="text-justify">We are committed to serving our community with fresh products, trusted brands, and excellent
                                service –
                                because at MyMart, <strong>You Always Deserve Better!</strong></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-img">
                            <img src="{{ asset('frontend/images') }}/about.svg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="about-steps-group white-bg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="about-step">
                            <div class="about-step-img">
                                <img src="{{ asset('frontend/images') }}/about/icon-1.svg" alt="">
                            </div>
                            <h4>120+</h4>
                            <p>People have joined the MyMart team in the past six months</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="about-step">
                            <div class="about-step-img">
                                <img src="{{ asset('frontend/images') }}/about/icon-2.svg" alt="">
                            </div>
                            <h4>2x</h4>
                            <p>Rate of growth in our monthly user base</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="about-step">
                            <div class="about-step-img">
                                <img src="{{ asset('frontend/images') }}/about/icon-3.svg" alt="">
                            </div>
                            <h4>10 days</h4>
                            <p>Time taken to launch in 8 cities across India</p>
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
    
        <div class="how-order-gambo pb-4">
            <div class="container">
                <div class="row p-2 p-lg-4">
                    <div class="col-lg-12">
                        <div class="default-title">
                            <h2>How Do I Order?</h2>
                            <p>How Do I order on Gambo</p>
                            <img src="{{ asset('frontend/images') }}/line.svg" alt="">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="how-order-steps">
                            <div class="how-order-icon">
                                <i class="uil uil-search"></i>
                            </div>
                            <h4>Browse mymart.com for products or use the search feature</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="how-order-steps">
                            <div class="how-order-icon">
                                <i class="uil uil-shopping-basket"></i>
                            </div>
                            <h4>Add item to your shopping Basket</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="how-order-steps">
                            <div class="how-order-icon">
                                <i class="uil uil-stopwatch"></i>
                            </div>
                            <h4>Proceed & Verfied Your account.</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="how-order-steps">
                            <div class="how-order-icon">
                                <i class="uil uil-money-bill"></i>
                            </div>
                            <h4>Select suitable payment option(Cash On Delivery, Online )</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="how-order-steps">
                            <div class="how-order-icon">
                                <i class="uil uil-truck"></i>
                            </div>
                            <h4>Your products will be home-delivered as per your order.</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="how-order-steps">
                            <div class="how-order-icon">
                                <i class="uil uil-smile"></i>
                            </div>
                            <h4>Happy Curstomers</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
