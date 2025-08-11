<?php

use Illuminate\Support\Facades\Route;

// ✅ Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
// ✅ Admin Controllers
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminPublicUserController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminUserController;
/*
|--------------------------------------------------------------------------
| PUBLIC AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', [PublicAuthController::class, 'showLoginForm'])->name('public.login.form');
Route::post('/login', [PublicAuthController::class, 'login'])->name('public.login.submit');
Route::get('/register', [PublicAuthController::class, 'showRegisterForm'])->name('public.register.form');
Route::post('/register', [PublicAuthController::class, 'register'])->name('public.register.submit');
Route::post('/logout', [PublicAuthController::class, 'logout'])->name('public.logout');

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES (protected by is_public)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'Home_page'])->name('home');

Route::get('/contact', [HomeController::class, 'Contact_page'])->name('contact_page');



Route::middleware(['web', 'is_public'])->group(function () {
    Route::get('/profile', [PublicAuthController::class, 'show'])->name('profile');
    Route::put('/profile', [PublicAuthController::class, 'update'])->name('profile.update');
    Route::get('/shop', [HomeController::class, 'Shop_page'])->name('shop_page');
    Route::get('/category/{id}', [HomeController::class, 'showCategory'])->name('category_page');

    // ✅ USE THIS — this loads CartController@index
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // ✅ Cart actions
    Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout_page');
    Route::post('/place-order', [OrderController::class, 'store'])->name('place_order');
    Route::get('/my-orders', [PublicAuthController::class, 'myOrders'])->name('public.orders.index');
    Route::put('/cancel-order/{id}', [PublicAuthController::class, 'cancelOrder'])->name('cancel_order');
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::get('/admin/register', [AdminController::class, 'showRegisterForm'])->name('admin.register.form');
Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN PAGES (protected by is_admin)
|--------------------------------------------------------------------------
*/
Route::middleware('is_admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    //admin user
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    // ✅ Public user management
    Route::get('/publicuser', [AdminPublicUserController::class, 'index'])->name('admin.publicuser.index');
    Route::get('/publicuser/{id}/edit', [AdminPublicUserController::class, 'edit'])->name('admin.publicuser.edit');
    Route::put('/publicuser/{id}', [AdminPublicUserController::class, 'update'])->name('admin.publicuser.update');
    Route::delete('/publicuser/{id}', [AdminPublicUserController::class, 'destroy'])->name('admin.publicuser.destroy');

    // ✅ Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('admin.categories.show');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    

    // ✅ Products
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('admin.products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // ✅ Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('admin.orders.edit');
    Route::put('/orders/{order}', [AdminOrderController::class, 'update'])->name('admin.orders.update');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');
});