<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

/*
|--------------------------------------------------------------------------
| CLIENT CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\{
    HomeController,
    ProductController,
    CartController,
    CheckoutController,
    OrderController,
    ProfileController,
    BlogController,
    ReviewController as ClientReviewController,
    PageController,
    ContactController
};

use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController
};

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\{
    DashboardController,
    ProductController as AdminProductController,
    ProductImageController,
    CategoryController,
    BrandController,
    OrderController as AdminOrderController,
    UserController,
    StockController,
    PurchaseOrderController,
    SupplierController,
    InvoiceController,
    ReviewController as AdminReviewController,
    BlogController as AdminBlogController,
    SliderController,
    PageController as AdminPageController,
    ContactController as AdminContactController,
    ShippingController
};

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

/*
|--------------------------------------------------------------------------
| TRANG TĨNH (CMS)
|--------------------------------------------------------------------------
*/
Route::get('/gioi-thieu', [PageController::class, 'show'])
    ->defaults('slug', 'gioi-thieu')
    ->name('about');

Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', 'gioi-thieu|chinh-sach|dieu-khoan')
    ->name('page.show');

/*
|--------------------------------------------------------------------------
| LIÊN HỆ
|--------------------------------------------------------------------------
*/
Route::get('/lien-he', [ContactController::class, 'index'])->name('contact');
Route::post('/lien-he', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| AUTH (GUEST)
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
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email','password','password_confirmation','token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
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

    /* CART */
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::patch('/update/{cart}', [CartController::class, 'update'])->name('update');
        Route::delete('/remove/{cart}', [CartController::class, 'remove'])->name('remove');
        Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
    });

   /* CHECKOUT */
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

        /* ================= MOMO PAYMENT (CÁ NHÂN – GIẢ LẬP) ================= */
        Route::get(
            '/momo/payment/{order}',
            [CheckoutController::class, 'momoPayment']
        )->name('momo.payment');

        Route::post(
            '/momo/confirm/{order}',
            [CheckoutController::class, 'momoConfirm']
        )->name('momo.confirm');

    /* ORDERS */
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::patch('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');

        // ✅ USER xác nhận đã nhận hàng
        Route::patch('/{order}/received', [OrderController::class, 'confirmReceived'])
            ->name('received');
    });

    Route::get('/order-success', fn () => view('client.checkout.success'))
        ->name('orders.success');

    /* PROFILE */
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        Route::get('/password', [ProfileController::class, 'passwordForm'])->name('password.form');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
    });

    /* REVIEW */
    Route::post('/product/{product}/review',
        [ClientReviewController::class, 'store']
    )->name('product.review');
});

/*
|--------------------------------------------------------------------------
| ADMIN (AUTH + ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProductController::class);
        Route::delete('products/images/{image}',
            [ProductImageController::class, 'destroy']
        )->name('products.images.destroy');

        Route::resource('categories', CategoryController::class);
        Route::resource('brands', BrandController::class);

        Route::resource('reviews', AdminReviewController::class)
            ->only(['index','show','update','destroy']);

        Route::resource('orders', AdminOrderController::class)
            ->only(['index','show','update','destroy']);

        Route::post('orders/{order}/invoice',
            [InvoiceController::class, 'createFromOrder']
        )->name('orders.invoice.create');

        Route::resource('invoices', InvoiceController::class)
            ->only(['index','show','store']);

        Route::resource('purchase-orders', PurchaseOrderController::class);
        Route::resource('suppliers', SupplierController::class);

        Route::resource('stock', StockController::class)->only(['index']);
        Route::get('stock/{product}/history',
            [StockController::class, 'history']
        )->name('stock.history');
        Route::get('stock-report', 
            [\App\Http\Controllers\Admin\StockReportController::class, 'index']
        )->name('stock.report');
        Route::get('stock-history',
            [\App\Http\Controllers\Admin\StockHistoryController::class, 'index']
        )->name('stock.history_all');

        Route::resource('blogs', AdminBlogController::class);
        Route::resource('sliders', SliderController::class);
        Route::resource('pages', AdminPageController::class);
        Route::resource('contacts', AdminContactController::class)
            ->only(['index','show','update','destroy']);

       Route::resource('users', UserController::class);


/* ================= SHIPPING ================= */

// Danh sách vận đơn
Route::get('shippings',
    [ShippingController::class, 'index']
)->name('shippings.index');

// Chi tiết vận đơn
Route::get('shippings/{shipping}',
    [ShippingController::class, 'show']
)->name('shippings.show');

// Tạo vận đơn cho đơn hàng
Route::get('orders/{order}/shipping/create',
    [ShippingController::class, 'create']
)->name('shippings.create');

Route::post('orders/{order}/shipping',
    [ShippingController::class, 'store']
)->name('shippings.store');

// Cập nhật trạng thái vận chuyển
Route::put('shippings/{shipping}',
    [ShippingController::class, 'update']
)->name('shippings.update');
// XÁC NHẬN ĐÃ LẤY HÀNG (ADMIN)
Route::post(
    'shippings/{shipping}/pickup',
    [ShippingController::class, 'pickup']
)->name('shippings.pickup');

    });

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/
Route::fallback(fn () => redirect()->route('home'));
