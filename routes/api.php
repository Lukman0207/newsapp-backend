<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\UserManagementController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Protected routes for different roles
Route::middleware('auth:sanctum')->group(function () {
    // Routes accessible by admin only
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return response()->json(['message' => 'Welcome to admin dashboard']);
        });
    });
    
    // Routes accessible by reporter only
    Route::middleware('role:reporter')->group(function () {
        Route::get('/reporter/dashboard', function () {
            return response()->json(['message' => 'Welcome to reporter dashboard']);
        });
    });
    
    // Routes accessible by both admin and reporter
    Route::get('/profile', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'role' => $request->user()->role
        ]);
    });
    
    // User Management - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('reporters', UserManagementController::class);
    });
    
    // News routes - accessible by reporter and admin
    Route::apiResource('news', NewsController::class);
});

// Public routes to view news (no authentication required)
// Sesuai requirements: GET /api/news dan GET /api/news/{id}
Route::get('/news', function () {
    return app(NewsController::class)->index();
});

Route::get('/news/{news}', function (App\Models\News $news) {
    return app(NewsController::class)->show($news);
});
