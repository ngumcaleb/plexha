<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Business\BusinessListingController;
use App\Http\Controllers\Api\V1\Business\BusinessProfileController;
use App\Http\Controllers\Api\V1\BusinessPublicController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\DeviceTokenController;
use App\Http\Controllers\Api\V1\DiscoveryController;
use App\Http\Controllers\Api\V1\ListingController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OpportunityApplicationController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\SavedListingController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok']));

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:auth');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:auth');
});

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/discover', [DiscoveryController::class, 'index']);
Route::get('/businesses/{business:slug}', [BusinessPublicController::class, 'show']);
Route::get('/listings/{listing:slug}', [ListingController::class, 'show']);

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/email/verification-notification', [AuthController::class, 'sendVerificationEmail'])->middleware('throttle:6,1');
    });

    Route::prefix('me')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::patch('/profile', [ProfileController::class, 'update']);
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
        Route::post('/device-tokens', [DeviceTokenController::class, 'store']);
        Route::delete('/device-tokens/{token}', [DeviceTokenController::class, 'destroy']);
    });

    Route::post('/reports', [ReportController::class, 'store'])->middleware('throttle:submissions');

    Route::middleware('role:student')->group(function () {
        Route::get('/saved', [SavedListingController::class, 'index']);
        Route::post('/saved/{listing}', [SavedListingController::class, 'store']);
        Route::delete('/saved/{listing}', [SavedListingController::class, 'destroy']);
        Route::post('/listings/{listing:slug}/applications', [OpportunityApplicationController::class, 'store'])->middleware('throttle:submissions');
    });

    Route::middleware('role:business')->prefix('business')->group(function () {
        Route::get('/profile', [BusinessProfileController::class, 'show']);
        Route::patch('/profile', [BusinessProfileController::class, 'update'])->middleware('throttle:submissions');
        Route::get('/listings', [BusinessListingController::class, 'index']);
        Route::post('/listings', [BusinessListingController::class, 'store'])->middleware('throttle:submissions');
        Route::get('/listings/{listing}', [BusinessListingController::class, 'show']);
        Route::get('/listings/{listing}/applications', [BusinessListingController::class, 'applications']);
        Route::patch('/listings/{listing}', [BusinessListingController::class, 'update'])->middleware('throttle:submissions');
        Route::post('/listings/{listing}/submit', [BusinessListingController::class, 'submit'])->middleware('throttle:submissions');
        Route::post('/listings/{listing}/pause', [BusinessListingController::class, 'pause']);
        Route::post('/listings/{listing}/request-changes', [BusinessListingController::class, 'requestChanges']);
    });
});
