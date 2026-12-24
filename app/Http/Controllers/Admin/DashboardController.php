<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessStatus;
use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Listing;
use App\Models\Report;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'pending_businesses' => Business::where('verification_status', BusinessStatus::Pending)->count(),
            'pending_listings' => Listing::where('status', ListingStatus::PendingReview)->count(),
            'open_reports' => Report::where('status', 'open')->count(),
            'active_listings' => Listing::publicActive()->count(),
            'verified_businesses' => Business::verified()->count(),
        ];

        $recentListings = Listing::where('status', ListingStatus::PendingReview)
            ->with(['business', 'category'])
            ->latest('submitted_at')->limit(8)->get();

        $recentBusinesses = Business::where('verification_status', BusinessStatus::Pending)
            ->with(['owner', 'category'])
            ->latest()->limit(8)->get();

        return view('admin.dashboard', compact('counts', 'recentListings', 'recentBusinesses'));
    }
}
