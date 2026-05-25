<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

// ─── Public Routes ───
Route::post('/login', [AuthController::class, 'login']);
Route::post('/payment/callback', [PaymentController::class, 'callback']);
Route::get('/midtrans/client-key', function () {
    return response()->json([
        'client_key' => config('midtrans.client_key'),
        'snap_url'   => config('midtrans.snap_url'),
    ]);
});

// ─── Protected Routes (butuh login) ───
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Menu
    Route::get('/menus', [MenuController::class, 'index']);
    Route::post('/menus', [MenuController::class, 'store']);
    Route::put('/menus/{menu}', [MenuController::class, 'update']);
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy']);

    // Order
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);

    // Payment
    Route::post('/orders/{order}/pay', [PaymentController::class, 'generate']);

});