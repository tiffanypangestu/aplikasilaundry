<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\ApiAuthController;
use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\ServiceApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\PaymentApiController;
use App\Http\Controllers\Api\MidtransApiController;
use App\Http\Controllers\Api\XenditApiController;


/*
|--------------------------------------------------------------------------
| LaundryKu — REST API Routes (Laravel Sanctum)
|--------------------------------------------------------------------------
| Prefix otomatis: /api
|--------------------------------------------------------------------------
*/

// ================================================================
// PUBLIC ENDPOINTS (No token required)
// ================================================================

// Flat routes as requested: POST /api/login, POST /api/register
Route::post('login', [ApiAuthController::class, 'login'])->name('api.login');
Route::post('register', [ApiAuthController::class, 'register'])->name('api.register');

// Services API (Public listing)
Route::get('services', [ServiceApiController::class, 'index'])->name('api.services.index');
Route::get('services/{id}', [ServiceApiController::class, 'show'])->name('api.services.show');

// Midtrans Public Callback Webhook
Route::post('payments/midtrans/callback', [MidtransApiController::class, 'callback'])->name('api.payments.midtrans.callback');
Route::post('midtrans/callback', [MidtransApiController::class, 'callback'])->name('api.midtrans.callback');

// Xendit Public Callback Webhook
Route::post('xendit/callback', [XenditApiController::class, 'callback'])->name('api.xendit.callback');



// ================================================================
// PROTECTED ENDPOINTS (Sanctum Middleware required)
// ================================================================
Route::middleware('auth:sanctum')->group(function () {

    // Auth actions: POST /api/logout, GET /api/me
    Route::post('logout', [ApiAuthController::class, 'logout'])->name('api.logout');
    Route::get('me', [ApiAuthController::class, 'me'])->name('api.me');
    Route::post('auth/refresh', [ApiAuthController::class, 'refresh'])->name('api.auth.refresh');

    // Customer API: GET /api/customers, GET /api/customers/{id}, PUT /api/customers/{id}
    Route::get('customers', [CustomerApiController::class, 'index'])->name('api.customers.index');
    Route::get('customers/{id}', [CustomerApiController::class, 'show'])->name('api.customers.show');
    Route::put('customers/{id}', [CustomerApiController::class, 'update'])->name('api.customers.update');

    // Orders API: GET /api/orders, GET /api/orders/{id}, POST /api/orders, PUT /api/orders/{id}, DELETE /api/orders/{id}
    Route::get('orders', [OrderApiController::class, 'index'])->name('api.orders.index');
    Route::get('orders/{id}', [OrderApiController::class, 'show'])->name('api.orders.show');
    Route::post('orders', [OrderApiController::class, 'store'])->name('api.orders.store');
    Route::put('orders/{id}', [OrderApiController::class, 'update'])->name('api.orders.update');
    Route::delete('orders/{id}', [OrderApiController::class, 'destroy'])->name('api.orders.destroy');
    Route::get('orders/{id}/tracking', [OrderApiController::class, 'tracking'])->name('api.orders.tracking');

    // Payments API: POST /api/payments/upload, GET /api/payments/{id}
    Route::post('payments/upload', [PaymentApiController::class, 'upload'])->name('api.payments.upload');
    Route::get('payments/{id}', [PaymentApiController::class, 'show'])->name('api.payments.show');

    // Midtrans Checkout
    Route::post('payments/midtrans/checkout', [MidtransApiController::class, 'checkout'])->name('api.payments.midtrans.checkout');

    // Xendit Checkout
    Route::post('payments/xendit/checkout', [XenditApiController::class, 'checkout'])->name('api.payments.xendit.checkout');


    // ================================================================
    // FUTURE ENDPOINTS (Commented out until controllers are created)
    // ================================================================
    /*
    Route::get('services', [\App\Http\Controllers\Api\ServiceApiController::class, 'index']);
    Route::get('services/{service}', [\App\Http\Controllers\Api\ServiceApiController::class, 'show']);
    Route::get('orders', [\App\Http\Controllers\Api\OrderApiController::class, 'index']);
    Route::post('orders', [\App\Http\Controllers\Api\OrderApiController::class, 'store']);
    Route::get('orders/{order}', [\App\Http\Controllers\Api\OrderApiController::class, 'show']);
    Route::get('orders/{order}/tracking', [\App\Http\Controllers\Api\OrderApiController::class, 'tracking']);
    Route::post('orders/{order}/payment', [\App\Http\Controllers\Api\OrderApiController::class, 'storePayment']);
    Route::get('notifications', [\App\Http\Controllers\Api\NotificationApiController::class, 'index']);
    Route::patch('notifications/{id}/read', [\App\Http\Controllers\Api\NotificationApiController::class, 'markAsRead']);
    Route::post('notifications/mark-all-read', [\App\Http\Controllers\Api\NotificationApiController::class, 'markAllRead']);
    Route::delete('notifications/{id}', [\App\Http\Controllers\Api\NotificationApiController::class, 'destroy']);
    Route::prefix('employee')->middleware('employee')->group(function () {
        Route::get('orders', [\App\Http\Controllers\Api\Employee\OrderProcessApiController::class, 'index']);
        Route::get('orders/{order}', [\App\Http\Controllers\Api\Employee\OrderProcessApiController::class, 'show']);
        Route::patch('orders/{order}/status', [\App\Http\Controllers\Api\Employee\OrderProcessApiController::class, 'updateStatus']);
        Route::post('orders/{order}/handover', [\App\Http\Controllers\Api\Employee\OrderProcessApiController::class, 'storeHandover']);
    });
    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('dashboard', [\App\Http\Controllers\Api\Admin\AdminDashboardApiController::class, 'index']);
        Route::get('orders', [\App\Http\Controllers\Api\Admin\AdminOrderApiController::class, 'index']);
        Route::get('orders/{order}', [\App\Http\Controllers\Api\Admin\AdminOrderApiController::class, 'show']);
        Route::patch('orders/{order}/verify-payment', [\App\Http\Controllers\Api\Admin\AdminOrderApiController::class, 'verifyPayment']);
        Route::get('services', [\App\Http\Controllers\Api\Admin\AdminServiceApiController::class, 'index']);
        Route::post('services', [\App\Http\Controllers\Api\Admin\AdminServiceApiController::class, 'store']);
        Route::put('services/{service}', [\App\Http\Controllers\Api\Admin\AdminServiceApiController::class, 'update']);
        Route::delete('services/{service}', [\App\Http\Controllers\Api\Admin\AdminServiceApiController::class, 'destroy']);
        Route::get('reports', [\App\Http\Controllers\Api\Admin\AdminReportApiController::class, 'index']);
    });
    */
});

