<?php

use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\DiscountCodeController;
use App\Http\Controllers\admin\HomeController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\PageController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\ShippingController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\TempImagesController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ShopController;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Front-End / Customer Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontController::class, 'index'])->name('front.home');

// Fallback route for Laravel auth middleware - redirects to namespaced account login
Route::get('/login', function () {
    return redirect()->route('account.login');
})->name('login');

// Customer Account Routes Group
Route::group(['prefix' => 'account'], function() {

    // Guest Customer Routes
    Route::group(['middleware' => 'guest'], function() {
        Route::get('/login', [AuthController::class, 'login'])->name('account.login');
        Route::get('/register', [AuthController::class, 'register'])->name('account.register');
        Route::post('/process-register', [AuthController::class, 'ProcessRegister'])->name('account.processRegister');
        Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('account.authenticate');

         //for forget password
        Route::get('/forget-password', [AuthController::class, 'showForgetPasswordForm'])->name('account.forgetPassword');

        //for process forget password
        Route::post('/process-forget-password', [AuthController::class, 'processForgetPassword'])->name('account.processForgetPassword');

        // Link landing screen action (Where token parameter checks map against)
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('account.resetPassword');
    });
    // Form action processing execution link mapping
Route::post('/account/reset-password', [AuthController::class, 'processResetPassword'])->name('account.processResetPassword');

    // Authenticated Customer Routes
    Route::group(['middleware' => 'auth'], function() {
        Route::get('/profile', [AuthController::class, 'profile'])->name('account.profile');
        //for update profile
        Route::post('/update-profile', [AuthController::class, 'updateProfile'])->name('account.updateProfile');
        //for update address
        Route::post('/update-address', [AuthController::class, 'updateAddress'])->name('account.updateAddress');

        //for change password
        Route::get('/change-password', [AuthController::class, 'ShowChangePasswordForm'])->name('account.changePassword');
        Route::post('/update-password', [AuthController::class, 'changePassword'])->name('account.updatePassword');


        Route::get('/logout', [AuthController::class, 'logout'])->name('account.logout');
        Route::get('/my-orders', [AuthController::class, 'orders'])->name('account.orders');
        Route::get('/order/{id}', [AuthController::class, 'orderDetail'])->name('account.orderDetail');
        //for wishlist page show in frontend for user
        Route::get('/wishlist', [AuthController::class, 'wishlist'])->name('account.wishlist');





        //for removing product from wishlist
        Route::post('/remove-product-from-wishlist', [AuthController::class, 'removeFromWishlist'])->name('account.removeFromWishlist');
    });
});


//for wishlist page show in frontend for user
Route::Post('/add-to-wishlist', [FrontController::class, 'addToWishlist'])->name('front.addToWishlist');
//for pages show in frontend
Route::get('/page/{slug}', [FrontController::class, 'page'])->name('front.page');

//for sent email from contact us page
Route::post('/send-contact-email', [FrontController::class, 'sendContactEmail'])->name('front.sendContactEmail');


// Shop & Product Detail Routes
Route::get('/shop/{categorySlug?}/{subCategorySlug?}', [ShopController::class, 'index'])->name('front.shop');
Route::get('/product/{slug}', [ShopController::class, 'product'])->name('front.product_details');

//for ratings
Route::post('/submit-rating/{id}', [ShopController::class, 'submitRating'])->name('front.submitRating');

// Cart & Checkout Process Routes
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('front.addToCart');
Route::get('/cart', [CartController::class, 'cart'])->name('front.cart');
Route::post('/update-cart', [CartController::class, 'updateCart'])->name('front.updateCart');
Route::post('/delete-cart-item', [CartController::class, 'deleteItem'])->name('front.deleteCartItem');
Route::get('/checkout', [CartController::class, 'checkout'])->name('front.checkout');
Route::post('/process-checkout', [CartController::class, 'processCheckout'])->name('front.processCheckout');
Route::get('/thank-you/{orderId}', [CartController::class, 'thankYou'])->name('front.thankyou');
Route::post('/get-shipping-charge', [CartController::class, 'getOrderSummary'])->name('front.getShippingCharge');

// Coupon & Discount System Routes
Route::post('/apply-discount-code', [CartController::class, 'applyDiscountCode'])->name('front.applyDiscountCode');
Route::post('/remove-discount-code', [CartController::class, 'removeDiscountCode'])->name('front.removeDiscountCode');

// General Global Utility Route
Route::get('/getSlug', function(Request $request){
    $slug = '';
    if(!empty($request->title)){
        $slug = Str::slug($request->title);
    }
    return response()->json(['status' => true, 'slug' => $slug]);
})->name('getSlug');


/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/

