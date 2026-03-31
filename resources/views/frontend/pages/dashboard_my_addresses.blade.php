@extends('frontend.layouts.main')


@section('title', 'MyMart: Home')




@section('content')

    <!-- Add Address Model Start-->
    <div id="address_model" class="header-cate-model main-gambo-model modal fade" tabindex="-1" role="dialog"
        aria-modal="false">
        <div class="modal-dialog category-area" role="document">
            <div class="category-area-inner">
                <div class="modal-header">
                    <button type="button" class="close btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="uil uil-multiply"></i>
                    </button>
                </div>
                <div class="category-model-content modal-content">
                    <div class="cate-header">
                        <h4 class="mb-0">Add New Address</h4>
                    </div>
                    <div class="add-address-form">
                        <div class="checout-address-step">
                            <div class="row">
                                <div class="col-lg-12">
                                    <form class="addressForm">
                                        @csrf
                                        <!-- Multiple Radios (inline) -->

                                        <input type="hidden" id="address_id" name="id">

                                        <div class="form-group">
                                            <div class="product-radio">
                                                <ul class="product-now">
                                                    <li>
                                                        <input type="radio" id="ad1" name="type" checked
                                                            value="home">
                                                        <label for="ad1">Home</label>
                                                    </li>
                                                    <li>
                                                        <input type="radio" id="ad2" name="type" value="office">
                                                        <label for="ad2">Office</label>
                                                    </li>
                                                    <li>
                                                        <input type="radio" id="ad3" name="type" value="other">
                                                        <label for="ad3">Other</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="address-fieldset">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12">
                                                    <div class="form-group mt-4">
                                                        <label class="control-label">Flat / House / Office No.*</label>
                                                        <input id="address_line1" name="address_line1" type="text"
                                                            placeholder="Address" class="form-control input-md"
                                                            required="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12">
                                                    <div class="form-group mt-4">
                                                        <label class="control-label">Street / Society / Office Name*</label>
                                                        <input id="address_line2" name="address_line2" type="text"
                                                            placeholder="Street Address" class="form-control input-md">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="form-group mt-4">
                                                        <label class="control-label">City*</label>
                                                        <input id="city" name="city" type="text"
                                                            placeholder="City" class="form-control input-md" required="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="form-group mt-4">
                                                        <label class="control-label">State*</label>
                                                        <input id="state" name="state" type="text"
                                                            placeholder="State" class="form-control input-md"
                                                            required="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="form-group mt-4">
                                                        <label class="control-label">Landmark*</label>
                                                        <input id="landmark" name="landmark" type="text"
                                                            placeholder="landmark" class="form-control input-md"
                                                            required="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-12">
                                                    <div class="form-group mt-4">
                                                        <label class="control-label">Pincode*</label>
                                                        <input id="pincode" name="pincode" type="text"
                                                            placeholder="Pincode" class="form-control input-md"
                                                            required="">
                                                    </div>
                                                </div>
                                                <div class=" col-md-12">
                                                    <div class="form-group mt-4">
                                                        <label class="control-label">Locality*</label>
                                                        <input id="country" name="country" type="text"
                                                            placeholder=" Country" class="form-control input-md"
                                                            required="">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12">
                                                    <div class="form-group mt-30">
                                                        <div class="address-btns">
                                                            <button class="save-btn14 w-100 hover-btn">Save</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Address Model End-->


    <!-- Body Start -->
    <div class="wrapper">
        <div class="gambo-Breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">User Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="dashboard-group">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="user-dt">
                            <div class="user-img">
                                <img src="{{ asset('frontend/images') }}/avatar/img-5.jpg" alt="">
                                <div class="img-add">
                                    <input type="file" id="file">
                                    <label for="file"><i class="uil uil-camera-plus"></i></label>
                                </div>
                            </div>
                            <h4>{{ Auth::user()->name ?? '' }}</h4>
                            <p>+91999999999<a href="#"><i class="uil uil-edit"></i></a></p>
                            <div class="earn-points"><img src="{{ asset('frontend/images') }}/Dollar.svg"
                                    alt="">Points : <span>20</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-12">
                        <div class="left-side-tabs">
                            <div class="dashboard-left-links">
                                <a href="{{ route('user.overview') }}" class="user-item"><i
                                        class="uil uil-apps"></i>Overview</a>
                                <a href="{{ route('user.orders') }}" class="user-item"><i class="uil uil-box"></i>My
                                    Orders</a>
                                <a href="{{ route('user.rewards') }}" class="user-item"><i class="uil uil-gift"></i>My
                                    Rewards</a>
                                <a href="{{ route('user.wallet') }}" class="user-item"><i class="uil uil-wallet"></i>My
                                    Wallet</a>
                                <a href="{{ route('user.wishlist') }}" class="user-item"><i
                                        class="uil uil-heart"></i>Shopping Wishlist</a>
                                <a href="{{ route('user.addresses') }}" class="user-item active"><i
                                        class="uil uil-location-point"></i>My Address</a>
                                <button id="logoutbtn" type="button" class="user-item border-0 bg-transparent ">
                                    <i class="uil uil-exit"></i> Logout
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9 col-lg-8 col-md-12">
                        <div class="dashboard-right">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="main-title-tab">
                                        <h4><i class="uil uil-location-point"></i>My Address</h4>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="pdpt-bg">
                                        <div class="pdpt-title">
                                            <h4>My Address</h4>
                                        </div>
                                        <div class="address-body">
                                            <a href="#" class="add-address hover-btn" data-bs-toggle="modal"
                                                data-bs-target="#address_model">Add New Address</a>
                                            <div class="address-item d-flex flex-column" id="address-item">

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Body End -->


@endsection


