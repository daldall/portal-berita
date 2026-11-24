<?php

use App\Http\Controllers\Admin\AdminAdSlotController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContributorNewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicNewsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Editorial Portal Berita
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [PublicNewsController::class, 'home'])->name('home');
Route::get('/news/{slug}', [PublicNewsController::class, 'show'])->name('news.show');
Route::get('/news/detail/{id}', [PublicNewsController::class, 'legacyDetail'])->name('news.detail');
Route::get('/category/{slug}', [PublicNewsController::class, 'category'])->name('category.archive');
Route::get('/categories/{slug}', [PublicNewsController::class, 'category'])->name('category.show');
Route::get('/tag/{slug}', [PublicNewsController::class, 'tag'])->name('tag.archive');
Route::get('/search', [PublicNewsController::class, 'search'])->name('news.search');
Route::get('/sitemap.xml', [PublicNewsController::class, 'sitemap'])->name('sitemap');

// Mandatory AdSense static pages
Route::get('/page/{slug}', [PublicNewsController::class, 'page'])->name('page.show');
Route::get('/about', fn() => app(PublicNewsController::class)->page('about'))->name('about');
Route::get('/contact', fn() => app(PublicNewsController::class)->page('contact'))->name('contact');
Route::get('/privacy-policy', fn() => app(PublicNewsController::class)->page('privacy-policy'))->name('privacy.policy');
Route::get('/editorial-policy', fn() => app(PublicNewsController::class)->page('editorial-policy'))->name('editorial.policy');

// Auth routes (Login, Register, Logout)
Auth::routes();

// Default redirect after login
Route::get('/home', function () {
    if (auth()->check()) {
        if (auth()->user()->isEditor()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('contributor.news.index');
    }
    return redirect()->route('home');
});

// Authenticated user actions (Members & Contributors)
Route::middleware(['auth'])->group(function () {
    Route::post('/comment/{news_id}', [CommentController::class, 'store'])->name('comment.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');

    // Contributor Article Submissions (Require Login & Wait for Admin Approval)
    Route::get('/my-articles', [ContributorNewsController::class, 'index'])->name('contributor.news.index');
    Route::get('/my-articles/create', [ContributorNewsController::class, 'create'])->name('contributor.news.create');
    Route::post('/my-articles', [ContributorNewsController::class, 'store'])->name('contributor.news.store');
    Route::get('/my-articles/{id}/edit', [ContributorNewsController::class, 'edit'])->name('contributor.news.edit');
    Route::put('/my-articles/{id}', [ContributorNewsController::class, 'update'])->name('contributor.news.update');
    Route::delete('/my-articles/{id}', [ContributorNewsController::class, 'destroy'])->name('contributor.news.destroy');

    // Backward compatibility redirects for old admin URLs
    Route::get('/news', fn() => redirect()->route('admin.news.index'));
    Route::get('/categories', fn() => redirect()->route('admin.categories.index'));
    Route::get('/roles', fn() => redirect()->route('admin.users.index'));
});

// Admin & Editorial Staff Management Panel
Route::prefix('admin')->as('admin.')->middleware(['auth', 'role.editor'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);

    // Quick Approval actions for Contributor submissions
    Route::post('/news/{id}/approve', [AdminNewsController::class, 'approve'])->name('news.approve');
    Route::post('/news/{id}/reject', [AdminNewsController::class, 'reject'])->name('news.reject');

    // News Articles CRUD
    Route::resource('news', AdminNewsController::class);

    // Categories CRUD
    Route::resource('categories', AdminCategoryController::class);

    // Tags
    Route::get('/tags', [AdminTagController::class, 'index'])->name('tags.index');
    Route::post('/tags', [AdminTagController::class, 'store'])->name('tags.store');
    Route::put('/tags/{id}', [AdminTagController::class, 'update'])->name('tags.update');
    Route::delete('/tags/{id}', [AdminTagController::class, 'destroy'])->name('tags.destroy');

    // Static Pages CRUD
    Route::resource('pages', AdminPageController::class);

    // Ad Slots Management
    Route::get('/ad-slots', [AdminAdSlotController::class, 'index'])->name('ad-slots.index');
    Route::put('/ad-slots/{id}', [AdminAdSlotController::class, 'update'])->name('ad-slots.update');

    // Admin Only: User & Role Management
    Route::middleware(['role.admin'])->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::put('/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});
