<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get("/", [HomeController::class, 'index'])
    ->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('auth.login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('auth.login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('auth.logout');
    
Route::get('/register', function () {
    return view('auth.register');
})->name('auth.register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('auth.register.submit');
    
Route::get('/account', [AccountController::class, 'index'])
->middleware('auth')
->name('account.index');