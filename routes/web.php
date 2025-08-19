<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\normal_user_controller;
use App\Http\Controllers\Admin_Controller;
use App\Http\Controllers\Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [normal_user_controller::class, 'index'])->name('home');
Route::get('/category/{slug}', [normal_user_controller::class, 'showCategory'])->name('category.show');

// After-login
Route::get('/home', [normal_user_controller::class, 'indexProduct'])->name('afterlogin.home');
Route::get('/home/category/{slug}', [normal_user_controller::class, 'showCategoryAfterLogin'])->name('afterlogin.category.show');




// Cart Routes
Route::get('/cart', [normal_user_controller::class, 'view_cart'])->name('cart.view');
Route::post('/cart/add/{id}', [normal_user_controller::class, 'add_to_cart'])->name('cart.add');
Route::post('/cart/remove/{id}', [normal_user_controller::class, 'remove_from_cart'])->name('cart.remove');
Route::post('/cart/increase/{id}', [normal_user_controller::class, 'increase'])->name('cart.increase');
Route::post('/cart/decrease/{id}', [normal_user_controller::class, 'decrease'])->name('cart.decrease');

// Wishlist Routes
Route::get('/wishlist', [normal_user_controller::class, 'view_wishlist'])->name('wishlist.view');
Route::post('/wishlist/add/{id}', [normal_user_controller::class, 'add_to_wishlist'])->name('wishlist.add');
Route::post('/wishlist/remove/{id}', [normal_user_controller::class, 'remove_from_wishlist'])->name('wishlist.remove');





Route::get('/guest-products', function () {
    return view('guest_user_product');
});

Route::get('/guest_city-bikes', function () {
    return view('guest_city_bikes');
});

Route::get('/guest_mountain-bikes', function () {
    return view('guest_mtb_bikes');
});

Route::get('/guest_EV-bikes', function () {
    return view('guest_EV_bikes');
});

Route::get('/guest_accessories', function () {
    return view('guest_accessories');
});

Route::get('/guest_view_product', function () {
    return view('guest_view_product');
});
Route::post('/guest_view_product', [normal_user_controller::class, 'review_form'])->name('review_form');


Route::get('/sign-up', function () {
    return view('sign-up');
});
Route::post('/sign-up', [normal_user_controller::class, 'sign_up'])->name('sign_up');
Route::get('verify-email/{token}', [normal_user_controller::class, 'verifyEmail'])->name('verify.email');

Route::get('/login', [normal_user_controller::class, 'showLoginForm'])->name('login');
Route::post('/login', [normal_user_controller::class, 'login'])->name('login.post');

// Admin dashboard
Route::get('/admin/dashboard', function () {
    $banner = null; // or Banner::first()
    return view('Admin.index');
})->middleware('auth')->name('admin/dashboard');

// User dashboard
Route::get('/user/dashboard', function () {
    $banner = null; // or Banner::first()
    return view('after-login-index', compact('banner'));
})->middleware('auth')->name('user/dashboard');

Route::get('/forgot-password', [normal_user_controller::class, 'showForgotForm'])->name('forgot.password');
Route::post('/forgot-password', [normal_user_controller::class, 'sendOtp'])->name('forgot.password.send');

Route::get('/verify-otp', [normal_user_controller::class, 'showOtpForm'])->name('forgot.password.otp');
Route::post('/verify-otp', [normal_user_controller::class, 'verifyOtp'])->name('forgot.password.otp.verify');

Route::get('/reset-password', [normal_user_controller::class, 'showResetForm'])->name('forgot.password.reset');
Route::post('/reset-password', [normal_user_controller::class, 'resetPassword'])->name('forgot.password.update');



Route::get('/cart', function () {
    return view('add-to-cart');
});

Route::get('/wishlist', function () {
    return view('wishlist');
});

Route::get('/profile', function () {
    return view('profile');
});
Route::post('profile', [normal_user_controller::class, 'edt_profile'])->name('profile_form');
Route::post('/profile/change-password', [normal_user_controller::class, 'changePassword'])->name('profile.change_password');


Route::get('/all-products', function () {
    return view('products');
});

Route::get('/city-bikes', function () {
    return view('city_bikes');
});

Route::get('/mountain-bikes', function () {
    return view('mtb_bikes');
});

