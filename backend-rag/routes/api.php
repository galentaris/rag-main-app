<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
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
            Route::post('/{id}/unassign-projects', [UserController::class, 'unassignProjects']);
        });
    
        // Project management routes
        Route::prefix('projects')->group(function () {
            Route::post('/', [ProjectController::class, 'store']);
            Route::put('/{id}', [ProjectController::class, 'update']);
            Route::delete('/{id}', [ProjectController::class, 'destroy']);
            Route::post('/{id}/assign-users', [ProjectController::class, 'assignUsers']);
            Route::post('/{id}/unassign-users', [ProjectController::class, 'unassignUsers']);
        });
    });

    // Protected Routes for PIC Project
    Route::middleware('role:PIC Project')->group(function() {

    });

    // Protected Routes for Admin and PIC Project
    Route::middleware('role:Admin,PIC Project')->group(function() {

        // Project management routes
        Route::prefix('projects')->group(function () {
            Route::get('/{id}', [ProjectController::class, 'show']);
        });

        // Knowledge management routes
        Route::prefix('knowledge')->group(function () {
            Route::get('/', [KnowledgeController::class, 'index']);
            Route::get('/project', [KnowledgeController::class, 'getByProject']);
            Route::get('/{id}', [KnowledgeController::class, 'show']);
            Route::post('/', [KnowledgeController::class, 'store']);
            Route::post('/{id}', [KnowledgeController::class, 'update']);
            Route::delete('/{id}', [KnowledgeController::class, 'destroy']);
            Route::get('/{id}/file', [KnowledgeController::class, 'streamFile']);
        });
    });

    // Protected Routes for Admin and PIC Project
    Route::middleware('role:Admin,PIC Project,User')->group(function() {

        // Project management routes
        Route::prefix('projects')->group(function () {
            Route::get('/', [ProjectController::class, 'index']);
        });
    });
});