<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ListingResource;
use App\Models\Listing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SavedListingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $paginator = $request->user()->savedListings()
            ->whereHas('listing', fn ($q) => $q->publicActive())
            ->with(['listing.category', 'listing.business', 'listing.offerDetails', 'listing.opportunityDetails'])
            ->latest('created_at')
            ->paginate(config('plexa.pagination.discovery'));

        $items = collect($paginator->items())->map(function ($saved) {
            $saved->listing->is_saved = true;

            return $saved->listing;
        })->all();

        return response()->json([
            'data' => ListingResource::collection($items)->resolve(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function store(Request $request, int $listingId): JsonResponse
    {
        $listing = Listing::publicActive()->findOrFail($listingId);
        $request->user()->savedListings()->firstOrCreate(['listing_id' => $listing->id]);

        return response()->json(['message' => 'Listing saved.', 'saved' => true], 201);
    }

    public function destroy(Request $request, int $listingId): JsonResponse
    {
        $request->user()->savedListings()->where('listing_id', $listingId)->delete();

        return response()->json(['message' => 'Listing removed from saved.', 'saved' => false]);
    }
}
