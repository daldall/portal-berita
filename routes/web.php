<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\RoleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider within a group
| which contains the "web" middleware group. Now create something great!
|
*/

// Public routes
Route::get('/', [DashboardController::class,'home'])->name('home');
Route::get('/about', [DashboardController::class,'about'])->name('about');
Route::get('/news/detail/{id}', [NewsController::class,'detail'])->name('news.detail');
Route::get('/categories/{id}', [CategoriesController::class,'show'])->name('category.show');

// Auth middleware group
Route::middleware(['auth'])->group(function () {

    // Categories CRUD
    Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoriesController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoriesController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');

    // Comments
    Route::post('/comment/{news_id}', [CommentController::class,'store'])->name('comment.store');

    // News CRUD
    Route::resource('news', NewsController::class);

   // Role routes (admin only)
Route::middleware(['auth'])->group(function() {
    Route::resource('roles', RoleController::class);
});
});

// Auth routes
Auth::routes();

// Default home after login
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
