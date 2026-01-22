<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Models\User;

Route::middleware([CheckAuth::class])->group(function () {
    Route::get('/',[UserController::class, 'index']);

    Route::resource('/users', UserController::class);
});
Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class,'login']);
Route::get('/logout',[AuthController::class,'logout']);

Route::get('/register', function () {
    return view('register');
});
Route::post('/register',[AuthController::class,'register']);
