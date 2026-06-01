<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DataPackageController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\AdminOrdersController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TopupClaims;
use Illuminate\Http\Request;
use App\Http\Controllers\HubnetWebhookController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\ForgotPasswordController;






Route::post('/webhook/hubnet', [HubnetWebhookController::class, 'handleWebhook'])->name('hubnet.webhook');

Route::get('/register', function () {
    return view('register');
});





Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password/send-code', [ForgotPasswordController::class, 'sendResetCode'])->name('password.send-code');
Route::get('/verify-code', [ForgotPasswordController::class, 'showVerifyCodeForm'])->name('password.verify-code');
Route::post('/verify-code', [ForgotPasswordController::class, 'verifyCode'])->name('password.verify');
Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset-form');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
Route::post('/resend-code', [ForgotPasswordController::class, 'resendCode'])->name('password.resend');









Route::get('/dashboard', function () {
    return view('user.dashboard');
});

Route::get('/admin', function () {
    return view('admin.home');
});




Route::get('/transactions', function () {
    return view('admin.transactions');
});

Route::get('/settings', function () {
    return view('admin.settings');
});
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/', [LoginController::class, 'login'])->name('user.login');
Route::post('/register', [LoginController::class, 'register'])->name('register');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
Route::get('home', [AdminController::class, 'dashboard'])->name('home');
    // Data Packages Management
    Route::get('/data-packages', [DataPackageController::class, 'index'])->name('data-packages.index');
    Route::get('/data-packages/create', [DataPackageController::class, 'create'])->name('data-packages.create');
    Route::post('/data-packages', [DataPackageController::class, 'store'])->name('data-packages.store');
    Route::get('/data-packages/{dataPackage}/edit', [DataPackageController::class, 'edit'])->name('data-packages.edit');
    Route::put('/data-packages/{dataPackage}', [DataPackageController::class, 'update'])->name('data-packages.update');
    Route::delete('/data-packages/{dataPackage}', [DataPackageController::class, 'destroy'])->name('data-packages.destroy');
    Route::post('/data-packages/{dataPackage}/toggle-status', [DataPackageController::class, 'toggleStatus'])->name('data-packages.toggle-status');
    Route::post('/data-packages/reorder', [DataPackageController::class, 'reorder'])->name('data-packages.reorder');

    // Order Management
#Route::get('admin-orders/{id}/edit', [AdminOrdersController::class, 'edit'])->name('admin.orders.edit');
#Route::put('/admin-orders/{id}', [AdminOrdersController::class, 'update'])->name('admin.orders.update');
#Route::delete('/admin-orders/{id}', [AdminOrdersController::class, 'destroy'])->name('admin.orders.destroy');
#Route::post('/admin-orders', [AdminOrdersController::class, 'store'])->name('admin.orders.store');
#Route::get('/admin-orders', [AdminOrdersController::class, 'orders'])->name('admin.orders.index');
#Route::get('/admin-orders/{id}', [AdminOrdersController::class, 'show'])->name('admin.orders.show');

Route::prefix('admin')->group(function () {

Route::get('orders', [AdminOrdersController::class, 'orders'])->name('admin.orders.index');
Route::get('orders/{id}', [AdminOrdersController::class, 'show'])->name('admin.orders.show');
Route::get('orders/{id}/edit', [AdminOrdersController::class, 'edit'])->name('admin.orders.edit');
Route::post('orders', [AdminOrdersController::class, 'store'])->name('admin.orders.store');
Route::put('orders/{id}', [AdminOrdersController::class, 'update'])->name('admin.orders.update');
Route::delete('orders/{id}', [AdminOrdersController::class, 'destroy'])->name('admin.orders.destroy');

});

Route::patch('/admin/orders/bulk-update', [AdminOrdersController::class, 'bulkUpdate'])
    ->name('admin.orders.bulkUpdate');

Route::get('/admin/transactions', [TransactionController::class, 'transactions'])->name('admin.transactions');
Route::get('/admin/transactions/{id}', [TransactionController::class, 'showTransaction'])->name('admin.transactions.show');
Route::get('/admin/transactions/{id}/receipt', [TransactionController::class, 'receipt'])->name('admin.transactions.receipt');
Route::post('/admin/transactions/{id}/refund', [TransactionController::class, 'refund'])->name('admin.transactions.refund');


Route::get('/users', [UsersController::class, 'index'])->name('users.index');
Route::get('/users/{user}', [UsersController::class, 'edit'])->name('users.edit');
Route::post('/users/{user}/load-wallet', [UsersController::class, 'loadWallet'])->name('users.load-wallet');
Route::put('/users/{user}', [UsersController::class, 'update'])->name('users.update');
Route::delete('/users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
Route::get('/users/export', [UsersController::class, 'export'])->name('users.export');

// Topup Claims routes
Route::get('/admin/topup-claims', [TopupClaims::class, 'topupClaims'])->name('admin.topup-claims');
Route::post('/admin/topup-claims/{id}/update-status', [TopupClaims::class, 'updateTopupStatus'])->name('admin.topup-claims.update-status');
Route::get('/admin/topup-claims/{id}/details', [TopupClaims::class, 'getClaimDetails'])->name('admin.topup-claims.details');
});



// User Routes

Route::middleware(['auth', 'user'])->group(function () {
Route::get('dashboard', [UsersController::class, 'dashboard'])->name('dashboard');
 // Cart routes
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

 // Order routes
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store'); // For direct buy
Route::post('/orders/checkout', [OrderController::class, 'checkout'])->name('orders.checkout'); // For cart checkout
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); // For history

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}/details', [OrderController::class, 'details'])->name('orders.details');

// Wallet routes
Route::get('/load-wallet', [WalletController::class, 'index'])->name('load-wallet');
Route::post('/api/paystack/initialize', [WalletController::class, 'initializePayment']);
Route::get('/payment/callback', [WalletController::class, 'handleCallback'])->name('payment.callback');

Route::get('/claim-topup', [UsersController::class, 'showClaimForm'])->name('claim.topup.form');
Route::post('/claim-topup', [UsersController::class, 'processClaim'])->name('claim.topup');

});

// API Routes for fetching packages (userside)
Route::prefix('api')->group(function () {
Route::get('/data-packages', [DataPackageController::class, 'apiIndex']);
Route::get('/data-packages/{network}', [DataPackageController::class, 'apiByNetwork']);
Route::get('/data-packages/{network}/{type}', [DataPackageController::class, 'apiByNetworkAndType']);
});