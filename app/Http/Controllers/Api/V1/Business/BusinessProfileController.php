<?php

namespace App\Http\Controllers\Api\V1\Business;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateBusinessProfileRequest;
use App\Http\Resources\Api\BusinessResource;
use App\Services\BusinessProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusinessProfileController extends Controller
{
    public function __construct(private readonly BusinessProfileService $profiles) {}

    public function show(Request $request): JsonResponse
    {
        $business = $request->user()->business()->with('category')->firstOrFail();

        return response()->json([
            'business' => array_merge((new BusinessResource($business))->toArray($request), [
                'verification_status' => $business->verification_status->value,
                'review_history' => $business->reviewActions()->with('reviewer:id,name')->latest()->limit(10)->get(),
            ]),
        ]);
    }

    public function update(UpdateBusinessProfileRequest $request): JsonResponse
    {
        $business = $request->user()->business()->firstOrFail();
        $this->authorize('update', $business);

        $business = $this->profiles->update($business, $request->user(), $request->validated());

        return response()->json([
            'message' => 'Business profile updated.',
            'business' => array_merge((new BusinessResource($business))->toArray($request), [
                'verification_status' => $business->verification_status->value,
            ]),
        ]);
    }
}
