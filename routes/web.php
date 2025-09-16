<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('register', [\App\Http\Controllers\AuthController::class,'register']);
Route::post('login', [\App\Http\Controllers\AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {
       Route::get('user', [\App\Http\Controllers\AuthController::class,'user']);
       Route::post('logout', [\App\Http\Controllers\AuthController::class,'logout']);
});