// ================================================================
// BACKWARD COMPATIBLE V1 PREFIX ALIASES
// ================================================================
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('login', [ApiAuthController::class, 'login'])->name('login');
    Route::post('register', [ApiAuthController::class, 'register'])->name('register');
    
    // Services v1
    Route::get('services', [ServiceApiController::class, 'index'])->name('services.index');
    Route::get('services/{id}', [ServiceApiController::class, 'show'])->name('services.show');

    // Midtrans Public Callback v1
    Route::post('payments/midtrans/callback', [MidtransApiController::class, 'callback'])->name('payments.midtrans.callback');
    Route::post('midtrans/callback', [MidtransApiController::class, 'callback'])->name('midtrans.callback');

    // Xendit Public Callback v1
    Route::post('xendit/callback', [XenditApiController::class, 'callback'])->name('xendit.callback');


    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [ApiAuthController::class, 'logout'])->name('logout');
        Route::get('me', [ApiAuthController::class, 'me'])->name('me');
        Route::post('auth/refresh', [ApiAuthController::class, 'refresh'])->name('auth.refresh');
        
        Route::get('customers', [CustomerApiController::class, 'index'])->name('customers.index');
        Route::get('customers/{id}', [CustomerApiController::class, 'show'])->name('customers.show');
        Route::put('customers/{id}', [CustomerApiController::class, 'update'])->name('customers.update');

        // Orders v1
        Route::get('orders', [OrderApiController::class, 'index'])->name('orders.index');
        Route::get('orders/{id}', [OrderApiController::class, 'show'])->name('orders.show');
        Route::post('orders', [OrderApiController::class, 'store'])->name('orders.store');
        Route::put('orders/{id}', [OrderApiController::class, 'update'])->name('orders.update');
        Route::delete('orders/{id}', [OrderApiController::class, 'destroy'])->name('orders.destroy');
        Route::get('orders/{id}/tracking', [OrderApiController::class, 'tracking'])->name('orders.tracking');

        // Payments v1
        Route::post('payments/upload', [PaymentApiController::class, 'upload'])->name('payments.upload');
        Route::get('payments/{id}', [PaymentApiController::class, 'show'])->name('payments.show');

        // Midtrans Checkout v1
        Route::post('payments/midtrans/checkout', [MidtransApiController::class, 'checkout'])->name('payments.midtrans.checkout');

        // Xendit Checkout v1
        Route::post('payments/xendit/checkout', [XenditApiController::class, 'checkout'])->name('payments.xendit.checkout');
    });
});
