<?php

namespace App\Http\Controllers\Business;

use App\Enums\ApplicationMethod;
use App\Enums\DiscountType;
use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\OpportunityType;
use App\Enums\RedemptionMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreListingRequest;
use App\Http\Requests\Api\UpdateListingRequest;
use App\Models\Category;
use App\Models\Listing;
use App\Services\ListingService;
use App\Support\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function __construct(private readonly ListingService $listings) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:all,draft,pending_review,approved,rejected,paused,expired,archived,active'],
            'type' => ['nullable', 'string', 'in:offer,opportunity,event'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $business = $request->user()->business()->firstOrFail();
        $query = $business->listings()
            ->with(['category', 'offerDetails', 'opportunityDetails'])
            ->latest();

        $status = $validated['status'] ?? 'all';
        if ($status === 'active') {
            $query->publicActive();
        } elseif ($status !== 'all') {
            $query->where('status', ListingStatus::from($status));
        }

        if (isset($validated['type'])) {
            $query->where('type', ListingType::from($validated['type']));
        }

        if ($validated['q'] ?? null) {
            $query->whereLike('title', '%'.$validated['q'].'%');
        }

        $listings = $query->paginate(config('plexa.pagination.management'))->withQueryString();

        return view('portal.business.listings.index', compact('business', 'listings', 'status', 'validated'));
    }

    public function create(): View
    {
        $this->authorize('create', Listing::class);

        return view('portal.business.listings.form', array_merge([
            'listing' => null,
            'categories' => $this->categories(),
        ], $this->formOptions()));
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $this->authorize('create', Listing::class);

        $business = $request->user()->business()->firstOrFail();
        $data = $request->validated();
        $this->attachMedia($request, $data);

        $submit = (bool) ($data['submit'] ?? false);
        unset($data['submit']);

        $listing = $this->listings->create($business, $data, $submit);

        return redirect()->route('business.listings.show', $listing)
            ->with('status', $submit ? 'Listing submitted for review.' : 'Draft saved.');
    }

    public function show(Request $request, int $listing): View
    {
        $model = $this->findListing($request, $listing);
        $this->authorize('view', $model);
        $model->loadCount('applications');

        $reviewHistory = $model->reviewActions()->with('reviewer:id,name')->latest()->get();

        return view('portal.business.listings.show', [
            'listing' => $model,
            'business' => $model->business,
            'reviewHistory' => $reviewHistory,
        ]);
    }

    public function applications(Request $request, int $listing): View
    {
        $model = $this->findListing($request, $listing);
        $this->authorize('view', $model);
        abort_unless($model->type === ListingType::Opportunity, 404);

        $applications = $model->applications()->latest()->paginate(20);

        return view('portal.business.listings.applications', [
            'listing' => $model,
            'applications' => $applications,
        ]);
    }

    public function edit(Request $request, int $listing): View
    {
        $model = $this->findListing($request, $listing);
        $this->authorize('update', $model);

        return view('portal.business.listings.form', array_merge([
            'listing' => $model,
            'categories' => $this->categories(),
        ], $this->formOptions()));
    }

    public function update(UpdateListingRequest $request, int $listing): RedirectResponse
    {
        $model = $this->findListing($request, $listing);
        $this->authorize('update', $model);

        $data = $request->validated();
        $this->attachMedia($request, $data);

        $model = $this->listings->update($model, $data, $request->user());

        return redirect()->route('business.listings.show', $model)->with('status', 'Listing updated.');
    }

    public function submit(Request $request, int $listing): RedirectResponse
    {
        $model = $this->findListing($request, $listing);
        $this->authorize('submit', $model);

        $duplicate = $model->business->listings()
            ->where('title', $model->title)
            ->where('status', ListingStatus::PendingReview)
            ->whereKeyNot($model->id)
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['title' => 'A listing with this title is already awaiting review.']);
        }

        $this->listings->submit($model);

        return back()->with('status', 'Listing submitted for review.');
    }

    public function pause(Request $request, int $listing): RedirectResponse
    {
        $model = $this->findListing($request, $listing);
        $this->authorize('pause', $model);

        $this->listings->pause($model, $request->user());

        return back()->with('status', 'Listing paused.');
    }

    public function requestChanges(Request $request, int $listing): RedirectResponse
    {
        $model = $this->findListing($request, $listing);
        $this->authorize('requestChanges', $model);

        $this->listings->requestChanges($model);

        return back()->with('status', 'Listing resubmitted for review.');
    }

    private function findListing(Request $request, int $listing): Listing
    {
        return $request->user()->business()->firstOrFail()->listings()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->findOrFail($listing);
    }

    private function attachMedia(Request $request, array &$data): void
    {
        if ($request->hasFile('media')) {
            $data['media'] = MediaUploader::store($request->file('media'), 'listings');
        } else {
            unset($data['media']);
        }
    }

    private function categories(): array
    {
        return Category::active()->orderBy('sort_order')->orderBy('name')->pluck('name', 'id')->all();
    }

    private function formOptions(): array
    {
        return [
            'types' => collect(ListingType::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all(),
            'discountTypes' => collect(DiscountType::cases())->mapWithKeys(fn ($case) => [$case->value => Str::headline($case->value)])->all(),
            'redemptionMethods' => collect(RedemptionMethod::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all(),
            'applicationMethods' => collect(ApplicationMethod::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all(),
            'opportunityTypes' => collect(OpportunityType::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all(),
        ];
    }
}
