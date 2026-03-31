<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordSetUpController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ClientEnquiryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\WishlistController;

Route::controller(HomeController::class)->group(function () {

    // Homepage
    Route::get('/', 'index')->name('home');

    // Static pages
    Route::get('/about', 'about')->name('about');
    Route::get('/bill', 'bill')->name('bill');
    Route::get('/career', 'career')->name('career');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/faq', 'faq')->name('faq');

    Route::get('/jobs', 'jobs')->name('jobs');
    Route::get('/categories/all', 'categories')->name('categoires.all');
    Route::get('/new-offers', 'offers')->name('offerspage');
    Route::get('/order-placed', 'order_placed')->name('order_placed');
    Route::get('/press', 'press')->name('press');
    Route::get('/privacy-policy', 'privacy_policy')->name('privacy_policy');
    Route::get('/refund-return-policy', 'refund_and_return_policy')->name('refund_return_policy');
    Route::get('/request-product', 'request_product')->name('request_product');
    Route::get('/shop', 'shop')->name('shop');
    Route::get('/single-product/{id?}', 'single_product')->name('single_product');
    Route::get('/terms-conditions', 'term_and_condition')->name('terms_conditions');
    Route::get('/client/signup', 'register')->name('client.signup');
    Route::get('/client/signin', 'login')->name('client.login');
    Route::get('/client/forget-password', 'forgetpass')->name('client.forgetpass');

    //  frontend product related all route goes here
    Route::get('/featured-products', 'featured_products')->name('featured_products');
    Route::get('/all_products', 'all_products')->name('products.all');
    Route::get('/new-products', 'new_products')->name('new_products');
    Route::get('/products/more-liked', 'more_liked_products')->name('products.more_liked');
    Route::get('/products/featured', 'featured_products_api')->name('products.featured');


    // User dashboard pages

});







Route::post('/cart/items/count', [CartController::class, 'cart_items'])->name('cart.items.count');



Route::prefix('user')->controller(ClientController::class)->middleware(['auth', 'role:client'])->group(function () {
    Route::get('/addresses', 'user_addresses')->name('user.addresses');
    Route::get('/orders', 'user_orders')->name('user.orders');
    Route::get('/overview', 'user_overview')->name('user.overview');
    Route::get('/rewards', 'user_rewards')->name('user.rewards');
    Route::get('/wallet', 'user_wallet')->name('user.wallet');
    Route::get('/wishlist', 'user_wishlist')->name('user.wishlist');
});


Route::post('/reward/reveal', [RewardController::class, 'reveal'])->middleware(['auth', 'role:client'])->name('reveal');


Route::middleware('auth', 'role:client')->group(function () {
    Route::get('/addresses', [AddressController::class, 'getAll'])->name('addresses.getAll');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{id}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{id}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::get('/addresses/{id}', [AddressController::class, 'show'])->name('addresses.show');
});

//  customer enquiry form request process

Route::prefix('client/')->name('client.')
    ->controller(ClientEnquiryController::class)
    ->group(function () {
        Route::post('enquiry/store', 'store')->name('enquiry.store');
    });

Route::middleware('auth', 'role:client')->controller(PaymentController::class)->prefix('payment')->name('payment.')->group(function () {
    Route::get('/success', 'success')->name('success');
    Route::get('/fail', 'fail')->name('fail');
});


//  checkout page routes

Route::middleware('auth', 'role:client')->controller(CheckoutController::class)->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/getCartItems', 'getCartItems')->name('getCartItems');
    Route::post('/place-order', 'placeOrder')->name('place.order');
    Route::get('/getdata', 'getData')->name('getData');
});


Route::post('/checkout/razorpay/verify', [RazorpayController::class, 'verifyRazorpayPayment'])->name('razorpay.verify');



use App\Http\Controllers\OtpController;

Route::post('/client/send-otp', [OtpController::class, 'sendOtp'])->name('client.send.otp')->middleware('auth', 'role:client');
Route::post('/client/verify-otp', [OtpController::class, 'verifyOtp'])->name('client.verify.otp')->middleware('auth', 'role:client');


// Authentication routes for admin

Route::prefix('admin')
    ->middleware('guest')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::get('/signup', 'admin_signup')->name('signup');
        // Route::get('/student-signup', 'student_signup')->name('student.signup');
        Route::get('/tutor-signup', 'tutor_signup')->name('tutor.signup');
        Route::get('/verification-process', 'verification_process')->name('verification.process');
        Route::post('/verification-otp', 'verification_otp')->name('verification.otp.proceed');
        Route::get('/verification-request', 'verification_request')->name('verification.request');
        Route::post('/verification-request/proceed', 'verification_req_proceed')->name('verification.req.proceed');
    });


// user orders fetch user.orders.all

Route::middleware(['auth', 'role:client'])->prefix('users/')->name('user.')->controller(OrderController::class)->group(function () {
    Route::get('orders/all', 'userOrders')->name('orders.all');
    Route::put('orders/cod/update', 'codUpdate')->name('cod.charge.update');
});


Route::post('/ajax-logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return response()->json(['message' => 'Logged out successfully']);
})->name('ajax.logout');