// Public Admin Access Routes (Login Only)
Route::group(['prefix' => 'admin'], function() {
    Route::get('/login', [AdminLoginController::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
});

// Protected Admin Panel Routes (Requires Admin Guard Auth)
Route::group(['prefix' => 'admin', 'middleware' => 'auth:admin'], function() {

    // Dashboard & Session Management
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

    // Categories Sub-module
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{id}/destroy', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Sub-Categories Sub-module
    Route::get('/sub-categories', [SubCategoryController::class, 'index'])->name('admin.sub_categories.index');
    Route::get('/sub-categories/create', [SubCategoryController::class, 'create'])->name('admin.sub_categories.create');
    Route::post('/sub-categories/store', [SubCategoryController::class, 'store'])->name('admin.sub_categories.store');
    Route::get('/sub-categories/{id}/edit', [SubCategoryController::class, 'edit'])->name('admin.sub_categories.edit');
    Route::put('/sub-categories/{id}', [SubCategoryController::class, 'update'])->name('admin.sub_categories.update');
    Route::delete('/sub-categories/{id}/destroy', [SubCategoryController::class, 'destroy'])->name('admin.sub_categories.destroy');

    // Products Management Sub-module
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}/destroy', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    //

    //for show product ratings in admin page
    Route::get('/ratings', [ProductController::class, 'product_ratings'])->name('admin.products.ratings');

    //for change status of product ratings in admin page
    Route::post('/change-rating-status', [ProductController::class, 'changeRatingStatus'])->name('admin.products.changeRatingStatus');


    // Product Relationship Utilities
    Route::get('/related-products', [ProductController::class, 'relatedProducts'])->name('products.related_products');
    Route::get('/get-sub-categories', [App\Http\Controllers\admin\ProductSubCategoryController::class, 'index'])->name('admin.get_sub_categories');

    // Image Handling Mechanics
    Route::post('/products/upload-images', [App\Http\Controllers\admin\ProductController::class, 'upload'])->name('admin.products.upload_images');
    Route::post('/upload-images', [TempImagesController::class, 'create'])->name('temp-upload-create');
    Route::delete('/products/images/{id}/destroy', [ProductController::class, 'destroyImage'])->name('admin.products.images.destroy');

    // Shipping Matrix Configurations
    Route::get('/shipping/create', [ShippingController::class, 'create'])->name('admin.shipping.create');
    Route::post('/shipping/store', [ShippingController::class, 'store'])->name('admin.shipping.store');
    Route::get('/shipping/{id}/edit', [ShippingController::class, 'edit'])->name('admin.shipping.edit');
    Route::put('/shipping/{id}', [ShippingController::class, 'update'])->name('admin.shipping.update');
    Route::delete('/shipping/{id}/destroy', [ShippingController::class, 'destroy'])->name('admin.shipping.destroy');

    // Promotional System & Coupons
    Route::get('/discount-codes', [DiscountCodeController::class, 'index'])->name('admin.discount_codes.list');
    Route::get('/discount-codes/create', [DiscountCodeController::class, 'create'])->name('admin.discount_codes.create');
    Route::post('/discount-codes/store', [DiscountCodeController::class, 'store'])->name('admin.discount_codes.store');
    Route::get('/discount-codes/{id}/edit', [DiscountCodeController::class, 'edit'])->name('admin.discount_codes.edit');
    Route::put('/discount-codes/{id}', [DiscountCodeController::class, 'update'])->name('admin.discount_codes.update');
    Route::delete('/discount-codes/{id}/destroy', [DiscountCodeController::class, 'destroy'])->name('admin.discount_codes.destroy');

    // Banner Settings Sub-module
    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
    Route::get('/banners/create', [BannerController::class, 'create'])->name('banners.create');
    Route::post('/banners/store', [BannerController::class, 'store'])->name('banners.store');
    Route::get('/banners/{id}/edit', [BannerController::class, 'edit'])->name('banners.edit');
    Route::put('/banners/{id}', [BannerController::class, 'update'])->name('banners.update');
    Route::delete('/banners/{id}/destroy', [BannerController::class, 'destroy'])->name('banners.destroy');


    //for admin orders page
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'detail'])->name('admin.orders.detail');
    Route::post('/orders/{id}/change-status', [OrderController::class, 'changeOrderStatus'])->name('admin.orders.change_order_status');
    //for sending invoice email to customer or admin
    Route::post('/orders/{id}/send-invoice-email', [OrderController::class, 'sendInvoiceEmail'])->name('admin.orders.send_invoice_email');


   // For admin users management
Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
// For create user
Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
// For edit user
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
Route::post('/users/{id}', [UserController::class, 'update'])->name('admin.users.update'); // Handles the update
// For delete user
Route::delete('/users/{id}/destroy', [UserController::class, 'destroy'])->name('admin.users.destroy');

//for admin pages management
Route::get('/pages', [PageController::class, 'index'])->name('admin.pages.index');
Route::get('/pages/create', [PageController::class, 'create'])->name('admin.pages.create');
Route::post('/pages/store', [PageController::class, 'store'])->name('admin.pages.store');
Route::get('/pages/{id}/edit', [PageController::class, 'edit'])->name('admin.pages.edit');
Route::put('/pages/{id}', [PageController::class, 'update'])->name('admin.pages.update');
Route::delete('/pages/{id}/destroy', [PageController::class, 'destroy'])->name('admin.pages.destroy');

//for admin settings change password
Route::get('/settings/change-password', [SettingsController::class, 'showChangePasswordForm'])->name('admin.change_password');
Route::post('/settings/change-password', [SettingsController::class, 'changePassword'])->name('admin.update_password');
});
