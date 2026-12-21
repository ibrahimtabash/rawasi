<?php

use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationPledgeController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(['prefix' => LaravelLocalization::setLocale()], function () {

    // Marketing site — React single-page application rendered through Inertia.
    Route::middleware(HandleInertiaRequests::class)->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/about', [HomeController::class, 'about'])->name('about');
        Route::get('/product', [HomeController::class, 'product'])->name('products');
        Route::get('/support', [HomeController::class, 'support'])->name('support');
        Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
        Route::post('/contact', [HomeController::class, 'submitContact'])->middleware('throttle:5,1')->name('contact.submit');
        Route::get('/donate', [HomeController::class, 'donate'])->name('donate');
        Route::post('/donate', [HomeController::class, 'submitDonate'])->middleware('throttle:5,1')->name('donate.submit');
    });

    // Admin dashboard — only users flagged as admins (php artisan rawasi:admin you@example.com).
    Route::middleware(['auth', 'verified', EnsureUserIsAdmin::class])->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::prefix('dashboard')->name('admin.')->group(function () {
            Route::get('messages/export', [ContactMessageController::class, 'export'])->name('messages.export');
            Route::post('messages/{message}/unread', [ContactMessageController::class, 'markUnread'])->name('messages.unread');
            Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);

            Route::get('donations/export', [DonationPledgeController::class, 'export'])->name('donations.export');
            Route::resource('donations', DonationPledgeController::class)->only(['index', 'show', 'update', 'destroy']);
        });
    });
});

require __DIR__.'/settings.php';
