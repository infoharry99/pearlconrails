<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DatabaseSetupController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\TrackVisitor;

/*
|--------------------------------------------------------------------------
| Web Routes — Pearlcon Rail Services Ltd (pearlconrail.com)
|--------------------------------------------------------------------------
*/

/* Public Website Routes (with Visitor Analytics tracking) */
Route::middleware([TrackVisitor::class])->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/services', [PageController::class, 'services'])->name('services');
    Route::get('/products', [PageController::class, 'products'])->name('products');
    Route::get('/why-us', [PageController::class, 'whyUs'])->name('why-us');
    Route::get('/clients', [PageController::class, 'clients'])->name('clients');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');

    /* Blogs Frontend */
    Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
});

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

/* Database Create / Update Route */
Route::get('/setup-database', [DatabaseSetupController::class, 'setup'])->name('database.setup');

/* Admin Authentication Routes */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    /* Protected Admin Dashboard Routes */
    Route::middleware([AdminAuth::class])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'));

        /* Visitor Analytics */
        Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/{visitor}', [AdminAnalyticsController::class, 'show'])->name('analytics.show');
        Route::delete('/analytics/{visitor}', [AdminAnalyticsController::class, 'destroy'])->name('analytics.destroy');

        /* Enquiries CRUD */
        Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('/enquiries/create', [AdminEnquiryController::class, 'create'])->name('enquiries.create');
        Route::post('/enquiries', [AdminEnquiryController::class, 'store'])->name('enquiries.store');
        Route::get('/enquiries/{enquiry}/edit', [AdminEnquiryController::class, 'edit'])->name('enquiries.edit');
        Route::put('/enquiries/{enquiry}', [AdminEnquiryController::class, 'update'])->name('enquiries.update');
        Route::delete('/enquiries/{enquiry}', [AdminEnquiryController::class, 'destroy'])->name('enquiries.destroy');

        /* Blogs CRUD */
        Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
        Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('blogs.create');
        Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
        Route::post('/blogs/upload-image', [AdminBlogController::class, 'uploadEditorImage'])->name('blogs.upload-image');
        Route::get('/blogs/{blog}', [AdminBlogController::class, 'show'])->name('blogs.show');
        Route::get('/blogs/{blog}/edit', [AdminBlogController::class, 'edit'])->name('blogs.edit');
        Route::put('/blogs/{blog}', [AdminBlogController::class, 'update'])->name('blogs.update');
        Route::patch('/blogs/{blog}/toggle-status', [AdminBlogController::class, 'toggleStatus'])->name('blogs.toggle-status');
        Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');

        /* Admin Users CRUD */
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});

/* SEO & AI Crawler Routes */
Route::get('/sitemap.xml', function () {
    return response()->file(public_path('sitemap.xml'), ['Content-Type' => 'text/xml']);
});

Route::get('/robots.txt', function () {
    return response()->file(public_path('robots.txt'), ['Content-Type' => 'text/plain']);
});

Route::get('/llms.txt', function () {
    return response()->file(public_path('llms.txt'), ['Content-Type' => 'text/plain']);
});
