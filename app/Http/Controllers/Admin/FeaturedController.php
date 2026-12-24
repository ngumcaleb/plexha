<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\ModerationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeaturedController extends Controller
{
    public function __construct(private readonly ModerationService $moderation) {}

    public function index(): View
    {
        $listings = Listing::publicActive()
            ->with(['business', 'category'])
            ->orderByDesc('featured_at')
            ->orderByDesc('approved_at')
            ->paginate(20);

        return view('admin.featured.index', compact('listings'));
    }

    public function toggle(Request $request, Listing $listing): RedirectResponse
    {
        try {
            $this->moderation->setFeatured($listing, ! $listing->isFeatured(), $request->user());
        } catch (DomainException $exception) {
            return back()->withErrors(['featured' => $exception->getMessage()]);
        }

        return back()->with('status', 'Featured placement updated.');
    }
}
