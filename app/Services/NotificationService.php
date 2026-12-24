<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\NotificationTemplate;
use App\Models\User;

class NotificationService
{
    public function __construct(private readonly FcmSender $fcmSender) {}

    public function send(
        User $user,
        string $type,
        ?string $templateKey = null,
        array $replacements = [],
        array $data = [],
        ?string $fallbackTitle = null,
        ?string $fallbackBody = null,
        bool $nonEssential = false
    ): ?Notification {
        if ($nonEssential && ! $this->allowsNonEssential($user, $type)) {
            return null;
        }

        $template = $templateKey
            ? NotificationTemplate::where('key', $templateKey)->where('is_active', true)->first()
            : null;

        $title = $template?->title ?? $fallbackTitle ?? 'Plexa update';
        $body = $template?->body ?? $fallbackBody ?? '';

        foreach ($replacements as $key => $value) {
            $title = str_replace('{'.$key.'}', (string) $value, $title);
            $body = str_replace('{'.$key.'}', (string) $value, $body);
        }

        $notification = $user->notifications()->create([
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);

        $this->fcmSender->send($user, $notification);

        return $notification;
    }

    private function allowsNonEssential(User $user, string $type): bool
    {
        $preferences = $user->studentProfile?->preferences ?? [];
        $settings = $preferences['notification_settings'] ?? [];

        $key = match ($type) {
            'new_listing' => 'new_listings',
            'listing_expiring' => 'expiry_reminders',
            default => 'announcements',
        };

        return (bool) ($settings[$key] ?? true);
    }
}
