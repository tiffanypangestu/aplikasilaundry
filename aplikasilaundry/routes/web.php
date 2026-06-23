<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. Guest Routes
// ==========================================
Route::get('/', [\App\Http\Controllers\LandingController::class, 'index'])->name('home');

// ==========================================
// 2. Customer Routes (Middleware: auth, customer)
// ==========================================
Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/services', [\App\Http\Controllers\Customer\ServiceController::class, 'index'])->name('services.index');
        Route::get('/orders', [\App\Http\Controllers\Customer\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [\App\Http\Controllers\Customer\OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [\App\Http\Controllers\Customer\OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/latest', [\App\Http\Controllers\Customer\OrderController::class, 'latest'])->name('orders.latest');
        Route::get('/orders/{order}', [\App\Http\Controllers\Customer\OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/tracking', [\App\Http\Controllers\Customer\OrderController::class, 'tracking'])->name('orders.tracking');
        Route::get('/orders/{order}/payment', [\App\Http\Controllers\Customer\OrderController::class, 'payment'])->name('orders.payment');
        Route::post('/orders/{order}/payment', [\App\Http\Controllers\Customer\OrderController::class, 'storePayment'])->name('orders.payment.store');
        Route::get('/orders/{order}/xendit-checkout', [\App\Http\Controllers\Customer\OrderController::class, 'xenditCheckout'])->name('orders.xendit-checkout');

        Route::get('/notifications', [\App\Http\Controllers\Customer\NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Customer\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
        Route::patch('/notifications/{notification}/read', [\App\Http\Controllers\Customer\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::delete('/notifications/{notification}', [\App\Http\Controllers\Customer\NotificationController::class, 'destroy'])->name('notifications.destroy');

        // Profile routes
        Route::get('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'show'])->name('profile');
        Route::patch('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/password', [\App\Http\Controllers\Customer\ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});

// ==========================================
// 3. Employee Routes (Middleware: auth, employee)
// ==========================================
Route::middleware(['auth', 'employee'])->group(function () {
    Route::prefix('employee')->name('employee.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Employee\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/history', [\App\Http\Controllers\Employee\OrderController::class, 'history'])->name('orders.history');
        Route::get('/orders', [\App\Http\Controllers\Employee\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [\App\Http\Controllers\Employee\OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/receipt', [\App\Http\Controllers\Admin\OrderController::class, 'receipt'])->name('orders.receipt');
        Route::get('/orders/{order}/status-history', [\App\Http\Controllers\Employee\OrderController::class, 'statusHistory'])->name('orders.status-history');
        Route::patch('/orders/{order}/status', [\App\Http\Controllers\Employee\OrderController::class, 'updateStatus'])->name('orders.status.update');
        Route::post('/orders/{order}/handover', [\App\Http\Controllers\Employee\OrderController::class, 'storeHandover'])->name('orders.handover.store');
        Route::get('/orders-status', [\App\Http\Controllers\Employee\OrderController::class, 'statusIndex'])->name('orders.status');

        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\Employee\NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Employee\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
        Route::patch('/notifications/{notification}/read', [\App\Http\Controllers\Employee\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::delete('/notifications/{notification}', [\App\Http\Controllers\Employee\NotificationController::class, 'destroy'])->name('notifications.destroy');
    });
});

// ==========================================
// 4. Admin Routes (Middleware: auth, admin)
// ==========================================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::patch('/orders/{order}/payment-verify', [\App\Http\Controllers\Admin\OrderController::class, 'verifyPayment'])->name('orders.payment.verify');
        Route::get('/orders/{order}/receipt', [\App\Http\Controllers\Admin\OrderController::class, 'receipt'])->name('orders.receipt');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::resource('employees', \App\Http\Controllers\Admin\EmployeeController::class);
        Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);
        Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
        Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [\App\Http\Controllers\Admin\ReportController::class, 'exportCsv'])->name('reports.export');
        Route::get('/monitoring', [\App\Http\Controllers\Admin\OrderController::class, 'monitoring'])->name('orders.monitoring');
    });
});

// ==========================================
// 5. Shared Authenticated Routes (Profile, etc.)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
