<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\BackofficeController;
use App\Http\Controllers\Api\FrontofficeController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::put('/password', [AdminAuthController::class, 'updatePassword']);
    });
});

Route::prefix('backoffice')
    ->middleware(['auth:sanctum', 'admin'])
    ->controller(BackofficeController::class)
    ->group(function () {
        Route::get('/{resource}', 'index');
        Route::post('/{resource}', 'store');
        Route::put('/{resource}/{id}', 'update');
        Route::delete('/{resource}/{id}', 'destroy');
    });

Route::prefix('frontoffice')->group(function () {
    Route::get('/catalog', [FrontofficeController::class, 'catalog']);
    Route::post('/register', [FrontofficeController::class, 'register']);
    Route::post('/login', [FrontofficeController::class, 'login']);

    Route::middleware(['auth:sanctum', 'frontoffice.user'])->group(function () {
        Route::post('/logout', [FrontofficeController::class, 'logout']);
        Route::get('/me', [FrontofficeController::class, 'me']);
        Route::get('/habits', [FrontofficeController::class, 'habits']);
        Route::post('/habits', [FrontofficeController::class, 'storeHabit']);
        Route::put('/habits/{id}', [FrontofficeController::class, 'updateHabit']);
        Route::delete('/habits/{id}', [FrontofficeController::class, 'deleteHabit']);
        Route::post('/achievements/{id}/claim', [FrontofficeController::class, 'claimAchievement']);
    });
});
