<?php
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController as PublicNewsController;

// Public Homepage
Route::get('/', [HomeController::class, 'index']);

// Admin Login Page
Route::get('/admin/login', [AdminAuthController::class, 'showLogin']);

// Admin Login Submit
Route::post('/admin/login', [AdminAuthController::class, 'login']);
// Category Management
Route::resource('/admin/categories', CategoryController::class)
    ->names('admin.categories');
// Protected Admin Routes
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', function () {

    $totalNews = \App\Models\News::count();

    $totalCategories = \App\Models\Category::count();

    $publishedNews = \App\Models\News::where('is_published', true)->count();

    return view('admin.dashboard', compact(
        'totalNews',
        'totalCategories',
        'publishedNews'
    ));
});

   // Admin Logout
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

// Admin News Management
Route::resource('/admin/news', NewsController::class)
    ->names('admin.news');

});

// Public News Detail
Route::get('/news/{slug}', [PublicNewsController::class, 'show'])
    ->name('news.show');
    Route::view('/about', 'about')->name('about');
    Route::view('/contact', 'contact')->name('contact');