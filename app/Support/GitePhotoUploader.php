<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class GitePhotoUploader
{
    public static function store(array $files, ?string $diskPath = 'gites'): array
    {
        $files = array_values(array_filter($files));
        if (count($files) === 0) {
            return [];
        }

        $paths = [];

        foreach ($files as $file) {
            if (!($file instanceof UploadedFile)) {
                continue;
            }

            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::uuid() . '.' . $ext;

            // Store in storage/app/public/{diskPath}
            $stored = $file->storeAs($diskPath, $filename, 'public');
            // $stored is like: gites/uuid.jpg (relative to disk)
            $paths[] = $stored;
        }

        return $paths;
    }
}

