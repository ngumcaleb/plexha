<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BusinessResource;
use App\Http\Resources\Api\ListingResource;
use App\Models\Business;
use Illuminate\Http\JsonResponse;

class BusinessPublicController extends Controller
{
    public function show(string $slug): JsonResponse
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
            ->paginate(config('plexa.pagination.discovery'));

        return response()->json([
            'business' => new BusinessResource($business),
            'listings' => [
                'data' => ListingResource::collection($listings->items())->resolve(),
                'meta' => [
                    'current_page' => $listings->currentPage(),
                    'last_page' => $listings->lastPage(),
                    'per_page' => $listings->perPage(),
                    'total' => $listings->total(),
                ],
            ],
        ]);
    }
}
