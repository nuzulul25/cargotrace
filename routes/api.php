
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\TrackingEventController;

/*
|--------------------------------------------------------------------------
| API Authentication - Public Routes
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| API Authentication - Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
    });

    /*
    |--------------------------------------------------------------------------
    | Shipment API
    |--------------------------------------------------------------------------
    */

    // Semua role dapat melihat Shipment sesuai hak akses masing-masing.
    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show']);

    // Admin dan Operator dapat membuat serta memperbarui Shipment.
    Route::middleware('role:admin,operator')->group(function () {
        Route::post('/shipments', [ShipmentController::class, 'store']);
        Route::put('/shipments/{shipment}', [ShipmentController::class, 'update']);
    });

    // Hanya Admin yang dapat menghapus Shipment.
    Route::middleware('role:admin')->group(function () {
        Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | Tracking Event API
    |--------------------------------------------------------------------------
    */

    // Semua role yang berhak melihat Shipment dapat melihat riwayat tracking.
    Route::get(
        '/shipments/{shipment}/tracking',
        [TrackingEventController::class, 'index']
    );

    // Admin dan Operator dapat menambahkan Tracking Event.
    Route::middleware('role:admin,operator')->group(function () {
        Route::post(
            '/shipments/{shipment}/tracking',
            [TrackingEventController::class, 'store']
        );
    });

});
