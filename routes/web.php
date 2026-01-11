<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CafeteriaController;
use App\Http\Controllers\CartController;

use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Vendor\MenuController as VendorMenuController;
use App\Http\Controllers\Vendor\CategoryController as VendorCategoryController;
use App\Http\Controllers\Vendor\CafeteriaController as VendorCafeteriaController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Home (Login Required)
|--------------------------------------------------------------------------
*/
Route::get('/', [CafeteriaController::class, 'index'])
    ->middleware('auth','vendor.cafeteria')
    ->name('home');

/*
|--------------------------------------------------------------------------
| Cafeteria & Menu (Customer view)
|--------------------------------------------------------------------------
*/
Route::get('/cafeterias/{id}', [CafeteriaController::class, 'show'])
    ->middleware('auth')
    ->name('cafeterias.show');

/*
|--------------------------------------------------------------------------
| Profile (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Cart & Checkout (Customer)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/cart/add/{id}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/checkout', [CartController::class, 'checkout'])
        ->name('checkout');
    
     Route::post('/cart/remove/{id}', [CartController::class, 'remove'])
    ->middleware(['auth', 'role:customer'])
    ->name('cart.remove');
});

/*
| Customer Orders
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/orders', function () {
        return view('customer.orders');
    })->name('orders');
});


Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/reviews/create/{menuItem}', [ReviewController::class, 'create'])
        ->name('reviews.create');

    Route::post('/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');
});
Route::post('/orders/{order}/cancel',
    [\App\Http\Controllers\OrderController::class, 'cancel']
)->middleware(['auth', 'role:customer'])
 ->name('orders.cancel');


/*
|--------------------------------------------------------------------------
| Vendor Cafeteria (CREATE ONCE – NO vendor.cafeteria middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:vendor'])->group(function () {
    Route::get('/vendor/cafeteria/create', [VendorCafeteriaController::class, 'create'])
        ->name('vendor.cafeteria.create');

    Route::post('/vendor/cafeteria', [VendorCafeteriaController::class, 'store'])
        ->name('vendor.cafeteria.store');
});

/*
|--------------------------------------------------------------------------
| Vendor Routes (Require Cafeteria)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:vendor', 'vendor.cafeteria'])->group(function () {

    // Vendor Orders
    Route::get('/vendor/orders', [VendorOrderController::class, 'index'])
        ->name('vendor.orders');

    Route::patch('/vendor/orders/{order}/status',
        [VendorOrderController::class, 'updateStatus']
    )->name('vendor.orders.updateStatus');

    // Vendor Menu
    Route::get('/vendor/menu', [VendorMenuController::class, 'index'])
        ->name('vendor.menu');

    Route::get('/vendor/menu/create', [VendorMenuController::class, 'create'])
        ->name('vendor.menu.create');

    Route::post('/vendor/menu', [VendorMenuController::class, 'store'])
        ->name('vendor.menu.store');

    Route::get('/vendor/menu/{item}/edit', [VendorMenuController::class, 'edit'])
        ->name('vendor.menu.edit');

    Route::patch('/vendor/menu/{item}', [VendorMenuController::class, 'update'])
        ->name('vendor.menu.update');

    Route::delete('/vendor/menu/{item}', [VendorMenuController::class, 'destroy'])
        ->name('vendor.menu.destroy');

    Route::patch('/vendor/menu/{item}/toggle',
        [VendorMenuController::class, 'toggleStatus']
    )->name('vendor.menu.toggle');

  


});

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
