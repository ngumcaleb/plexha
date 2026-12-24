<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ListingResource;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $listing = Listing::publicActive()
            ->where('slug', $slug)
            ->with(['category', 'business', 'offerDetails', 'opportunityDetails'])
            ->firstOrFail();

        $user = $request->user('sanctum');
        $listing->is_saved = $user && $user->role->value === 'student'
            ? $user->savedListings()->where('listing_id', $listing->id)->exists()
            : false;

        return new ListingResource($listing);
    }
}
