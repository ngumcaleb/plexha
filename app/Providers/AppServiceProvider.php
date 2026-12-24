<?php

namespace App\Providers;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Models\Business;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use App\Policies\BusinessPolicy;
use App\Policies\ListingPolicy;
use App\Policies\ReportPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip())->response(function () {
                return response()->json(['message' => 'Too many authentication attempts. Please try again shortly.'], 429);
            });
        });

        RateLimiter::for('submissions', function (Request $request) {
            return Limit::perMinute(20)->by(optional($request->user())->id ?: $request->ip())->response(function () {
                return response()->json(['message' => 'Too many submissions. Please try again shortly.'], 429);
            });
        });

        Gate::policy(Business::class, BusinessPolicy::class);
        Gate::policy(Listing::class, ListingPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        View::composer('components.layout.admin', function ($view) {
            $user = auth()->user();
            $view->with([
                'pendingBusinesses' => $user?->can('moderate businesses') ? Business::where('verification_status', BusinessStatus::Pending)->count() : 0,
                'pendingListings' => $user?->can('moderate listings') ? Listing::where('status', ListingStatus::PendingReview)->count() : 0,
                'openReports' => $user?->can('moderate reports') ? Report::where('status', 'open')->count() : 0,
            ]);
        });
    }
}
