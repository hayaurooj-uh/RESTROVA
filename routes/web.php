
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminRequestController;

Route::get('/', fn () => view('home'));

Route::middleware('guest')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register')->middleware('throttle:5,1');
    Route::post('/login', [AuthController::class, 'login'])->name('login')->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AuthController::class, 'account']);

    Route::get('/admin/users', [AuthController::class, 'adminUsers'])->middleware('admin');
    Route::get('/admin/dashboard', fn () => view('home'))->middleware('admin');

    Route::get('/customer/dashboard', fn () => view('home'))->middleware('customer');

    Route::post('/admin-requests', [AdminRequestController::class, 'store']);
    Route::get('/admin/requests', [AdminRequestController::class, 'index']);
    Route::patch('/admin/requests/{id}', [AdminRequestController::class, 'update']);
});
