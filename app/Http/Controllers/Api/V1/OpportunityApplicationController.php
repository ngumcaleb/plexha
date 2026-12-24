<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\StoreOpportunityApplicationRequest;
use App\Models\Listing;
use App\Services\OpportunityApplicationService;
use Illuminate\Http\JsonResponse;

class OpportunityApplicationController extends Controller
{
    public function __construct(private readonly OpportunityApplicationService $applications) {}

    public function store(StoreOpportunityApplicationRequest $request, Listing $listing): JsonResponse
    {
        $listing = Listing::publicActive()
            ->with('opportunityDetails')
            ->whereKey($listing->id)
            ->where('type', 'opportunity')
            ->firstOrFail();

        $application = $this->applications->submit($listing, $request->user(), $request->validated());

        return response()->json([
            'message' => 'Your application was sent.',
            'application' => [
                'id' => $application->id,
                'listing_id' => $application->listing_id,
                'status' => $application->status,
                'submitted_at' => $application->created_at?->toIso8601String(),
            ],
        ], 201);
    }
}
