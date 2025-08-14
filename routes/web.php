<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;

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
// Default Laravel routes for authentication
Auth::routes();


Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Public Routes
Route::get('/', function () {
    return view('welcome', [
        'products' => \App\Models\Product::with('category')->get(),
        'categories' => \App\Models\Category::all()
    ]);
})->name('home');
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');
});


Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
   
      Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout')
    ->middleware('auth');

  
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');


Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');


Route::middleware(['auth', 'role:user'])->group(function () {
   
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

   
    Route::post('/orders/place', [OrderController::class, 'placeOrder'])->name('orders.place');
});


Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/receipt/{order}', [OrderController::class, 'receipt'])->name('orders.receipt');
Route::get('/orders/receipt/{order}/pdf', [OrderController::class, 'downloadPdf'])->name('orders.receipt.pdf');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/categories/{id}', [ProductController::class, 'showByCategory'])->name('products.byCategory');

Route::get('/products/category/{id}', [App\Http\Controllers\ProductController::class, 'showByCategory'])->name('products.category');


Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');

Route::post('/favourites/add/{product}', function (\App\Models\Product $product) {
    $favourites = session()->get('favourites', []);
    $favourites[$product->id] = $product->id;
    session()->put('favourites', $favourites);

    return back()->with('success', 'Product added to favorites!');
})->name('favourites.add');

Route::get('/favourites', function () {
    $favourites = session('favourites', []);
    $products = \App\Models\Product::whereIn('id', $favourites)->get();
    return view('favourites.index', compact('products'));
})->name('favourites.index');


Route::post('/favourites/toggle/{product}', function (\App\Models\Product $product) {
    $favourites = session('favourites', []);
    if (in_array($product->id, $favourites)) {
        $favourites = array_diff($favourites, [$product->id]);
    } else {
        $favourites[] = $product->id;
    }
    session(['favourites' => $favourites]);
    return back()->with('success', 'Favorite list updated!');
})->name('favourites.toggle');



Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
 
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::resource('users', UserController::class);
    
    Route::resource('categories', AdminCategoryController::class);
    
    Route::resource('products', AdminProductController::class)->except(['index']);
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products/filter', [AdminProductController::class, 'filter'])->name('products.filter');

    Route::get('/stock-management', [App\Http\Controllers\Admin\StockController::class, 'index'])->name('stock.index');
  
});
