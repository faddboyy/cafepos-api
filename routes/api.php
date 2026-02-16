<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth:sanctum');

Route::middleware(['auth:sanctum'])
    ->get('/menus/all', [MenuController::class, 'all']);

Route::middleware(['auth:sanctum', 'role:waiter'])
    ->get('/menus/search', [MenuController::class, 'search']);

Route::middleware(['auth:sanctum', 'role:manager'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::apiResource('menus', MenuController::class);
    Route::apiResource('users', UserController::class);
});

/* WAITER */
Route::middleware(['auth:sanctum', 'role:waiter'])
    ->post('/orders', [OrderController::class, 'store']);


/* CHEF */
Route::middleware(['auth:sanctum', 'role:chef'])
    ->patch('/orders/{order}/done', [OrderController::class, 'markDone']);

/* CASHIER */
Route::middleware(['auth:sanctum', 'role:cashier'])
    ->patch('/orders/{order}/paid', [OrderController::class, 'markPaid']);

/* MANAGER */
Route::middleware(['auth:sanctum', 'role:manager'])
    ->get('/orders', [OrderController::class, 'report']);

Route::middleware(['auth:sanctum', 'role:cashier,chef'])
    ->get('/orders/search', [OrderController::class, 'searchByOrderNumber']);
