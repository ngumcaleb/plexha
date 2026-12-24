<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\ModerationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function __construct(private readonly ModerationService $moderation) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:pending_review,approved,rejected,paused,expired,archived,draft,all'],
            'type' => ['nullable', 'string', 'in:offer,opportunity,event'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $status = $validated['status'] ?? 'pending_review';

        $listings = Listing::query()
            ->with(['business.owner', 'category', 'offerDetails', 'opportunityDetails'])
            ->when($status !== 'all', fn ($q) => $q->where('status', ListingStatus::from($status)))
            ->when($validated['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($validated['q'] ?? null, fn ($q, $term) => $q->whereLike('title', '%'.$term.'%'))
            ->latest('submitted_at')->paginate(20)->withQueryString();

        return view('admin.listings.index', compact('listings', 'validated', 'status'));
    }

    public function show(Listing $listing): View
    {
        $listing->load(['business.owner', 'category', 'offerDetails', 'opportunityDetails', 'approver:id,name']);
        $history = $listing->reviewActions()->with('reviewer:id,name')->latest()->get();

        return view('admin.listings.show', compact('listing', 'history'));
    }

    public function moderate(Request $request, Listing $listing): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve,reject,request_correction,pause,archive'],
            'reason' => ['required_if:action,reject,request_correction', 'nullable', 'string', 'max:1000'],
        ]);

        $status = match ($data['action']) {
            'approve' => ListingStatus::Approved,
            'reject' => ListingStatus::Rejected,
            'request_correction' => ListingStatus::PendingReview,
            'pause' => ListingStatus::Paused,
            'archive' => ListingStatus::Archived,
        };

        try {
            $this->moderation->reviewListing($listing, $status, $request->user(), $data['reason'] ?? null);
        } catch (DomainException $exception) {
            return back()->withErrors(['status' => $exception->getMessage()]);
        }

        return back()->with('status', 'Listing moderation saved and owner notified.');
    }
}
