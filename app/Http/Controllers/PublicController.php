<?php

namespace App\Http\Controllers;

use App\Enums\ListingType;
use App\Models\Business;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Report;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $featured = Listing::publicActive()->featured()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->orderByDesc('featured_at')->limit(6)->get();

        $recent = Listing::publicActive()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->orderByDesc('approved_at')->limit(8)->get();

        $categories = Category::active()->orderBy('sort_order')->orderBy('name')->get();
        $localBusinesses = Business::verified()
            ->whereHas('owner', fn ($query) => $query->where('status', 'active'))
            ->with('category')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $stats = [
            'listings' => Listing::publicActive()->count(),
            'businesses' => Business::verified()->whereHas('owner', fn ($query) => $query->where('status', 'active'))->count(),
            'categories' => $categories->count(),
        ];

        return view('public.home', compact('featured', 'recent', 'categories', 'localBusinesses', 'stats'));
    }

    public function explore(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'in:offer,opportunity,event'],
            'category' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'in:recent,ending_soon'],
        ]);

        $query = Listing::publicActive()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->when($validated['q'] ?? null, function ($q, string $search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereLike('title', '%'.$search.'%')
                        ->orWhereLike('description', '%'.$search.'%')
                        ->orWhereHas('business', fn ($b) => $b->whereLike('name', '%'.$search.'%'));
                });
            })
            ->when($validated['type'] ?? null, fn ($q, string $type) => $q->where('type', ListingType::from($type)))
            ->when($validated['category'] ?? null, function ($q, string $category) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $category)->orWhere('id', $category));
            });

        if (($validated['sort'] ?? 'recent') === 'ending_soon') {
            $query->orderByRaw('COALESCE(deadline, end_date, event_date) ASC')->orderByDesc('approved_at');
        } else {
            $query->orderByDesc('featured_at')->orderByDesc('approved_at');
        }

        $listings = $query->paginate(12)->withQueryString();
        $categories = Category::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('public.explore', compact('listings', 'categories', 'validated'));
    }

    public function business(string $slug): View
    {
        $business = Business::verified()
            ->where('slug', $slug)
            ->whereHas('owner', fn ($q) => $q->where('status', 'active'))
            ->with('category')
            ->firstOrFail();

        $listings = $business->listings()
            ->publicActive()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->orderByDesc('approved_at')
            ->paginate(12);

        return view('public.business', compact('business', 'listings'));
    }

    public function listing(Request $request, string $slug): View
    {
        $listing = Listing::publicActive()
            ->where('slug', $slug)
            ->with(['category', 'business.category', 'offerDetails', 'opportunityDetails'])
            ->firstOrFail();

        $related = Listing::publicActive()
            ->where('category_id', $listing->category_id)
            ->whereKeyNot($listing->id)
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->limit(3)->get();

        $hasApplied = $request->user()?->role?->value === 'student'
            ? $request->user()->opportunityApplications()->where('listing_id', $listing->id)->exists()
            : false;

        return view('public.listing', compact('listing', 'related', 'hasApplied'));
    }

    public function report(Request $request, string $slug): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'in:inaccurate,expired,inappropriate,suspicious,other'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $listing = Listing::publicActive()->where('slug', $slug)->firstOrFail();

        Report::create([
            'reporter_user_id' => auth()->id(),
            'subject_type' => 'listing',
            'subject_id' => $listing->id,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => 'open',
        ]);

        return back()->with('status', 'Thank you. Our moderation team will review this report.');
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('public.home')->with('status', 'Your email has been verified.');
    }
}
