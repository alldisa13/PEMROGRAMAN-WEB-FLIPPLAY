<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Creator\MediaController as CreatorMediaController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
| PUBLIC ROUTE (tanpa token)
-----
*/
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Katalog: hanya membaca data (index & show)
// ->parameters() menjaga nama parameter tetap {media} (bukan "medium")
Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])
    ->parameters(['media' => 'media']);

/*

| PROTECTED ROUTE (wajib token JWT -> auth:api)

*/
Route::middleware('auth:api')->group(function () {

    // ---- Semua pengguna yang sudah login (user & creator) ----
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // Koleksi milik pengguna (user hanya boleh koleksinya sendiri, dicek di controller)
    Route::get('users/{user}/collection', [UserController::class, 'collection']);
    Route::post('users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);

    // ---- Khusus creator (auth:api dulu, baru role:creator) ----
    Route::middleware('role:creator')->group(function () {

        // Data pengguna
        Route::get('users', [UserController::class, 'index']);
        Route::get('users/{user}', [UserController::class, 'show']);

        // Creator Studio: CRUD konten
        Route::prefix('creator-studio')->name('creator.')->group(function () {
            Route::apiResource('media', CreatorMediaController::class)
                ->parameters(['media' => 'media']);
        });
    });
});
