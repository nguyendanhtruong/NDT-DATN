<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

/*
|--------------------------------------------------------------------------
| CONTROLLERS (CLIENT)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\{
    HomeController,
    ProductController,
    CartController,
    CheckoutController,
    OrderController,
    ProfileController,
    BlogController
};

use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController
};

/*
|--------------------------------------------------------------------------
| CONTROLLERS (ADMIN)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\{
    DashboardController,
    ProductController as AdminProductController,
    ProductImageController,   // ⭐ THÊM
    CategoryController,
    BrandController,
    OrderController as AdminOrderController,
    UserController,
    StockController,
    PurchaseOrderController,
    SupplierController,
    InvoiceController,
    ReviewController,
    BlogController as AdminBlogController,
    SliderController
};

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

/*
|--------------------------------------------------------------------------
| AUTH – GUEST
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/forgot-password', fn () => view('auth.forgot-password'))
        ->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    })->name('password.email');

    Route::get('/reset-password/{token}', function (string $token, Request $request) {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email')
        ]);
    })->name('password.reset');

    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password)
                ])->setRememberToken(Str::random(60));

                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    })->name('password.update');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| USER (AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('cart');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/update/{cart}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/remove/{cart}', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/clear', [CartController::class, 'clear'])->name('cart.clear');
    });

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');

    Route::resource('orders', OrderController::class)
        ->only(['index','show','store']);

    Route::get('/order-success', fn () => view('client.checkout.success'))
        ->name('orders.success');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| ADMIN (AUTH + ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // PRODUCTS
        Route::resource('products', AdminProductController::class);

        // ⭐ XOÁ ẢNH PHỤ SẢN PHẨM
        Route::delete(
            'products/images/{image}',
            [ProductImageController::class, 'destroy']
        )->name('products.images.destroy');

        // CATEGORIES / BRANDS
        Route::resource('categories', CategoryController::class);
        Route::resource('brands', BrandController::class);

        // REVIEWS
        Route::resource('reviews', ReviewController::class)
            ->only(['index','show','update','destroy']);

        // ORDERS / INVOICES
        Route::resource('orders', AdminOrderController::class)
            ->only(['index','show','update']);

        Route::resource('invoices', InvoiceController::class)
            ->only(['index','show','store']);

        // SUPPLIERS / PURCHASE
        Route::resource('suppliers', SupplierController::class);
        Route::resource('purchase-orders', PurchaseOrderController::class);

        // STOCK
        Route::resource('stock', StockController::class)
            ->only(['index']);
  // ⭐ LỊCH SỬ KHO THEO SẢN PHẨM (BỔ SUNG)
        Route::get(
            'stock/{product}/history',
            [StockController::class, 'history']
        )->name('stock.history');

        // BLOG / SLIDER / USERS
        Route::resource('blogs', AdminBlogController::class);
        Route::resource('sliders', SliderController::class);

        Route::resource('users', UserController::class)
            ->only(['index','show','update']);
    });

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(fn () => redirect()->route('home'));
