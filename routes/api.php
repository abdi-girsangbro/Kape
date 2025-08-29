<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DivisionController;
use App\Http\Controllers\Api\PhotoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('user', [AuthController::class, 'user']);
    });
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Activity routes
    Route::prefix('activities')->group(function () {
        Route::get('/', [ActivityController::class, 'index']);
        Route::post('/', [ActivityController::class, 'store']);
        Route::get('stats', [ActivityController::class, 'stats']);
        Route::get('{activity}', [ActivityController::class, 'show']);
        Route::put('{activity}', [ActivityController::class, 'update']);
        Route::delete('{activity}', [ActivityController::class, 'destroy']);
        
        // Approval routes (admin only)
        Route::put('{activity}/approve', [ActivityController::class, 'approve']);
        Route::put('{activity}/reject', [ActivityController::class, 'reject']);
        
        // Photo routes for specific activity
        Route::post('{activity}/photos', [PhotoController::class, 'store']);
    });
    
    // Division routes
    Route::apiResource('divisions', DivisionController::class);
    
    // Photo routes
    Route::prefix('photos')->group(function () {
        Route::get('/', [PhotoController::class, 'index']);
        Route::get('gallery', [PhotoController::class, 'gallery']);
        Route::get('{photo}', [PhotoController::class, 'show']);
        Route::delete('{photo}', [PhotoController::class, 'destroy']);
    });
    
});

// Fallback route
Route::fallback(function () {
    return response()->json([
        'message' => 'API endpoint not found'
    ], 404);
});