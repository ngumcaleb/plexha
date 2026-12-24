<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreReportRequest;
use App\Models\Business;
use App\Models\Listing;
use App\Models\Report;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request): JsonResponse
    {
        $data = $request->validated();

        $subject = $data['subject_type'] === 'listing'
            ? Listing::publicActive()->findOrFail($data['subject_id'])
            : Business::verified()->findOrFail($data['subject_id']);

        Report::create([
            'reporter_user_id' => $request->user()->id,
            'subject_type' => $data['subject_type'],
            'subject_id' => $subject->id,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => 'open',
        ]);

        return response()->json(['message' => 'Thank you. Our moderation team will review this report.'], 201);
    }
}
