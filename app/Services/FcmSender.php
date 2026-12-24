<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmSender
{
    public function send(User $user, Notification $notification): void
    {
        if (! config('plexa.notifications.fcm_enabled') || ! config('plexa.notifications.fcm_server_key')) {
            return;
        }

        $tokens = $user->deviceTokens()->pluck('token')->all();

        if (empty($tokens)) {
            return;
        }

        try {
            $response = Http::acceptJson()
                ->withToken(config('plexa.notifications.fcm_server_key'))
                ->post('https://fcm.googleapis.com/fcm/send', [
                    'registration_ids' => $tokens,
                    'notification' => [
                        'title' => $notification->title,
                        'body' => $notification->body,
                    ],
                    'data' => [
                        'notification_id' => (string) $notification->id,
                        'type' => $notification->type,
                        'data' => json_encode($notification->data ?? []),
                    ],
                ]);

            if ($response->failed()) {
                Log::warning('FCM delivery failed', ['status' => $response->status(), 'user_id' => $user->id]);
            }
        } catch (\Throwable $exception) {
            Log::warning('FCM delivery error', ['error' => $exception->getMessage(), 'user_id' => $user->id]);
        }
    }
}
