<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class MediaUploader
{
    public static function store(UploadedFile|array|null $files, string $directory): ?array
    {
        if (! $files) {
            return null;
        }

        $files = is_array($files) ? $files : [$files];
        $maxKb = (int) config('plexa.listings.media_max_kb', 4096);
        $allowed = config('plexa.listings.media_mimes', ['jpg', 'jpeg', 'jfif', 'png', 'webp']);
        $paths = [];

        foreach (array_slice($files, 0, (int) config('plexa.listings.max_media_per_listing', 4)) as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $extension = strtolower($file->getClientOriginalExtension());
            if (! in_array($extension, $allowed, true) || $file->getSize() > $maxKb * 1024) {
                throw new \InvalidArgumentException('Each image must be JPG/JPEG (including JFIF), PNG or WEBP and under '.$maxKb.' KB.');
            }

            $paths[] = $file->store($directory, 'public');
        }

        return $paths ?: null;
    }
}
