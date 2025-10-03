<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

// Public routes
Route::get('/', function () {
    return redirect()->route('public.news');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/news', [WebController::class, 'publicNews'])->name('public.news');

// Protected routes (role middleware dimatikan sementara)
Route::middleware(['web.auth'])->group(function () {
    // Admin routes (tanpa role)
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [WebController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::get('/users', [WebController::class, 'adminUsers'])->name('admin.users');
        Route::get('/users/create', [WebController::class, 'adminUsersCreate'])->name('admin.users.create');
        Route::get('/news', [WebController::class, 'adminNews'])->name('admin.news');
        Route::get('/news/create', [WebController::class, 'adminNewsCreate'])->name('admin.news.create');
        Route::get('/news/{id}/edit', [WebController::class, 'adminNewsEdit'])->name('admin.news.edit');
    });
    
    // Reporter routes (tanpa role)
    Route::prefix('reporter')->group(function () {
        Route::get('/dashboard', [WebController::class, 'reporterDashboard'])->name('reporter.dashboard');
        Route::get('/news', [WebController::class, 'reporterNews'])->name('reporter.news');
        Route::get('/news/create', [WebController::class, 'reporterNewsCreate'])->name('reporter.news.create');
        Route::get('/news/{id}/edit', [WebController::class, 'reporterNewsEdit'])->name('reporter.news.edit');
    });
    
    // Common routes
    Route::get('/profile', [WebController::class, 'profile'])->name('profile');
});

Route::get('/logout', function () {
    // Clear any session data if using sessions
    auth()->logout();
    return redirect()->route('login')->with('message', 'Logout berhasil');
})->name('logout');
