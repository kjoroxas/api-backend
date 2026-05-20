<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\AuthController;
use App\Http\Controllers\LabProfilesController;
use \App\Http\Controllers\ProductController;


//single route for registration and login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::group([
    'middleware' => ["auth:sanctum"],
], function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // multiple routes for courses
    Route::apiResource('product', ProductController::class);
    Route::apiResource('labprofiles', LabProfilesController::class);
});