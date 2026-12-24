<?php

namespace App\Support;

use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Log;

class Settings
{
    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            return PlatformSetting::where('key', $key)->first()?->value ?? $default;
        } catch (\Throwable $exception) {
            Log::debug('Platform settings unavailable', ['key' => $key]);

            return $default;
        }
    }

    public static function set(string $key, mixed $value): void
    {
        PlatformSetting::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
