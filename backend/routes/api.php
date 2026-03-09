<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\{BrandController, CategoryController, CompareController, ContactController, HomeController, OfferController, ProductController, ReviewController, SearchController, ShopController, SubCategoryController, TopSaleController};
use App\Http\Controllers\Api\Layouts\{SettingsController, SidebarController};
use App\Http\Controllers\Api\Users\{CartController, CheckoutController, OrderController, OrderItemController, UserController};

Route::name('api.')->group(function () {
    Route::prefix('/home')->name('home.')->controller(HomeController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/offers', 'getOffer')->name('offers');
        Route::get('/categories', 'getCategory')->name('categories');
        Route::get('/navbar', 'getNavbar')->name('navbar');
    });
    
    Route::get('/site-settings', [SettingsController::class, '__invoke'])->name('settings');
    Route::get('/sidebar', [SidebarController::class, 'index'])->name('sidebar');
    Route::post('/contacts', [ContactController::class, '__invoke'])->name('contacts');
    Route::post('/compare', [CompareController::class, '__invoke'])->name('compare');
    Route::get('/search/{keyword}', [SearchController::class, 'index'])->name('search')->where('keyword', '[A-Za-z0-1]+');
    Route::get('/shop', [ShopController::class, '__invoke'])->name('shop');
    Route::get('/categories/{slug}', [CategoryController::class, '__invoke'])->name('categories');
    Route::get('/sub-categories/{slug}', [SubCategoryController::class, '__invoke'])->name('subCategories');
    Route::get('/brands/{slug}', [BrandController::class, '__invoke'])->name('brands');
    Route::get('/offers/{slug}', [OfferController::class, '__invoke'])->name('offers');
    Route::get('/sales', [TopSaleController::class, '__invoke'])->name('sales');
    Route::get('/products/{slug}', [ProductController::class, 'index'])->name('products.show');
    Route::get('/products/view-count/{id}', [ProductController::class, 'productViewCount'])->name('products.viewCount')->whereNumber('id');
    
    Route::middleware('auth:sanctum')->get('/user', fn(Request $request) => $request->user());
    
    Route::middleware('auth:sanctum')->prefix('/users')->name('users.')->group(function () {
        Route::prefix('/cart')->name('cart.')->controller(CartController::class)->group(function () {
            Route::get('/{id}', 'inbox')->whereNumber('id');
            Route::delete('/{id}', 'destroy')->name('destroy')->whereNumber('id');
            Route::get('/{cartId}/{productId}/{qty}', 'update')->name('update')->where(['cartId' => '[0-9]+', 'productId' => '[0-9]+', 'qty' => '[0-9]+']);
            Route::get('/count/{userId}', 'count')->name('count')->whereNumber('userId');
            Route::get('/coupon/{code}', 'getCoupon')->name('coupon')->where('code', '[A-Za-z0-1]+');
            Route::get('/add/{userId}/{productId}', 'add')->name('add')->where(['userId' => '[0-9]+', 'productId' => '[0-9]+']);
        });

        Route::post('/review', [ReviewController::class, 'store'])->name('review');
        Route::get('/checkout/{id}', [CheckoutController::class, 'inbox'])->name('checkout.inbox')->whereNumber('id');
        Route::post('/checkout/{id}', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder')->whereNumber('id');
        
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/{id}', [OrderController::class, '__invoke'])->whereNumber('id');
            Route::get('/{id}/items', [OrderItemController::class, '__invoke'])->name('items')->whereNumber('id');
            Route::get('/{id}/pay', [CheckoutController::class, 'payOrder'])->name('pay')->whereNumber('id');
        });

        Route::prefix('profiles')->name('profiles.')->controller(UserController::class)->group(function () {
            Route::get('/{id}', 'index')->whereNumber('id');
            Route::put('/{id}', 'update')->name('update')->whereNumber('id');
            Route::post('/create', 'create')->name('create');
        });
    });
});