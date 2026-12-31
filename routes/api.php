<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Creator\MediaController as CreatorMediaController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// PUBLIC
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])
    ->parameters(['media' => 'media']);

// WAJIB TOKEN
Route::middleware('auth:api')->group(function () {
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // Riwayat kunjungan
    Route::get('history', [HistoryController::class, 'index']);
    Route::post('history/{media}', [HistoryController::class, 'store']);
    Route::delete('history/{media}', [HistoryController::class, 'destroy']);

    // Koleksi
    Route::get('users/{user}/collection', [UserController::class, 'collection']);
    Route::post('users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);

    // Khusus creator
    Route::middleware('role:creator')->group(function () {
        Route::get('users', [UserController::class, 'index']);
        Route::get('users/{user}', [UserController::class, 'show']);

        Route::prefix('creator-studio')->name('creator.')->group(function () {
            Route::apiResource('media', CreatorMediaController::class)
                ->parameters(['media' => 'media']);
        });
    });
});
