<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\StoreOpportunityApplicationRequest;
use App\Models\Listing;
use App\Services\OpportunityApplicationService;
use Illuminate\Http\RedirectResponse;

class OpportunityApplicationController extends Controller
{
    public function __construct(private readonly OpportunityApplicationService $applications) {}

    public function store(StoreOpportunityApplicationRequest $request, string $slug): RedirectResponse
    {
        $listing = Listing::publicActive()
            ->with('opportunityDetails')
            ->where('slug', $slug)
            ->where('type', 'opportunity')
            ->firstOrFail();

        $this->applications->submit($listing, $request->user(), $request->validated());

        return back()->with('status', 'Your application was sent to '.$listing->business->name.'.');
    }
}
