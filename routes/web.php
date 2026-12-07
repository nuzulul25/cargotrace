
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentLifecycleController;
use App\Http\Controllers\TrackingEventController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\NotificationController;


// =====================================================
// HALAMAN UTAMA
// =====================================================

Route::get('/', function () {
    return redirect()->route('login');
});


// =====================================================
// AUTENTIKASI
// =====================================================

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);


// =====================================================
// REGISTRASI AKUN CUSTOMER
// =====================================================

Route::get('/register', [AuthController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');


// =====================================================
// ROUTE YANG MEMERLUKAN LOGIN
// =====================================================

Route::middleware(['auth'])->group(function () {

    // =================================================
    // DASHBOARD
    // =================================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // =================================================
    // NOTIFIKASI
    // =================================================

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');


    // =================================================
    // DATA PENGIRIMAN
    // =================================================

    Route::get('/shipments', [ShipmentLifecycleController::class, 'index'])
        ->name('shipments.index');


    // KELOLA PENGIRIMAN - ADMIN DAN OPERATOR

    Route::middleware(['role:admin,operator'])->group(function () {

        Route::get('/shipments/create', [ShipmentLifecycleController::class, 'create'])
            ->name('shipments.create');

        Route::post('/shipments', [ShipmentLifecycleController::class, 'store'])
            ->name('shipments.store');

        Route::get('/shipments/{shipment}/edit', [ShipmentLifecycleController::class, 'edit'])
            ->name('shipments.edit');

        Route::put('/shipments/{shipment}', [ShipmentLifecycleController::class, 'update'])
            ->name('shipments.update');

        Route::put('/shipments/{shipment}/status', [ShipmentLifecycleController::class, 'updateStatus'])
            ->name('shipments.updatestatus');

    });


    // DETAIL PENGIRIMAN

    Route::get('/shipments/{shipment}', [ShipmentLifecycleController::class, 'show'])
        ->name('shipments.show');


    // HAPUS PENGIRIMAN - ADMIN

    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/shipments/{shipment}', [ShipmentLifecycleController::class, 'destroy'])
            ->name('shipments.destroy');

    });


    // =================================================
    // PELACAKAN
    // =================================================

    Route::get('/tracking', [NavigationController::class, 'tracking'])
        ->name('tracking.index');


    // TAMBAH TRACKING EVENT - ADMIN DAN OPERATOR

    Route::middleware(['role:admin,operator'])->group(function () {

        Route::post('/shipments/{shipment}/events', [TrackingEventController::class, 'store'])
            ->name('tracking.store');

    });


    // =================================================
    // KENDALA PENGIRIMAN
    // =================================================

    Route::get('/exceptions', [NavigationController::class, 'exceptions'])
        ->name('exceptions.index');


    // KELOLA KENDALA - ADMIN DAN OPERATOR

    Route::middleware(['role:admin,operator'])->group(function () {

        Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store'])
            ->name('exceptions.store');

        Route::post('/exceptions/{exception}/investigate', [ShipmentExceptionController::class, 'investigate'])
            ->name('exceptions.investigate');

        Route::post('/exceptions/{exception}/resolve', [ShipmentExceptionController::class, 'resolve'])
            ->name('exceptions.resolve');

    });


    // HAPUS KENDALA - ADMIN

    Route::middleware(['role:admin'])->group(function () {

        Route::delete('/exceptions/{exception}', [ShipmentExceptionController::class, 'destroy'])
            ->name('exceptions.destroy');

    });


    // =================================================
    // CRUD DATA KURIR - ADMIN
    // =================================================

    Route::middleware(['role:admin'])->group(function () {

        Route::get('/carriers', [CarrierController::class, 'index'])
            ->name('carriers.index');

        Route::get('/carriers/create', [CarrierController::class, 'create'])
            ->name('carriers.create');

        Route::post('/carriers', [CarrierController::class, 'store'])
            ->name('carriers.store');

        Route::get('/carriers/{carrier}/edit', [CarrierController::class, 'edit'])
            ->name('carriers.edit');

        Route::put('/carriers/{carrier}', [CarrierController::class, 'update'])
            ->name('carriers.update');

        Route::delete('/carriers/{carrier}', [CarrierController::class, 'destroy'])
            ->name('carriers.destroy');

    });


    // =================================================
    // LAPORAN - ADMIN
    // =================================================

    Route::middleware(['role:admin'])->group(function () {

        Route::get('/reports', [NavigationController::class, 'reports'])
            ->name('reports.index');

    });


    // =================================================
    // AUDIT LOG - ADMIN
    // =================================================

    Route::middleware(['role:admin'])->group(function () {

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');

    });

});


// =====================================================
// LOGOUT
// =====================================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
