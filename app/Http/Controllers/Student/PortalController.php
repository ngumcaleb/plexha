<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CompleteStudentOnboardingRequest;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Enums\ListingType;
use App\Models\Category;
use App\Models\Listing;
use App\Services\StudentProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function __construct(private readonly StudentProfileService $profiles) {}

    public function dashboard(Request $request): View|RedirectResponse
    {
        $user = $request->user()->load('studentProfile');
        if (! ($user->studentProfile?->preferences['onboarding_completed'] ?? false)) {
            return redirect()->route('student.onboarding');
        }

        $savedQuery = $user->savedListings()->whereHas('listing', fn ($q) => $q->publicActive());
        $featured = Listing::publicActive()->featured()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->orderByDesc('featured_at')->orderByDesc('approved_at')->limit(6)->get();

        $recent = Listing::publicActive()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->orderByDesc('approved_at')->limit(8)->get();
        $interests = $user->studentProfile?->preferences['interests'] ?? [];
        $personalized = empty($interests) ? collect() : Listing::publicActive()
            ->whereHas('category', fn ($query) => $query->whereIn('slug', $interests))
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->orderByDesc('featured_at')->orderByDesc('approved_at')->limit(8)->get();
        $categories = Category::active()->orderBy('sort_order')->orderBy('name')->get();

        $saved = $savedQuery->with(['listing.category', 'listing.business', 'listing.offerDetails', 'listing.opportunityDetails'])
            ->latest()->limit(4)->get()->map(fn ($item) => $item->listing);

        return view('portal.student.dashboard', compact('user', 'featured', 'recent', 'personalized', 'categories', 'saved'));
    }

    public function onboarding(Request $request): View|RedirectResponse
    {
        $user = $request->user()->load('studentProfile');
        if ($user->studentProfile?->preferences['onboarding_completed'] ?? false) {
            return redirect()->route('student.dashboard');
        }

        $categories = Category::active()->orderBy('sort_order')->orderBy('name')->get();
        $profile = $user->studentProfile;

        return view('portal.student.onboarding', compact('user', 'categories', 'profile'));
    }

    public function completeOnboarding(CompleteStudentOnboardingRequest $request): RedirectResponse
    {
        $this->profiles->completeOnboarding($request->user(), $request->validated());

        return redirect()->route('student.dashboard')->with('status', 'You’re all set. Let’s find something good.');
    }

    public function discover(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'in:offer,opportunity,event'],
            'category' => ['nullable', 'string', 'max:120'],
            'featured' => ['nullable', 'boolean'],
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
            })
            ->when(filter_var($validated['featured'] ?? false, FILTER_VALIDATE_BOOLEAN), fn ($q) => $q->featured());

        if (($validated['sort'] ?? 'recent') === 'ending_soon') {
            $query->orderByRaw('COALESCE(deadline, end_date, event_date) ASC')->orderByDesc('approved_at');
        } else {
            $query->orderByDesc('featured_at')->orderByDesc('approved_at');
        }

        $listings = $query->paginate(config('plexa.pagination.discovery'))->withQueryString();
        $categories = Category::active()->orderBy('sort_order')->orderBy('name')->get();

        $savedIds = $request->user()->savedListings()->whereIn('listing_id', $listings->getCollection()->pluck('id'))->pluck('listing_id')->flip();
        foreach ($listings as $listing) {
            $listing->is_saved = $savedIds->has($listing->id);
        }

        return view('portal.student.discover', compact('listings', 'categories', 'validated'));
    }

    public function saved(Request $request): View
    {
        $listings = $request->user()->savedListings()
            ->whereHas('listing', fn ($q) => $q->publicActive())
            ->with(['listing.category', 'listing.business', 'listing.offerDetails', 'listing.opportunityDetails'])
            ->latest()->paginate(config('plexa.pagination.discovery'))
            ->through(fn ($saved) => $saved->listing);

        return view('portal.student.saved', compact('listings'));
    }

    public function save(Request $request, int $listing): RedirectResponse
    {
        $model = Listing::publicActive()->findOrFail($listing);
        $request->user()->savedListings()->firstOrCreate(['listing_id' => $model->id]);

        return back()->with('status', 'Listing saved.');
    }

    public function unsave(Request $request, int $listing): RedirectResponse
    {
        $request->user()->savedListings()->where('listing_id', $listing)->delete();

        return back()->with('status', 'Listing removed from saved.');
    }

    public function profile(Request $request): View
    {
        $user = $request->user()->load('studentProfile');
        $categories = Category::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('portal.student.profile', compact('user', 'categories'));
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $this->profiles->update($request->user(), $request->validated());

        return back()->with('status', 'Profile updated.');
    }
}
