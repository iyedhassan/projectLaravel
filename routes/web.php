<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\ResourceController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Public pages
Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
Route::resource('competitions', CompetitionController::class)->only(['index', 'show']);
Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/contests', [ContestController::class, 'index'])->name('contests.index');
// Auth actions (favorites, reviews)
Route::post('courses/{course}/toggle-favorite', [FavoriteController::class, 'toggle'])->name('courses.toggle-favorite')->middleware('auth');
Route::post('courses/{course}/reviews', [ReviewController::class, 'store'])->name('courses.reviews.store')->middleware('auth');

// Admin routes (CRUD complet)
Route::middleware(['auth', 'can:admin'])->group(function () {
    // ressources complètes pour admin

    Route::resource('admin/articles', ArticleController::class);
    Route::resource('admin/competitions', CompetitionController::class);
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});
