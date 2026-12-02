<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::controller(AuthorController::class)->prefix('authors')->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show');
});

Route::controller(GenreController::class)->prefix('genres')->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show');
});

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::controller(AuthorController::class)->prefix('authors')->group(function () {
        Route::post('/', 'store');
        Route::match(['put', 'patch'], '/{id}', 'update');
        Route::delete('/{id}', 'destroy');
    });

    Route::controller(GenreController::class)->prefix('genres')->group(function () {
        Route::post('/', 'store');
        Route::match(['put', 'patch'], '/{id}', 'update');
        Route::delete('/{id}', 'destroy');
    });
});
