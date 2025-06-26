<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/', function () {
    return "API";
});

// Public Routes
Route::post('/login', [AuthController::class, 'login']);

// Authenticated Routes
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/auth/status', function () {
        return response()->json(['status' => 'authenticated']);
    });
    Route::get('/profile', [ProfileController::class, 'show']);

    // Protected Routes for Admin
    Route::middleware('role:Admin')->group(function() {
        Route::post('/register', [AuthController::class, 'register']);

        // User management routes
        Route::prefix('users')->group(function () {
            Route::get('/', [UserController::class, 'index']);
            Route::get('/{id}', [UserController::class, 'show']);
            Route::put('/{id}', [UserController::class, 'update']);
            Route::delete('/{id}', [UserController::class, 'destroy']);
            Route::post('/{id}/assign-projects', [UserController::class, 'assignProjects']);
        });


    });

    // Protected Routes for PIC Project
    Route::middleware('role:PIC Project')->group(function() {
        
    });
});