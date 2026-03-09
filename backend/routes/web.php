<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\DashboardController;
use App\Http\Livewire\Products\{ProductsController, ProductsCreateController, ProductsUpdateController, BrandsController, BrandsCreateController, BrandsUpdateController, TagsController, TagsCreateController, AttributesController, AttributesCreateController};
use App\Http\Livewire\Categories\{CategoriesController, CategoriesCreateController, CategoriesUpdateController, SectionsController, SectionsCreateController, SectionsUpdateController, SubCategoriesController, SubCategoriesCreateController, SubCategoriesUpdateController};
use App\Http\Livewire\Editors\{EditorsController, EditorsCreateController, EditorsUpdateController};
use App\Http\Livewire\Orders\{OrdersController, OrdersUpdateController};
use App\Http\Livewire\Reports\{BrandedProductsReportController, CategorizedProductsReportController, CouponsReportController, CustomersOrderReportController, ProductsPurchaseReportController, ProductsStockReportController, ProductsViewReportController, SalesReportController, SearchReportController, ShippingReportController};
use App\Http\Livewire\Contacts\{ContactUsController, ContactUsReplyController};
use App\Http\Livewire\Settings\{GeneralController, MailController};
use App\Http\Livewire\Settings\Coupons\{CouponsController, CouponsCreateController, CouponsUpdateController};
use App\Http\Livewire\Settings\Offers\{OffersController, OffersCreateController, OffersUpdateController};
use App\Http\Livewire\Settings\Shipping\{MethodsController, MethodsCreateController, MethodsUpdateController};
use App\Http\Livewire\{UsersController, ProfileController};
use App\Repositories\Payments\StripeRepository;

Route::middleware('auth:editor')->name('web.')->group(function () {
    Route::get('/', DashboardController::class)->name('home');

    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/', ProductsController::class)->name('index');
        Route::get('/create', ProductsCreateController::class)->name('create');
        Route::get('/{id}/edit', ProductsUpdateController::class)->name('update')->whereNumber('id');
    });

    Route::prefix('brands')->name('brands.')->group(function () {
        Route::get('/', BrandsController::class)->name('index');
        Route::get('/create', BrandsCreateController::class)->name('create');
        Route::get('/{id}/edit', BrandsUpdateController::class)->name('update')->whereNumber('id');
    });

    Route::prefix('tags')->name('tags.')->group(function () {
        Route::get('/', TagsController::class)->name('index');
        Route::get('/create', TagsCreateController::class)->name('create');
    });

    Route::prefix('attributes')->name('attributes.')->group(function () {
        Route::get('/', AttributesController::class)->name('index');
        Route::get('/create', AttributesCreateController::class)->name('create');
    });

    Route::prefix('sections')->name('sections.')->group(function () {
        Route::get('/', SectionsController::class)->name('index');
        Route::get('/create', SectionsCreateController::class)->name('create');
        Route::get('/{id}/edit', SectionsUpdateController::class)->name('update')->whereNumber('id');
    });

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', CategoriesController::class)->name('index');
        Route::get('/create', CategoriesCreateController::class)->name('create');
        Route::get('/{id}/edit', CategoriesUpdateController::class)->name('update')->whereNumber('id');
    });

    Route::prefix('sub-categories')->name('subCategories.')->group(function () {
        Route::get('/', SubCategoriesController::class)->name('index');
        Route::get('/create', SubCategoriesCreateController::class)->name('create');
        Route::get('/{id}/edit', SubCategoriesUpdateController::class)->name('update')->whereNumber('id');
    });

    Route::middleware('can:isAdmin')->prefix('editors')->name('editors.')->group(function () {
        Route::get('/', EditorsController::class)->name('index');
        Route::get('/{id}/edit', EditorsUpdateController::class)->name('update')->whereNumber('id');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', OrdersController::class)->name('index');
        Route::get('/{id}/edit', OrdersUpdateController::class)->name('update')->whereNumber('id');
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/brand-products', BrandedProductsReportController::class)->name('brand.products');
        Route::get('/categorized-products', CategorizedProductsReportController::class)->name('categorized.products');
        Route::get('/coupons', CouponsReportController::class)->name('coupons');
        Route::get('/customers-order', CustomersOrderReportController::class)->name('customers.order');
        Route::get('/products-purchase', ProductsPurchaseReportController::class)->name('products.purchase');
        Route::get('/products-stock', ProductsStockReportController::class)->name('products.stock');
        Route::get('/products-view', ProductsViewReportController::class)->name('products.view');
        Route::get('/sales', SalesReportController::class)->name('sales');
        Route::get('/search', SearchReportController::class)->name('search');
        Route::get('/shipping', ShippingReportController::class)->name('shipping');
    });

    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', ContactUsController::class)->name('index');
        Route::get('/{id}/reply', ContactUsReplyController::class)->name('reply')->whereNumber('id');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/general', GeneralController::class)->name('general');

        Route::prefix('coupons')->name('coupons.')->group(function () {
            Route::get('/', CouponsController::class)->name('index');
            Route::get('/create', CouponsCreateController::class)->name('create');
            Route::get('/{id}/edit', CouponsUpdateController::class)->name('update')->whereNumber('id');
        });

        Route::prefix('offers')->name('offers.')->group(function () {
            Route::get('/', OffersController::class)->name('index');
            Route::get('/create', OffersCreateController::class)->name('create');
            Route::get('/{id}/edit', OffersUpdateController::class)->name('update')->whereNumber('id');
        });

        Route::prefix('shipping-methods')->name('shippingMethods.')->group(function () {
            Route::get('/', MethodsController::class)->name('index');
            Route::get('/create', MethodsCreateController::class)->name('create');
            Route::get('/{id}/edit', MethodsUpdateController::class)->name('update')->whereNumber('id');
        });

        Route::get('/offer', OffersController::class)->name('offer');
    });

    Route::get('/users', UsersController::class)->name('users');
    Route::get('/profile/{id}', ProfileController::class)->name('profile')->whereNumber('id');
});

require __DIR__ . '/backendAuth.php';

Route::get('payment/success', [StripeRepository::class, 'success'])->name('payment.success');
Route::get('payment/cancel', [StripeRepository::class, 'cancel'])->name('payment.cancel');