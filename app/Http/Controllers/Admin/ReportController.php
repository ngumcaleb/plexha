<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReviewAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->validate(['status' => ['nullable', 'in:open,reviewed,dismissed,actioned,all']])['status'] ?? 'open';

        $reports = Report::with(['reporter:id,name', 'moderator:id,name'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.reports.index', compact('reports', 'status'));
    }

    public function decision(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:reviewed,dismissed,actioned'],
            'moderation_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status' => $data['status'],
            'moderator_id' => $request->user()->id,
            'moderation_note' => $data['moderation_note'] ?? null,
        ]);

        ReviewAction::create([
            'reviewer_id' => $request->user()->id,
            'subject_type' => 'report',
            'subject_id' => $report->id,
            'action' => 'report_'.$data['status'],
            'reason' => $data['moderation_note'] ?? null,
        ]);

        return back()->with('status', 'Report decision recorded.');
    }
}
