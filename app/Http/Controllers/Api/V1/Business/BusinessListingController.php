<?php

namespace App\Http\Controllers\Api\V1\Business;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreListingRequest;
use App\Http\Requests\Api\UpdateListingRequest;
use App\Http\Resources\Api\OwnerListingResource;
use App\Models\Listing;
use App\Services\ListingService;
use App\Support\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BusinessListingController extends Controller
{
    public function __construct(private readonly ListingService $listings) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:draft,pending_review,approved,rejected,paused,expired,archived,active'],
            'type' => ['nullable', 'string', 'in:offer,opportunity,event'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $business = $request->user()->business()->firstOrFail();
        $query = $business->listings()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->latest();

        if (($validated['status'] ?? null) === 'active') {
            $query->publicActive();
        } elseif (isset($validated['status'])) {
            $query->where('status', ListingStatus::from($validated['status']));
        }

        if (isset($validated['type'])) {
            $query->where('type', ListingType::from($validated['type']));
        }

        return OwnerListingResource::collection(
            $query->paginate($validated['per_page'] ?? config('plexa.pagination.management'))
        );
    }

    public function show(Request $request, int $listing): JsonResponse
    {
        $model = $request->user()->business()->firstOrFail()->listings()
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->findOrFail($listing);

        $this->authorize('view', $model);

        return response()->json([
            'listing' => new OwnerListingResource($model),
            'review_history' => $model->reviewActions()->with('reviewer:id,name')->latest()->get(),
        ]);
    }

    public function store(StoreListingRequest $request): JsonResponse
    {
        $business = $request->user()->business()->firstOrFail();
        $this->authorize('create', Listing::class);

        $data = $request->validated();
        $this->attachMedia($request, $data);

        $submit = (bool) ($data['submit'] ?? false);
        unset($data['submit']);

        $listing = $this->listings->create($business, $data, $submit);

        return response()->json(['message' => $submit ? 'Listing submitted for review.' : 'Draft saved.', 'listing' => new OwnerListingResource($listing)], 201);
    }

    public function update(UpdateListingRequest $request, int $listing): JsonResponse
    {
        $model = $request->user()->business()->firstOrFail()->listings()->findOrFail($listing);
        $this->authorize('update', $model);

        $data = $request->validated();
        $this->attachMedia($request, $data);

        $model = $this->listings->update($model, $data, $request->user());

        return response()->json(['message' => 'Listing updated.', 'listing' => new OwnerListingResource($model)]);
    }

    public function submit(Request $request, int $listing): JsonResponse
    {
        $model = $request->user()->business()->firstOrFail()->listings()->findOrFail($listing);
        $this->authorize('submit', $model);

        $duplicate = $model->business->listings()
            ->where('title', $model->title)
            ->where('status', ListingStatus::PendingReview)
            ->whereKeyNot($model->id)
            ->exists();

        if ($duplicate) {
            return response()->json(['message' => 'A listing with this title is already awaiting review.'], 422);
        }

        $model = $this->listings->submit($model);

        return response()->json(['message' => 'Listing submitted for review.', 'listing' => new OwnerListingResource($model)]);
    }

    public function pause(Request $request, int $listing): JsonResponse
    {
        $model = $request->user()->business()->firstOrFail()->listings()->findOrFail($listing);
        $this->authorize('pause', $model);

        $model = $this->listings->pause($model, $request->user());

        return response()->json(['message' => 'Listing paused.', 'listing' => new OwnerListingResource($model)]);
    }

    public function requestChanges(Request $request, int $listing): JsonResponse
    {
        $model = $request->user()->business()->firstOrFail()->listings()->findOrFail($listing);
        $this->authorize('requestChanges', $model);

        $model = $this->listings->requestChanges($model);

        return response()->json(['message' => 'Listing resubmitted for review.', 'listing' => new OwnerListingResource($model)]);
    }

    public function applications(Request $request, int $listing): JsonResponse
    {
        $model = $request->user()->business()->firstOrFail()->listings()->findOrFail($listing);
        $this->authorize('view', $model);
        abort_unless($model->type === ListingType::Opportunity, 404);

        $applications = $model->applications()->latest()->paginate(20);

        return response()->json([
            'data' => $applications->getCollection()->map(fn ($app) => [
                'id' => $app->id,
                'applicant_name' => $app->applicant_name,
                'applicant_email' => $app->applicant_email,
                'phone' => $app->phone,
                'cover_letter' => $app->cover_letter,
                'resume_url' => $app->resume_url,
                'answers' => $app->answers ?? [],
                'status' => $app->status,
                'submitted_at' => $app->created_at?->toIso8601String(),
            ])->values()->all(),
            'meta' => [
                'current_page' => $applications->currentPage(),
                'last_page' => $applications->lastPage(),
                'per_page' => $applications->perPage(),
                'total' => $applications->total(),
            ],
        ]);
    }

    private function attachMedia(Request $request, array &$data): void
    {
        if ($request->hasFile('media')) {
            $data['media'] = MediaUploader::store($request->file('media'), 'listings');
        } else {
            unset($data['media']);
        }
    }
}
