<?php

use App\Http\Middleware\LoginMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\BrandsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FooterExpressController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\ProductCommentsController;
use App\Http\Controllers\CartsController;
use App\Http\Controllers\ContactUsCommentsController;

// Route::get('/', function () {
//     return view('home');
// });

Route::group([
    'prefix' => 'cart',
    'controller' => CartsController::class,
    'as' => 'cart.'
], function () {
    Route::get('/', 'list')->name('list');
});
Route::get('/checkout/cities/{province}', [UserController::class, 'getCities'])->name('checkout.cities');

use App\Http\Controllers\AddressController;

Route::post('/address/store', [AddressController::class, 'store'])
    ->middleware([LoginMiddleware::class])
    ->name('address.store');

Route::post('/checkout/continue', [UserController::class, 'continueCheckout'])
    ->middleware(UserMiddleware::class)
    ->name('checkout.continue');

Route::get('/bitpay/callback', [UserController::class, 'bitpayCallback'])
    ->name('bitpay.callback');

Route::get('/payment/bitpay/callback', [UserController::class, 'bitpayCallback'])
    ->name('bitpay.callback');

Route::get("/" , [HomeController::class , "index"])->name('home');
Route::any('search', [HomeController::class, 'search'])->name('search');
Route::any('filter', [HomeController::class, 'filter'])->name('filter');
Route::any('filterBrand', [HomeController::class, 'filterBrand'])->name('filterBrand');
Route::post('/send_code', [UserController::class, 'send_code'])->name('send_code');
Route::post('/removeActivationCode', [UserController::class, 'removeActivationCode'])->name('removeActivationCode');
Route::get('/forget_password', [UserController::class, 'forget_password'])->name('forget_password');
Route::post('/set_password', [UserController::class, 'set_password'])->name('set_password');
Route::get('/reset_password/{user}', [UserController::class, 'reset_password'])->name('reset_password');
Route::post('/loginWithActivationCode', [UserController::class, 'loginWithActivationCode'])->name('loginWithActivationCode');

// Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [UserController::class, 'login'])->name('login')->middleware([LoginMiddleware::class]);
Route::get('/signup', [UserController::class, "create"])->name('signup')->middleware([LoginMiddleware::class]);
Route::post('/check', [UserController::class, "checkAuth"])->name('checkAuth');


Route::get('/checkout', [UserController::class, 'checkout'])
    ->middleware(UserMiddleware::class)
    ->name('checkout');

Route::group([
    'prefix' => 'users',
    'controller' => UserController::class,
    'as' => 'user.',
    'middleware' => [UserMiddleware::class]
], function () {
    Route::post("/store", "store")->name('store')->withoutMiddleware([UserMiddleware::class]);
    Route::post("/check", "check")->name('check')->withoutMiddleware([UserMiddleware::class]);
    Route::post('/checkUserPopup', 'checkUserPopup')->name('checkUserPopup')->withoutMiddleware([UserMiddleware::class]);
    Route::get('/forgetPassword', 'forget_password')->name('forgetPassword')->withoutMiddleware([UserMiddleware::class]);
    Route::get('/signup', 'signup')->name('signup');
    Route::get("/logout", "logout")->name('logout');
    Route::get("/", "index")->name('list');
    Route::get("/panel/{user}", "panel")->name('panel');
    Route::get('/profile/{user?}', 'profile')->name('profile');
    Route::get('/show/{user}', 'show')->name('show');
    Route::get("/edit/{user}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{user}", "delete")->name('delete');
    Route::get('/compelete', 'compelete_form')->name('compelete_form');
    Route::post('/save', 'save')->name('save');
    Route::get('/setting', 'setting')->name('setting');
    Route::post('/set', 'set')->name('set');
    route::post('/set_order', 'set_order')->name('set_order');
    Route::get('/create_user', 'create_user')->name('create_user');
    Route::post('/store_user', 'store_user')->name('store_user');
});

Route::group([
    'prefix' => 'brands',
    'controller' => BrandsController::class,
    'as' => 'brand.',
], function () {
    // Route::get("/create" , "create")->name('brandCreate');
    Route::get("/create" , "create")->name('brandCreate');
    Route::post("/store", "store")->name('store');
    Route::get("/index", "index")->name('list');
    Route::get("/edit/{brand}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{brand}", "delete")->name('delete');
});


