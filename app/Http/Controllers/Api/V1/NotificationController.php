<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return NotificationResource::collection(
            $request->user()->notifications()->latest()->paginate(config('plexa.pagination.management'))
        );
    }

    public function markRead(Request $request, int $notification): JsonResponse
    {
        $record = $request->user()->notifications()->findOrFail($notification);
        $record->update(['read_at' => $record->read_at ?? now()]);

        return response()->json(['message' => 'Notification marked as read.', 'data' => new NotificationResource($record)]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->notifications()->unread()->update(['read_at' => now()]);

        return response()->json(['message' => 'All notifications marked as read.']);
    }
}
