<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('/auth-login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/auth-login', [App\Http\Controllers\AuthController::class, 'index'])->name('auth-login');
Route::get('/auth-register', [App\Http\Controllers\AuthController::class, 'register'])->name('auth-register');
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
