<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;

// ================= CLIENT =================
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\CarController;
use App\Http\Controllers\Client\RentalController;
use App\Http\Controllers\Client\ReviewController;
use App\Http\Controllers\Client\FavoriteController;
use App\Http\Controllers\Client\ChatController;
use App\Http\Controllers\Client\PromoCodeController;

// ================= ADMIN =================
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\PromoCodeController as AdminPromoCodeController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\Admin\LogController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ================= HOME =================

Route::get('/', [HomeController::class, 'index'])->name('home');

// ================= DASHBOARD =================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ================= PROFILE GLOBAL =================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ================= CLIENT ROUTES =================

Route::middleware(['auth', 'verified'])->group(function () {

    // ===== CLIENT PROFILE =====

    Route::get('/client/profile', [ClientProfileController::class, 'edit'])
        ->name('client.profile.edit');

    Route::patch('/client/profile', [ClientProfileController::class, 'update'])
        ->name('client.profile.update');

    Route::post('/client/profile/license', [ClientProfileController::class, 'uploadLicense'])
        ->name('client.profile.license');

    Route::post('/client/profile/payment-method', [PaymentController::class, 'addCard'])
        ->name('client.payment.add');

    // ===== CARS =====

    Route::get('/cars', [CarController::class, 'index'])
        ->name('client.cars.index');

    Route::get('/cars/{car}', [CarController::class, 'show'])
        ->name('client.cars.show');

    // ===== RENTALS =====

    Route::get('/cars/{car}/rent', [RentalController::class, 'create'])
        ->name('client.rentals.create');

    Route::post('/cars/{car}/rent', [RentalController::class, 'store'])
        ->name('client.rentals.store');

    Route::get('/rentals', [RentalController::class, 'index'])
        ->name('client.rentals.index');

    Route::get('/rentals/{rental}', [RentalController::class, 'show'])
        ->name('client.rentals.show');

    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])
        ->name('client.rentals.cancel');

    Route::get('/rentals/{rental}/invoice', [RentalController::class, 'downloadInvoice'])
        ->name('client.rentals.invoice');

    // ===== STRIPE PAYMENT =====

    Route::get('/rentals/{rental}/checkout', [PaymentController::class, 'checkout'])
        ->name('client.payment.checkout');

    Route::post('/rentals/{rental}/pay', [PaymentController::class, 'processPayment'])
        ->name('client.payment.process');

    Route::get('/rentals/{rental}/payment-success', [PaymentController::class, 'success'])
        ->name('client.payment.success');

    Route::post('/rentals/{rental}/refund', [PaymentController::class, 'refund'])
        ->name('client.payment.refund');

    // ===== REVIEWS =====

    Route::post('/cars/{car}/reviews', [ReviewController::class, 'store'])
        ->name('client.reviews.store');

    // ===== FAVORITES =====

    Route::post('/cars/{car}/favorite', [FavoriteController::class, 'toggle'])
        ->name('client.favorites.toggle');

    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('client.favorites.index');

    // ===== CHAT =====

    Route::get('/chat', [ChatController::class, 'index'])
        ->name('client.chat.index');

    Route::post('/chat', [ChatController::class, 'send'])
        ->name('client.chat.send');

    Route::get('/chat/messages', [ChatController::class, 'getMessages'])
        ->name('client.chat.messages');

    // ===== PROMO CODES =====

    Route::post('/promo/validate', [PromoCodeController::class, 'validate'])
        ->name('client.promo.validate');
});

// ================= STRIPE WEBHOOK =================

Route::post('/stripe/webhook', [PaymentController::class, 'webhook'])
    ->name('stripe.webhook');

// ================= ADMIN ROUTES =================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // ===== DASHBOARD =====

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        // ===== CARS =====

        Route::resource('cars', AdminCarController::class);

        // ===== RENTALS =====

        Route::get('/rentals', [AdminRentalController::class, 'index'])
            ->name('rentals.index');

        Route::get('/rentals/{rental}', [AdminRentalController::class, 'show'])
            ->name('rentals.show');

        Route::patch('/rentals/{rental}/status', [AdminRentalController::class, 'updateStatus'])
            ->name('rentals.status');

        // ===== USERS =====

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggle'])
            ->name('users.toggle');

        Route::post('/users', [AdminUserController::class, 'store'])
            ->name('users.store');

        // ===== PROMO CODES =====

        Route::resource('promo-codes', AdminPromoCodeController::class);

        // ===== REVIEWS =====

        Route::get('/reviews', [AdminReviewController::class, 'index'])
            ->name('reviews.index');

        Route::patch('/reviews/{review}/approve', [AdminReviewController::class, 'approve'])
            ->name('reviews.approve');

        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])
            ->name('reviews.destroy');

        // ===== DRIVERS =====

        Route::resource('drivers', DriverController::class);

        // ===== ADMIN CHAT =====

        Route::get('/chat', [AdminChatController::class, 'index'])
            ->name('chat.index');

        Route::get('/chat/{user}', [AdminChatController::class, 'conversation'])
            ->name('chat.conversation');

        Route::post('/chat/{user}', [AdminChatController::class, 'send'])
            ->name('chat.send');

        // ===== STATS =====

        Route::get('/stats', [StatsController::class, 'index'])
            ->name('stats.index');

        Route::get('/stats/data', [StatsController::class, 'data'])
            ->name('stats.data');

        // ===== LOGS =====

        Route::get('/logs', [LogController::class, 'index'])
            ->name('logs.index');

        Route::get('/logs/export', [LogController::class, 'export'])
            ->name('logs.export');
    });

require __DIR__.'/auth.php';