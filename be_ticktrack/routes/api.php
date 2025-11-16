<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth:sanctum'])->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::post('/logout', 'logout');
        Route::get('/profile', 'profile');
    });

    Route::controller(TicketController::class)->group(function () {
        Route::get('/ticket', 'index');
        Route::post('/ticket', 'store');
        Route::get('/ticket/{code}', 'show');
        Route::post('/ticket-reply/{code}', 'replyStore');
    });

    Route::get('/dashboard/stats', [DashboardController::class, 'getStatistic']);
});