Route::group([
    'prefix' => 'expresses',
    'controller' => FooterExpressController::class,
    'as' => 'express.',
], function () {
    Route::get("/create" , "create")->name('expressCreate');
    Route::post("/store", "store")->name('store');
    Route::get("/index", "index")->name('list');
    Route::get("/edit/{express}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{express}", "delete")->name('delete');
});

Route::group([
    'prefix' => 'footerColumn',
    'controller' => FooterController::class,
    'as' => 'footer.',
], function () {
    Route::get("/create" , "create")->name('footerCreate');
    Route::post("/store", "store")->name('store');
    Route::get("/index", "index")->name('list');
    Route::get("/edit/{footer}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{footer}", "delete")->name('delete');
});

Route::group([
    'prefix' => 'categories',
    'controller' => CategoryController::class,
    'as' => 'category.',
], function () {
    Route::get("/create" , "create")->name('create');
    Route::post("/store", "store")->name('store');
    Route::get("/index", "index")->name('list');
    Route::get("/show/{category}", "show")->name('show');
    Route::get("/edit/{category}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{category}", "delete")->name('delete');
    Route::get("/productList/{category}", "proList")->name('proList');
});

Route::group([
    'prefix' => 'products',
    'controller' => ProductController::class,
    'as' => 'product.',
], function () {
    Route::get("/create" , "create")->name('create');
    Route::post("/store", "store")->name('store');
    Route::get("/index", "index")->name('list');
    Route::get("/show/{product}", "show")->name('show');
    Route::get("/edit/{product}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{product}", "delete")->name('delete');
});

Route::group([
    'prefix' => 'siteSettings',
    'controller' => SettingController::class,
    'as' => 'setting.',
], function () {
    Route::get('/createLogo', 'createLogo')->name('createLogo');
    Route::post('/upsertLogo', 'upsertLogo')->name('upsertLogo');
    Route::get('/createDescription', 'createDescription')->name('createDescription');
    Route::post('/updateDescription', 'upsertDescription')->name('upsertDescription');
    Route::get('/createHeroBannerRight', 'createHeroBannerRight')->name('createHeroBannerRight');
    Route::post('/updateHeroBannerRight', 'upsertHeroBannerRight')->name('upsertHeroBannerRight');
    Route::get('/createHeroBannerLeft', 'createHeroBannerLeft')->name('createHeroBannerLeft');
    Route::post('/updateHeroBannerLeft', 'upsertHeroBannerLeft')->name('upsertHeroBannerLeft');
});


Route::group([
    'prefix' => 'sliders',
    'controller' => SliderController::class,
    'as' => 'slider.',
], function () {
    Route::get("/create", "create")->name('sliderCreate');
    Route::post("/store", "store")->name('store');
    Route::get("/index", "index")->name('list');
    Route::get("/edit/{slider}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{slider}", "delete")->name('delete');
});
Route::group([
    'prefix' => 'contactUs',
    'controller' => ContactUsController::class,
    'as' => 'contactUs.',
], function () {
    Route::get("/create", "create")->name('create');
    Route::post("/store", "store")->name('store');
    Route::get("/index", "index")->name('list');
    Route::get("/edit/{contact}", "edit")->name('edit');
    Route::post("/update", "update")->name('update');
    Route::get("/delete/{contact}", "delete")->name('delete');
    Route::get('/userIndex' , 'userIndex')->name('userIndex');
    Route::get('/commentList' , 'commentList')->name('commentList');
    Route::get('/single/{user_id}' , 'single')->name('single');
});
Route::group([
    'prefix' => 'contactUsComments',
    'controller' => ContactUsCommentsController::class,
    'as' => 'comment.',
], function () {
    Route::post("/store", "store")->name('store');

});
Route::group([
    'prefix' => 'productComments',
    'controller' => ProductCommentsController::class,
    'as' => 'proComment.',
], function () {
    Route::post("/store/{product_id}", "store")->name('store');

});
