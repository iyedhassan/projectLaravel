<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Public pages
Route::resource('courses', CourseController::class)->only(['index', 'show']);
Route::resource('competitions', CompetitionController::class)->only(['index', 'show']);
Route::resource('articles', ArticleController::class)->only(['index', 'show']);

// Auth actions (favorites, reviews)
Route::post('courses/{course}/toggle-favorite', [FavoriteController::class, 'toggle'])->name('courses.toggle-favorite')->middleware('auth');
Route::post('courses/{course}/reviews', [ReviewController::class, 'store'])->name('courses.reviews.store')->middleware('auth');

// Admin routes (CRUD complet)
Route::middleware(['auth', 'can:admin'])->group(function () {
    // ressources complètes pour admin
    Route::resource('admin/courses', CourseController::class)->except(['index', 'show']);
    Route::resource('admin/articles', ArticleController::class);
    Route::resource('admin/competitions', CompetitionController::class);
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});