Route::get('/EV-bikes', function () {
    return view('EV_bikes');
});

Route::get('/accessories', function () {
    return view('accessories');
});

Route::get('/order_history', function () {
    return view('order-history');
});

Route::get('/view_product', function () {
    return view('view_product');
});
Route::post('/view_product', [normal_user_controller::class, 'review_form'])->name('review_form');

// Route::view('/forgot-password', 'forgot_password')->name('forgot_password_view');
// Route::post('/forgot-password', [normal_user_controller::class, 'validate_mail_forgot_pass'])->name('forgot_password');

Route::get('/contact', function () {
    return view('contact_us');
});

Route::post('/contact', [normal_user_controller::class, 'Contect_us_store'])->name('contact.store');



// Admin Routes

// --------------------------------------------
use App\Http\Controllers\Admin_validation_Controller;

Route::get('/admin/master-nav', function () {
    return view('admin/master_nav');
});

// Route::get('/admin/admin_user', function () {
//     return view('Admin.Admin_user');
// });

Route::get('/admin/index', function () {
    return view('Admin.index');
});

Route::get('/admin/categories', function () {
    return view('Admin.Admin_Add_Categories');
});

Route::get('/admin/Add_Offer', function () {
    return view('Admin.Admin_Add_Offer');
});

// Route::get('/admin/order', function () {
//     return view('Admin.Admin_Order');
// });

Route::get('/admin/Add_Products', function () {
    return view('Admin.Admin_Add_Products');
});

Route::get('/admin/profile', function () {
    return view('Admin.Admin_Profile');
});

Route::get('/admin/cart', function () {
    return view('Admin.Admin_Cart');
});

Route::get('/admin/review', function () {
    return view('Admin.Admin_Review');
});

Route::get('/admin/city_bikes', function () {
    return view('Admin.City_Bikes');
});

Route::get('/admin/Mountain_Bikes', function () {
    return view('Admin.Mountains_Bikes');
});

Route::get('/admin/Electric_Bikes', function () {
    return view('Admin.Electric_Bikes');
});

Route::get('/admin/Accessories', function () {
    return view('Admin.Accessories');
});


Route::get('/admin/admin_user', [Admin_Controller::class, 'index'])->name('users.index');
Route::post('/admin/admin_user', [Admin_Controller::class, 'add_user'])->name('users.store');
Route::post('/admin/admin_user/update/{id}', [Admin_Controller::class, 'update_user'])->name('users.update');


// Route::get('/products/update', [Admin_Controller::class, 'update'])->name('products.update');
Route::post('/admin/products/update', [Admin_Controller::class, 'update_products'])->name('products.update');
Route::post('/admin/add_product', [Admin_Controller::class, 'add_product'])->name('products.add');
Route::post('/admin/Add_Offer', [Admin_Controller::class, 'add_offer'])->name('offers.store');

Route::post('/admin/categories', [Admin_Controller::class, 'add_categories'])->name('categories.store');
Route::post('/admin/categories/update', [Admin_Controller::class, 'update_categories'])->name('categories.update');


Route::post('/admin/orders', [Admin_Controller::class, 'add_order'])->name('orders.store');
Route::put('/admin/orders', [Admin_Controller::class, 'update_order'])->name('orders.update');
Route::get('/admin/orders', [Admin_Controller::class, 'order_index'])->name('orders.index');

Route::post('admin/city_bike/update/{id}', [Admin_Controller::class, 'update_products'])->name('bikes.update');

Route::post('admin/Electric_Bikes/update/{id}', [Admin_Controller::class, 'update_products'])->name('bikes.update');

Route::post('admin/Mountains_Bikes/update/{id}', [Admin_Controller::class, 'update_products'])->name('bikes.update');

Route::post('admin/Accessories/update/{id}', [Admin_Controller::class, 'update_products'])->name('bikes.update');

Route::get('/admin/profile', [Admin_Controller::class, 'profile_index'])->name('profile.show');
Route::get('/admin/profile/update', [Admin_Controller::class, 'update_profiles'])->name('profile.update');

Route::post('/admin/offers/add', [Admin_Controller::class, 'add_offer'])->name('offer.add');
Route::post('/admin/offers/update', [Admin_Controller::class, 'update_offer'])->name('offer.update');
