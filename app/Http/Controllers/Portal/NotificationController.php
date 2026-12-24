<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $portal = $request->routeIs('student.*') ? 'student' : 'business';
        $notifications = $request->user()->notifications()
            ->latest()
            ->paginate(config('plexa.pagination.management'));

        return view('portal.'.$portal.'.notifications', compact('notifications', 'portal'));
    }

    public function markRead(Request $request, int $notification): RedirectResponse
    {
        $record = $request->user()->notifications()->findOrFail($notification);
        $record->update(['read_at' => $record->read_at ?? now()]);

        return back()->with('status', 'Notification marked as read.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->notifications()->unread()->update(['read_at' => now()]);

        return back()->with('status', 'All notifications marked as read.');
    }
}
