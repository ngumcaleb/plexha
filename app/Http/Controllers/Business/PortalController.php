<?php

namespace App\Http\Controllers\Business;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateBusinessProfileRequest;
use App\Services\BusinessProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function __construct(private readonly BusinessProfileService $profiles) {}

    public function dashboard(Request $request): View
    {
        $business = $request->user()->business()->with('category')->firstOrFail();
        $listings = $business->listings()
            ->with(['category', 'offerDetails', 'opportunityDetails'])
            ->orderByDesc('updated_at')->limit(6)->get();

        $counts = [];
        foreach (ListingStatus::cases() as $status) {
            $counts[$status->value] = $business->listings()->where('status', $status)->count();
        }

        $unreadCount = $request->user()->notifications()->unread()->count();
        $reviewHistory = $business->reviewActions()->with('reviewer:id,name')->latest()->limit(6)->get();

        return view('portal.business.dashboard', compact('business', 'listings', 'counts', 'unreadCount', 'reviewHistory'));
    }

    public function profile(Request $request): View
    {
        $business = $request->user()->business()->with('category')->firstOrFail();
        $reviewHistory = $business->reviewActions()->with('reviewer:id,name')->latest()->limit(10)->get();

        return view('portal.business.profile', compact('business', 'reviewHistory'));
    }

    public function updateProfile(UpdateBusinessProfileRequest $request): RedirectResponse
    {
        $business = $request->user()->business()->firstOrFail();
        $this->authorize('update', $business);

        $this->profiles->update($business, $request->user(), $request->validated());

        return back()->with('status', 'Business profile updated.');
    }
}
