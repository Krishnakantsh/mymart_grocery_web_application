    @extends('frontend.layouts.main')


    @section('title', 'MyMart: Home')




    @section('content')


        <!-- Body Start -->
        <div class="wrapper">
            <div class="gambo-Breadcrumb">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="all-product-grid">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 col-md-7">
                            <div id="checkout_wizard" class="checkout accordion left-chck145">
                                <div class="checkout-step">
                                    <div class="checkout-card" id="headingOne">
                                        <span class="checkout-step-number">1</span>
                                        <h4 class="checkout-step-title">
                                            <button class="wizard-btn" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne">
                                                Account Verification <span id="isVerified">
                                                    @if (Session::get('isVerified'))
                                                        ✅
                                                    @endif
                                                </span> </button>
                                        </h4>
                                    </div>
                                    <div id="collapseOne" class="collapse in show" data-bs-parent="#checkout_wizard">
                                        <div class="checkout-step-body">
                                            <p>We need your email address so we can inform you about any delay or problem.
                                            </p>
                                            <p class="phn145">4 digits code send your email address <span
                                                    id="current_email">{{ Auth::user()->email ?? '' }}</span>



                                            </p>
                                            <div class="">
                                                <div class="row">
                                                    <div class="col-lg-8">
                                                        <div class="checkout-login">
                                                            <form id="otpSendForm" method="post">
                                                                @csrf
                                                                <div class="login-phone">
                                                                    <input type="email" id="current_email" name="email"
                                                                        class="form-control"
                                                                        placeholder="Enter Email Address"
                                                                        value="{{ old('email') ?? Auth::user()->email }}">

                                                                </div>
                                                                <button class="chck-btn hover-btn border-0" type="submit"
                                                                    data-bs-toggle="collapse" href="#otp-verifaction">Send
                                                                    Code</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="otp-verifaction">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="form-group mb-0">
                                                            <label class="control-label">Enter Code</label>
                                                            <form method="post" id="otpVerifyForm">
                                                                @csrf

                                                                <ul class="code-alrt-inputs">
                                                                    <li>
                                                                        <input id="code[1]" name="number" type="text"
                                                                            placeholder="" class="form-control input-md"
                                                                            required="" maxlength="1">
                                                                    </li>
                                                                    <li>
                                                                        <input id="code[2]" name="number" type="text"
                                                                            placeholder="" class="form-control input-md"
                                                                            required="" maxlength="1">
                                                                    </li>
                                                                    <li>
                                                                        <input id="code[3]" name="number" type="text"
                                                                            placeholder="" class="form-control input-md"
                                                                            required="" maxlength="1">
                                                                    </li>
                                                                    <li>
                                                                        <input id="code[4]" name="number" type="text"
                                                                            placeholder="" class="form-control input-md"
                                                                            required="" maxlength="1">
                                                                    </li>
                                                                    <li>
                                                                        <button
                                                                            class="collapsed  chck-btn hover-btn border-0"
                                                                            type="submit" data-bs-toggle="collapse"
                                                                            data-bs-parent="#checkout_wizard"
                                                                            id="nextBtnAddress"
                                                                            href="#collapseTwo">Next</button>
                                                                    </li>
                                                                </ul>

                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="checkout-step">
                                    <div class="checkout-card" id="headingTwo">
                                        <span class="checkout-step-number">2</span>
                                        <h4 class="checkout-step-title">
                                            <button class="wizard-btn collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseTwo" aria-expanded="false"
                                                aria-controls="collapseTwo">
                                                Delivery Address</button>
                                        </h4>
                                    </div>
                                    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                        data-bs-parent="#checkout_wizard">
                                        <div class="checkout-step-body">
                                            <div class="checout-address-step">

                                                <div class="row" id="checkout-address">

                                                </div>
                                                <div class="row">

                                                    <div class="col-lg-12">
                                                        <form class="addressForm">
                                                            @csrf
                                                            <!-- Multiple Radios (inline) -->
                                                            <div class="form-group">
                                                                <div class="product-radio">
                                                                    <ul class="product-now">
                                                                        <li>
                                                                            <input type="radio" id="ad1"
                                                                                name="type" value="home" checked>
                                                                            <label for="ad1">Home</label>
                                                                        </li>
                                                                        <li>
                                                                            <input type="radio" id="ad2"
                                                                                name="type" value="office">
                                                                            <label for="ad2">Office</label>
                                                                        </li>
                                                                        <li>
                                                                            <input type="radio" id="ad3"
                                                                                name="type" value="other">
                                                                            <label for="ad3">Other</label>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="address-fieldset">
                                                                <div class="row">
                                                                    <div class="col-lg-12 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">Address Kine
                                                                                1</label>
                                                                            <input id="address_line" name="address_line1"
                                                                                type="text"
                                                                                placeholder="Address Line 1"
                                                                                class="form-control input-md"
                                                                                required="">
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-lg-12 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">Flat / House /
                                                                                Office
                                                                                No.*</label>
                                                                            <input id="address_line2" name="address_line2"
                                                                                type="text"
                                                                                placeholder="Address Line 2"
                                                                                class="form-control input-md"
                                                                                required="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-12 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">Street / Society /
                                                                                Office Name*</label>
                                                                            <input id="street" name="street"
                                                                                type="text"
                                                                                placeholder="Street Address"
                                                                                class="form-control input-md">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">City*</label>
                                                                            <input id="city" name="city"
                                                                                type="text" placeholder="City"
                                                                                class="form-control input-md">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">State*</label>
                                                                            <input id="state" name="state"
                                                                                type="text" placeholder="State"
                                                                                class="form-control input-md"
                                                                                required="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">Landmark*</label>
                                                                            <input id="landmark" name="landmark"
                                                                                type="text" placeholder="Landmark"
                                                                                class="form-control input-md"
                                                                                required="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">Pincode*</label>
                                                                            <input id="pincode" name="pincode"
                                                                                type="text" placeholder="Pincode"
                                                                                class="form-control input-md"
                                                                                required="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-12 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <label class="control-label">Locality*</label>
                                                                            <input id="country" name="country"
                                                                                type="text" placeholder="Country"
                                                                                class="form-control input-md"
                                                                                required="">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-12 col-md-12">
                                                                        <div class="form-group mt-30">
                                                                            <div class="address-btns">
                                                                                <button class="save-btn14 hover-btn"
                                                                                    type="submit">Save</button>
                                                                                <a class="collapsed ms-auto next-btn16 hover-btn"
                                                                                    role="button"
                                                                                    data-bs-toggle="collapse"
                                                                                    data-bs-parent="#checkout_wizard"
                                                                                    href="#collapseThree"> Next </a>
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




                                <div class="checkout-step">
                                    <div class="checkout-card" id="headingThree">
                                        <span class="checkout-step-number">3</span>
                                        <h4 class="checkout-step-title">
                                            <button class="wizard-btn collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseThree" aria-expanded="false"
                                                aria-controls="collapseThree">Payment</button>
                                        </h4>
                                    </div>
                                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                        data-bs-parent="#checkout_wizard">
                                        <div class="checkout-step-body">
                                            <div class="payment_method-checkout">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="rpt100">
                                                            <ul class="radio--group-inline-container_1">
                                                                <li>
                                                                    <div class="radio-item_1">
                                                                        <input id="card1" value="razorpay"
                                                                            name="paymentmethod" type="radio"
                                                                            data-minimum="50.0" checked>
                                                                        <label for="card1"
                                                                            class="radio-label_1">Online</label>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="radio-item_1">
                                                                        <input id="cashondelivery1" value="cod"
                                                                            name="paymentmethod" type="radio"
                                                                            data-minimum="50.0">
                                                                        <label for="cashondelivery1"
                                                                            class="radio-label_1">Cash on Delivery</label>
                                                                    </div>
                                                                </li>

                                                            </ul>
                                                        </div>
                                                        <div class="form-group return-departure-dts"
                                                            data-method="cashondelivery" style="display: block;">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="pymnt_title">
                                                                        <h4>Cash on Delivery</h4>
                                                                        <p>Cash on Delivery will not be available if your
                                                                            order
                                                                            value exceeds ₹1000 /- .</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <a href="#"
                                                            class="next-btn16 place-order-btn hover-btn">Place Order</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-5">
                            <div class="pdpt-bg mt-0">
                                <div class="pdpt-title">
                                    <h4>Order Summary</h4>
                                </div>
                                <div class="right-cart-dt-body">


                                </div>
                                <div class="total-checkout-group">
                                    <div class="cart-total-dil">
                                        <h4>Subtotal Amount</h4>
                                        <span id="checkout_subtotal">0</span>
                                    </div>
                                    <div class="cart-total-dil pt-3">
                                        <h4>Delivery Charges</h4>
                                        <span id="checkout_delivery_charge">0</span>
                                    </div>
                                </div>
                                <div class="cart-total-dil saving-total cod_charge_div" style="display: none;">
                                    <h4>Cod Charge</h4>
                                    <span id="checkout_cod_charge">0</span>
                                </div>
                                <div class="cart-total-dil saving-total ">
                                    <h4>Total Saving</h4>
                                    <span id="checkout_total_saving">0</span>
                                </div>
                                <div class="main-total-cart p-4">
                                    <h2>Payable Amount</h2>
                                    <span id="checkout_total_price">0</span>
                                </div>
                                <div class="payment-secure">
                                    <i class="uil uil-padlock"></i>Secure checkout
                                </div>
                            </div>
                            <a href="#" class="promo-link45">Have a promocode?</a>
                            <div class="checkout-safety-alerts">
                                <p><i class="uil uil-sync"></i>100% Replacement Guarantee</p>
                                <p><i class="uil uil-check-square"></i>100% Genuine Products</p>
                                <p><i class="uil uil-shield-check"></i>Secure Payments</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Body End -->

    @endsection
