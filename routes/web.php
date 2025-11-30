<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PostalCodeController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PDFController;

use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('index');
});*/

Route::get('/', [RateController::class, 'weightData']);


Route::get('/refresh-csrf', function() {
    return response()->json(['token' => csrf_token()]);
})->name('refresh.csrf.new');

Route::post('/calculate-rates', [RateController::class, 'calculateRates'])->name('calculate.rates');
Route::post('/validate-postal-code', [PostalCodeController::class, 'validatePostalCode'])->name('validate.postal.code');

Route::post('/create-order', [OrderController::class, 'createOrder'])->name('create.order');
Route::post('/create-payment-intent', [PaymentController::class, 'createPaymentIntent'])->name('create.payment.intent');
Route::post('/update-order-status', [OrderController::class, 'updateOrderStatus'])->name('update.order.status');
Route::get('/payment-success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/order-confirmation/{order}', [OrderController::class, 'orderConfirmation'])->name('order.confirmation');

Route::post('/auth/register', [RegisteredUserController::class, 'register'])->name('auth.register');
Route::post('/auth/login', [RegisteredUserController::class, 'login'])->name('auth.login');
Route::post('/auth/check-email', [RegisteredUserController::class, 'checkEmail'])->name('auth.check-email');

Route::get('/my-deliveries', [OrderController::class, 'myDeliveries'])->name('order.my.deliveries');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::prefix('orders')->name('postal.codes')->group(function () {
         Route::get('/', [PostalCodeController::class, 'index'])->name('index');
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::redirect('/', '/admin/orders')->name('index');    
    
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'details'])->name('show');
        Route::post('/{order}/approve', [OrderController::class, 'approve'])->name('approve');
        Route::post('/{order}/reject', [OrderController::class, 'reject'])->name('reject');
        Route::post('/{order}/mark-in-transit', [OrderController::class, 'markInTransit'])->name('mark-in-transit');
        Route::post('/{order}/mark-delivered', [OrderController::class, 'markDelivered'])->name('mark-delivered');
        Route::post('/bulk-update-status', [OrderController::class, 'bulkUpdateStatus'])->name('bulk-update-status');
    });
    
    Route::prefix('orders-pendding')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'ordersPendding'])->name('pendding');
    });

    Route::get('/generate-pdf', [PDFController::class, 'generatePDF'])->name('generate-pdf');

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::post('/{user}/deactivate', [UserController::class, 'deactivate'])->name('deactivate');
        Route::post('/{user}/activate', [UserController::class, 'activate'])->name('activate');
    });

    
    Route::resource('delivery_rates', \App\Http\Controllers\RateController::class);
    Route::get('delivery_rates-list', [\App\Http\Controllers\RateController::class, 'index'])->name('delivery_rates.list');



    Route::get('postal-codes', [PostalCodeController::class, 'index'])->name('postal_codes.index');
    Route::post('postal-codes-save', [PostalCodeController::class, 'store'])->name('postal_codes.store');
    Route::delete('postal-codes/{postalCode}', [PostalCodeController::class, 'destroy'])->name('postal_codes.destroy');
    Route::get('postal-codes/list', [PostalCodeController::class, 'getPostalCodes'])->name('postal_codes.list');


});