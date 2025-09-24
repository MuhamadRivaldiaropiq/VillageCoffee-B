<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Auth
Route::post('/login', [AuthController::class, 'login'])->middleware('RateLimit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/check-auth', function () {
    if (Auth::check() && Auth::id()) {
        return response()->json(['loggedIn' => true], 200);
    }
});
// end Auth


Route::middleware(['auth:sanctum', 'Role:Admin', 'RateLimit'])->group(function () {
    Route::resource('/users', UserController::class);
});
