<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\UserController;

// Route untuk API
Route::post('/login', [UserController::class, 'login']);
Route::apiResource('/posts', PostController::class);
Route::apiResource('/users', UserController::class);