// Step 1: Show form to take User ID & Password
Route::get('/admin/forgot-password', [PasswordSetUpController::class, 'showForgotPasswordForm'])->name('forgot.passwordd');

// Step 2: Verify user & store session
Route::post('/forgot-password/check', [PasswordSetUpController::class, 'checkUser'])->name('forgot.password.check');

// Step 3: Show new password form
Route::get('/reset-password', [PasswordSetUpController::class, 'showResetPasswordForm'])->name('reset.password');

// Step 4: Update password
Route::post('/reset-password', [PasswordSetUpController::class, 'updatePassword'])->name('reset.password.update');

// Admin routes
Route::controller(AdminController::class)->middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', 'index')->name('admin.dashboard');
    Route::get('/admin/profile', 'admin_profile')->name('admin.profile');
    Route::get('/admin/profile-setting', 'admin_profile_setting')->name('admin.profile.setting');
    Route::get('/admin/security-settings', 'security_settings')->name('admin.security.settings');
    Route::get('/admin/notification-settings', 'notification_settings')->name('admin.notification.settings');
    Route::get('/admin/business-settings', 'business_settings')->name('admin.business.settings');
    Route::get('/admin/seo-settings', 'seo_settings')->name('admin.seo.settings');
    Route::get('/admin/authentication/settings', 'authentication_settings')->name('admin.authentication.settings');
    Route::get('/admin/invoice-settings', 'invoice_settings')->name('admin.invoice.settings');
    Route::get('/admin/salary-settings', 'salary_settings')->name('admin.salary.settings');
    Route::get('/admin/approval-settings', 'approval_settings')->name('admin.approval.settings');
    Route::get('/admin/email-settings', 'email_settings')->name('admin.email.settings');
    Route::get('/admin/otp-settings', 'otp_settings')->name('admin.otp.settings');
    Route::get('/admin/maintenance-mode', 'maintenance_mode')->name('admin.maintenance.mode');
    Route::get('/admin/email-template', 'email_template')->name('admin.email.template');
    Route::get('/admin/sms-settings', 'sms_settings')->name('admin.sms.settings');
    Route::get('/admin/sms-template', 'sms_template')->name('admin.sms.template');
    Route::get('/admin/all-enquiry', 'user_query_index')->name('admin.all.enquiry');
    Route::get('/admin/delete-enquiry/{id}', 'user_query_delete')->name('admin.enquiry.delete');
});


Route::prefix('admin')->name('admin.')->middleware(['auth'])->controller(AdminController::class)->group(function () {
    Route::get('/users/get', 'getusers')->name('users.getall');
    Route::put('/users/{id}', 'userstatusttoggle')->name('users.status');
    Route::get('/users/index', 'userindex')->name('users.index');
    Route::get('/user/{id}/profile', 'userprofile')->name('users.profile');
});



Route::get('admin/user/{id}/profile', [AdminController::class, 'show'])->name('admin.users.show');
Route::post('admin/users/{id}/send-wishlist-email', [AdminController::class, 'sendWishlistEmail']);
Route::post('admin/users/{id}/send-cart-email', [AdminController::class, 'sendCartEmail']);



//  product manage routes

Route::middleware(['auth'])
    ->controller(ProductController::class)
    ->prefix('api/product')
    ->name('api.product.')
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::get('/get', 'get')->name('get');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::delete('/destroy', 'destroy')->name('destroy');
        Route::get('/show', 'show')->name('show');
        Route::get('/update', 'update')->name('update');
    });



Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/wishlist/items', [WishlistController::class, 'items'])->name('wishlist.items');
    Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');
});



//  category routes


Route::middleware(['auth'])->controller(CategoryController::class)->prefix('api/category')->name('api.category.')->group(function () {

    Route::get('/index', 'index')->name('index');
    Route::get('/get', 'get')->name('get');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::delete('/{id}', 'destroy')->name('destroy');
    Route::get('/show', 'show')->name('show');
    Route::put('/{id}', 'update')->name('update');
});


Route::middleware('guest')->group(function () {
    // Student login page par Google button dikhao (UI-level filter)
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
});



//  route for create offers 


use App\Http\Controllers\OfferController;


Route::controller(OfferController::class)->prefix('/api/offers')->name('api.offers.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/getall', 'getAll')->name('getAll');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{offer}/edit', 'edit')->name('edit');
    Route::put('/{offer}', 'update')->name('update');
    Route::put('/{offer}/status', 'toggleStatus')->name('updateStatus');
    Route::delete('/{offer}', 'apiDestroy')->name('apidestroy');
    Route::get('/{offer}/data', 'getOfferData')->name('getData');
});




Route::controller(RewardController::class)
    ->middleware(['auth', 'role:admin'])
    ->prefix('/api/rewards')
    ->name('api.rewards.')
    ->group(function () {
        Route::get('/', 'index')->name('index');

        Route::get('/fetch', 'fetch')->name('fetch');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/edit', 'edit')->name('edit');
        Route::put('/status', 'toggleStatus')->name('toggle');
        Route::delete('/destroy', 'destroy')->name('delete');
    });





Route::prefix('cart')->name('cart.')->group(function () {
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::get('/items', [CartController::class, 'items'])->name('items');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('remove');
    Route::post('/update/{id}', [CartController::class, 'update'])->name('update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
