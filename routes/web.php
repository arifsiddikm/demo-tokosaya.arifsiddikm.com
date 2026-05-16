<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminBankAccountController;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Cart
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/checkout/upload-proof/{order}', [CheckoutController::class, 'uploadProof'])->name('checkout.upload_proof');

// ── Payment ───────────────────────────────────────────────────────────────────
Route::prefix('payment')->name('payment.')->group(function () {
    // Dipanggil JS (butuh CSRF header dari fetch)
    Route::post('/snap-token',       [PaymentController::class, 'getSnapToken'])->name('snap_token');
    Route::post('/midtrans-success', [PaymentController::class, 'midtransSuccess'])->name('midtrans_success');
    // Redirect & finish
    Route::get('/finish-redirect',   [PaymentController::class, 'finishRedirect'])->name('finish_redirect');
    Route::get('/finish/{order}',    [PaymentController::class, 'finish'])->name('finish');
    Route::get('/status/{order}',    [PaymentController::class, 'checkStatus'])->name('status');
});

// Callback dari Riplabs — TANPA CSRF (server-to-server)
Route::post('/payment/callback', [PaymentController::class, 'callback'])
    ->name('payment.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/payment/midtrans/notification', [PaymentController::class, 'callback'])
    ->name('payment.notification')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/checkout/midtrans/callback', [PaymentController::class, 'callback'])
    ->name('checkout.midtrans_callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── User Auth ─────────────────────────────────────────────────────────────────
Route::middleware('auth')->prefix('dashboard')->name('user.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/upload-proof', [OrderController::class, 'uploadProof'])->name('orders.upload_proof');
    Route::post('/orders/{order}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/orders/{order}/testimonial', [ReviewController::class, 'storeTestimonial'])->name('testimonial.store');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
});

// ── Admin ─────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);

    Route::resource('products', AdminProductController::class);
    Route::post('/products/{product}/files', [AdminProductController::class, 'uploadFile'])->name('products.upload_file');
    Route::delete('/products/{product}/files/{file}', [AdminProductController::class, 'deleteFile'])->name('products.delete_file');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/confirm-payment', [AdminOrderController::class, 'confirmPayment'])->name('orders.confirm_payment');
    Route::post('/orders/{order}/complete', [AdminOrderController::class, 'complete'])->name('orders.complete');
    Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');

    Route::resource('users', AdminUserController::class);

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('/reviews/{review}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('/testimonials/{testimonial}/approve', [AdminTestimonialController::class, 'approve'])->name('testimonials.approve');
    Route::post('/testimonials/{testimonial}/reject', [AdminTestimonialController::class, 'reject'])->name('testimonials.reject');
    Route::delete('/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/pdf', [AdminReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/export/excel', [AdminReportController::class, 'exportExcel'])->name('reports.excel');

    Route::get('/bank-accounts', [AdminBankAccountController::class, 'index'])->name('bank_accounts.index');
    Route::post('/bank-accounts', [AdminBankAccountController::class, 'store'])->name('bank_accounts.store');
    Route::put('/bank-accounts/{bankAccount}', [AdminBankAccountController::class, 'update'])->name('bank_accounts.update');
    Route::delete('/bank-accounts/{bankAccount}', [AdminBankAccountController::class, 'destroy'])->name('bank_accounts.destroy');
    Route::post('/bank-accounts/{bankAccount}/toggle', [AdminBankAccountController::class, 'toggleActive'])->name('bank_accounts.toggle');
});
