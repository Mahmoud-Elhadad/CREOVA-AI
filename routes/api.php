<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post("register" , [AuthController::class , "register"])->name("user.register")->middleware("throttle:5,1");
Route::post("login" , [AuthController::class , "login"])->name("user.login")->middleware("throttle:5,1");
Route::post("logout" , [AuthController::class , "logout"])->name("user.logout")->middleware("auth:sanctum");
