<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessStatus;
use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Services\ModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function __construct(private readonly ModerationService $moderation) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'string', 'in:pending,verified,rejected,suspended'],
        ]);

        $businesses = Business::query()
            ->with(['owner', 'category'])
            ->when($validated['q'] ?? null, fn ($q, $term) => $q->where(function ($inner) use ($term) {
                $inner->whereLike('name', '%'.$term.'%')->orWhereHas('owner', fn ($u) => $u->whereLike('email', '%'.$term.'%'));
            }))
            ->when($validated['status'] ?? null, fn ($q, $status) => $q->where('verification_status', BusinessStatus::from($status)))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.businesses.index', compact('businesses', 'validated'));
    }

    public function show(Business $business): View
    {
        $business->load(['owner', 'category', 'listings' => fn ($q) => $q->latest()]);
        $history = $business->reviewActions()->with('reviewer:id,name')->latest()->get();

        return view('admin.businesses.show', compact('business', 'history'));
    }

    public function moderate(Request $request, Business $business): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,verified,rejected,suspended'],
            'reason' => ['required_if:status,rejected,suspended', 'nullable', 'string', 'max:1000'],
        ]);

        $this->moderation->setBusinessStatus(
            $business,
            BusinessStatus::from($data['status']),
            $request->user(),
            $data['reason'] ?? null
        );

        return back()->with('status', 'Business status updated and owner notified.');
    }
}
