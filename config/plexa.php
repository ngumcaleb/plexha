<?php

return [
    'city' => 'Buea, Cameroon',
    'timezone' => 'UTC',

    'business' => [
        'verification_required' => env('PLEXA_VERIFICATION_REQUIRED', true),
        'allow_unverified_publish' => env('PLEXA_ALLOW_UNVERIFIED_PUBLISH', false),
    ],

    'listings' => [
        'require_rereview_on_edit' => env('PLEXA_REQUIRE_REREVIEW_ON_EDIT', true),
        'featured_limit' => env('PLEXA_FEATURED_LIMIT', 6),
        'media_max_kb' => env('PLEXA_MEDIA_MAX_KB', 4096),
        'media_mimes' => ['jpg', 'jpeg', 'jfif', 'png', 'webp'],
        'max_media_per_listing' => 4,
    ],

    'notifications' => [
        'new_listing_to_students' => env('PLEXA_NOTIFY_NEW_LISTING', false),
        'expiry_reminder_days' => env('PLEXA_EXPIRY_REMINDER_DAYS', 3),
        'fcm_enabled' => env('FCM_ENABLED', false),
        'fcm_server_key' => env('FCM_SERVER_KEY'),
    ],

    'pagination' => [
        'discovery' => 12,
        'management' => 20,
    ],
];
