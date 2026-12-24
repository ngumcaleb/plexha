<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BusinessController as AdminBusinessController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FeaturedController as AdminFeaturedController;
use App\Http\Controllers\Admin\ListingController as AdminListingController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Business\ListingController as BusinessListingController;
use App\Http\Controllers\Business\PortalController as BusinessPortalController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Portal\AuthController as PortalAuthController;
use App\Http\Controllers\Portal\NotificationController as PortalNotificationController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\PortalController as StudentPortalController;
use App\Http\Controllers\Student\OpportunityApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/explore', [PublicController::class, 'explore'])->name('public.explore');
Route::get('/b/{business:slug}', [PublicController::class, 'business'])->name('public.businesses.show');
Route::get('/listings/{listing:slug}', [PublicController::class, 'listing'])->name('public.listings.show');
Route::post('/listings/{listing:slug}/report', [PublicController::class, 'report'])->name('public.listings.report')->middleware('throttle:10,1');

Route::get('/login', [PortalAuthController::class, 'showSharedLogin'])->name('portal.login');
Route::post('/login', [PortalAuthController::class, 'sharedLogin'])->middleware('throttle:auth')->name('portal.login.attempt');

Route::middleware('guest')->group(function () {
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:auth')->name('password.update');
});

Route::post('/listings/{slug}/apply', [OpportunityApplicationController::class, 'store'])
    ->middleware(['auth', 'active', 'role:student', 'throttle:submissions'])
    ->name('public.listings.apply');

Route::get('/email/verify/{id}/{hash}', [PublicController::class, 'verifyEmail'])
    ->middleware(['auth', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

foreach (['student', 'business'] as $portal) {
    Route::prefix($portal)->name($portal.'.')->group(function () use ($portal) {
        Route::get('/login', fn () => redirect()->route('portal.login'))->name('login');
        Route::post('/login', [PortalAuthController::class, 'sharedLogin'])->middleware('throttle:auth')->name('login.attempt');

        Route::middleware('guest')->group(function () use ($portal) {
            Route::get('/register', [PortalAuthController::class, 'showRegister'])->defaults('portal', $portal)->name('register');
            Route::post('/register', [PortalAuthController::class, 'register'])->defaults('portal', $portal)->middleware('throttle:auth')->name('register.store');
        });

        Route::post('/logout', [PortalAuthController::class, 'logout'])->defaults('portal', $portal)->middleware('auth')->name('logout');

        Route::middleware(['auth', 'active', 'role:'.$portal, 'student.onboarded', 'portal.no-cache'])->group(function () use ($portal) {
            if ($portal === 'student') {
                Route::get('/', [StudentPortalController::class, 'dashboard'])->name('dashboard');
                Route::get('/onboarding', [StudentPortalController::class, 'onboarding'])->name('onboarding');
                Route::post('/onboarding', [StudentPortalController::class, 'completeOnboarding'])->name('onboarding.complete');
                Route::get('/discover', [StudentPortalController::class, 'discover'])->name('discover');
                Route::get('/saved', [StudentPortalController::class, 'saved'])->name('saved');
                Route::post('/saved/{listing}', [StudentPortalController::class, 'save'])->name('saved.store');
                Route::delete('/saved/{listing}', [StudentPortalController::class, 'unsave'])->name('saved.destroy');
                Route::get('/profile', [StudentPortalController::class, 'profile'])->name('profile');
                Route::patch('/profile', [StudentPortalController::class, 'updateProfile'])->name('profile.update');
            } else {
                Route::get('/', [BusinessPortalController::class, 'dashboard'])->name('dashboard');
                Route::get('/profile', [BusinessPortalController::class, 'profile'])->name('profile');
                Route::patch('/profile', [BusinessPortalController::class, 'updateProfile'])->name('profile.update');
                Route::get('/listings', [BusinessListingController::class, 'index'])->name('listings.index');
                Route::get('/listings/create', [BusinessListingController::class, 'create'])->name('listings.create');
                Route::post('/listings', [BusinessListingController::class, 'store'])->name('listings.store');
                Route::get('/listings/{listing}', [BusinessListingController::class, 'show'])->name('listings.show');
                Route::get('/listings/{listing}/edit', [BusinessListingController::class, 'edit'])->name('listings.edit');
                Route::get('/listings/{listing}/applications', [BusinessListingController::class, 'applications'])->name('listings.applications');
                Route::patch('/listings/{listing}', [BusinessListingController::class, 'update'])->name('listings.update');
                Route::post('/listings/{listing}/submit', [BusinessListingController::class, 'submit'])->name('listings.submit');
                Route::post('/listings/{listing}/pause', [BusinessListingController::class, 'pause'])->name('listings.pause');
                Route::post('/listings/{listing}/request-changes', [BusinessListingController::class, 'requestChanges'])->name('listings.request-changes');
            }

            Route::get('/notifications', [PortalNotificationController::class, 'index'])->defaults('portal', $portal)->name('notifications.index');
            Route::post('/notifications/{notification}/read', [PortalNotificationController::class, 'markRead'])->name('notifications.read');
            Route::post('/notifications/read-all', [PortalNotificationController::class, 'markAllRead'])->name('notifications.read-all');
        });
    });
}

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware(['guest', 'throttle:auth'])->name('login.attempt');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('logout');

    Route::middleware(['auth', 'active', 'role:admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->middleware('permission:view admin dashboard')->name('dashboard');

        Route::middleware('permission:moderate businesses')->group(function () {
            Route::get('/businesses', [AdminBusinessController::class, 'index'])->name('businesses.index');
            Route::get('/businesses/{business}', [AdminBusinessController::class, 'show'])->name('businesses.show');
            Route::post('/businesses/{business}/status', [AdminBusinessController::class, 'moderate'])->name('businesses.moderate');
        });

        Route::middleware('permission:moderate listings')->group(function () {
            Route::get('/listings', [AdminListingController::class, 'index'])->name('listings.index');
            Route::get('/listings/{listing}', [AdminListingController::class, 'show'])->name('listings.show');
            Route::post('/listings/{listing}/status', [AdminListingController::class, 'moderate'])->name('listings.moderate');
        });

        Route::middleware('permission:feature listings')->group(function () {
            Route::get('/featured', [AdminFeaturedController::class, 'index'])->name('featured.index');
            Route::post('/featured/{listing}/toggle', [AdminFeaturedController::class, 'toggle'])->name('featured.toggle');
        });

        Route::middleware('permission:moderate reports')->group(function () {
            Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
            Route::post('/reports/{report}/decision', [AdminReportController::class, 'decision'])->name('reports.decision');
        });

        Route::middleware('permission:manage categories')->group(function () {
            Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
            Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
            Route::patch('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        });

        Route::middleware('permission:manage users')->group(function () {
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');
        });

        Route::middleware('permission:manage settings')->group(function () {
            Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
            Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
        });
    });
});
