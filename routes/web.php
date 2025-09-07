<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\GameController as UserGameController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\WishlistController as UserWishlistController;
use App\Http\Controllers\User\ReviewController as UserReviewController;
use App\Http\Controllers\User\LibraryController as UserLibraryController;
use App\Http\Controllers\User\NotificationController as UserNotificationController;

use App\Http\Controllers\Developer\DashboardController as DevDashboard;
use App\Http\Controllers\Developer\GameController as DevGameController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;

use App\Http\Controllers\BugReportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WelcomeController;

// ==========================
// Public / Home
// ==========================
Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::get('/search-games', [UserGameController::class, 'search'])->name('games.search');

// Public Game Details (accessible to guests)
Route::get('/games/{game}', [UserGameController::class, 'showPublic'])->name('games.show.public');

// ==========================
// Authenticated Routes
// ==========================
Route::middleware('auth')->group(function () {

    // --------------------------
    // Cart Routes
    // --------------------------
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('add/{game}', [CartController::class, 'add'])->name('add');
        Route::post('remove/{game}', [CartController::class, 'remove'])->name('remove');
        Route::post('checkout', [CartController::class, 'checkout'])->name('checkout');
    });

    // --------------------------
    // Payment Routes
    // --------------------------
    Route::get('/checkout/{game}', [PaymentController::class, 'checkout'])->name('checkout');
    Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');

    // --------------------------
    // User Routes
    // --------------------------
    Route::prefix('user')->name('user.')->group(function () {

        // Library
        Route::get('library', [UserLibraryController::class, 'index'])->name('library.index');

        // Dashboard
        Route::get('dashboard', [UserDashboard::class,'index'])->name('dashboard');

        // Profile
        Route::get('profile', [UserProfileController::class, 'index'])->name('profile');
        Route::get('profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
        Route::post('profile/update', [UserProfileController::class, 'update'])->name('profile.update');

        // Games
        Route::get('games', [UserGameController::class, 'index'])->name('games.index');
        Route::get('games/live-search', [UserGameController::class, 'liveSearch'])->name('games.live-search');
        Route::get('games/{game}', [UserGameController::class,'show'])->name('games.show');

        // Reviews
        Route::post('games/{game}/review', [UserReviewController::class, 'store'])->name('games.review.store');
        Route::get('games/{game}/reviews', [UserReviewController::class, 'index'])->name('games.reviews.index');

        // Direct review CRUD
        Route::resource('reviews', UserReviewController::class)->only(['store', 'update', 'destroy']);

        // Wishlist
        Route::post('wishlist/toggle/{game}', [UserWishlistController::class, 'toggle'])->name('wishlist.toggle');
        Route::get('wishlist', [UserWishlistController::class, 'index'])->name('wishlist.index');
        Route::post('wishlist/add/{game}', [UserGameController::class, 'addToWishlist'])->name('wishlist.add');

        // Notifications
        Route::get('notifications', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/{id}/read', [UserNotificationController::class, 'markAsRead'])->name('notifications.read');

        // Checkout
        Route::get('checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('checkout', [\App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');

        // --------------------------
        // Bug Reports (User)
        // --------------------------
        Route::get('bug-report', [BugReportController::class, 'create'])->name('bugs.create');
        Route::post('bug-report', [BugReportController::class, 'store'])->name('bugs.store');
    });

    // --------------------------
    // Developer Routes
    // --------------------------
    Route::prefix('developer')->name('developer.')->group(function () {
        Route::get('dashboard', [DevDashboard::class,'index'])->name('dashboard');

        // Sales Overview
        Route::get('sales-overview', [DevDashboard::class,'salesOverview'])->name('sales.overview');

        // Resource routes (creates developer.games.index, developer.games.create, etc.)
        Route::resource('games', DevGameController::class);

        // Apply Sale / Discount
        Route::put('games/{game}/sale', [DevGameController::class, 'applySale'])->name('games.sale');
    });

    // --------------------------
    // Admin Routes
    // --------------------------
    Route::prefix('admin')->name('admin.')->group(function () {

        // Dashboard
        Route::get('dashboard', [AdminDashboard::class,'index'])->name('dashboard');

        // Profile
        Route::get('profile', [AdminProfileController::class, 'index'])->name('profile');
        Route::get('profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::post('profile/update', [AdminProfileController::class, 'update'])->name('profile.update');

        // Users CRUD
        Route::resource('users', AdminUserController::class);

        // Games CRUD + toggle featured
        Route::resource('games', AdminGameController::class);
        Route::post('games/{game}/toggle-featured', [AdminDashboard::class,'toggleFeatured'])->name('games.toggleFeatured');

        // --------------------------
        // Bug Reports (Admin)
        // --------------------------
        Route::prefix('bug-reports')->name('bugs.')->group(function () {
            Route::get('/', [BugReportController::class,'index'])->name('index');
            Route::post('{bug}/assign', [BugReportController::class,'assign'])->name('assign');
            Route::post('{bug}/resolve', [BugReportController::class,'resolve'])->name('resolve');
        });
    });
});

// ==========================
// Auth routes
// ==========================
require __DIR__.'/auth.php';
