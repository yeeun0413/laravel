<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [\App\Http\Controllers\MainController::class, 'index'])->name('index');

Route::get('/user/join', [\App\Http\Controllers\UserController::class, 'joinPage'])->name('user.joinPage');
Route::get('/user/idCheck', [\App\Http\Controllers\UserController::class, 'idCheck'])->name('user.idCheck');
Route::get('/user/join', [\App\Http\Controllers\UserController::class, 'join'])->name('user.join');

Route::get('/user/login', [\App\Http\Controllers\UserController::class, 'loginPage'])->name('user.loginPage');
Route::get('/user/login', [\App\Http\Controllers\UserController::class, 'login'])->name('user.login');
Route::get('/user/date', [\App\Http\Controllers\UserController::class, 'date'])->name('user.date');
Route::get('/user/logout', [\App\Http\Controllers\UserController::class, 'logout'])->name('user.logout');

Route::get('/reservation', [\App\Http\Controllers\ReservationController::class, 'index'])->name('reservation.index');

Route::get('/reservation', [\App\Http\Controllers\ReservationController::class, 'index'])->name('reservation.index');
Route::get('/reservation', [\App\Http\Controllers\ReservationController::class, 'index'])->name('reservation.index');

Route::get('/reservation', [\App\Http\Controllers\ReservationController::class, 'index'])->name('reservation.index');
Route::get('/reservation', [\App\Http\Controllers\ReservationController::class, 'index'])->name('reservation.index');

Route::get('/goods', [\App\Http\Controllers\GoodsController::class, 'index'])->name('goods.index');
Route::get('/goods', [\App\Http\Controllers\GoodsController::class, 'index'])->name('goods.index');
