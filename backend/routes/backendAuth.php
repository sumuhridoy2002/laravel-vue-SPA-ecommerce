<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackendAuth\{
    AuthenticatedSessionController,
    NewPasswordController,
    PasswordResetLinkController,
    RegisteredUserController
};

Route::name('backend.')->group(function () {
    Route::middleware('guest:editor')->prefix('/auth')->name('auth.')->group(function () {
        Route::controller(AuthenticatedSessionController::class)->group(function () {
            Route::get('/login', 'create')->name('login');
            Route::post('/login', 'store');
        });

        Route::controller(PasswordResetLinkController::class)->group(function () {
            Route::get('/forgot-password', 'create')->name('password.request');
            Route::post('/forgot-password', 'store')->name('password.email');
        });
        
        Route::controller(NewPasswordController::class)->group(function () {
            Route::get('/reset-password/{token}', 'create')->name('password.reset');
            Route::post('/reset-password', 'store')->name('password.store');
        });
    });

    Route::middleware('auth:editor')->prefix('/auth')->name('auth.')->group(function () {
        Route::controller(RegisteredUserController::class)->group(function () {
            Route::get('/register', 'create')->name('register')->middleware('can:isAdmin');
            Route::post('/register', 'store')->middleware('can:isAdmin');
        });

        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});