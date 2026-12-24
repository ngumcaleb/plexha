<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ListingType;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ListingResource;
use App\Models\Listing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscoveryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'in:offer,opportunity,event'],
            'category' => ['nullable', 'string', 'max:120'],
            'featured' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:recent,ending_soon'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:24'],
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
            $query->orderByRaw('COALESCE(deadline, end_date, event_date) ASC')
                ->orderByDesc('approved_at');
        } else {
            $query->orderByDesc('featured_at')->orderByDesc('approved_at')->orderByDesc('id');
        }

        $paginator = $query->paginate($validated['per_page'] ?? config('plexa.pagination.discovery'));
        $this->markSaved($paginator->items(), $request);

        return response()->json([
            'data' => ListingResource::collection($paginator->items())->resolve(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    private function markSaved(array $listings, Request $request): void
    {
        $user = $request->user('sanctum');
        if (! $user || $user->role->value !== 'student') {
            return;
        }

        $savedIds = $user->savedListings()->whereIn('listing_id', array_map(fn ($l) => $l->id, $listings))->pluck('listing_id')->flip();
        foreach ($listings as $listing) {
            $listing->is_saved = $savedIds->has($listing->id);
        }
    }
}
