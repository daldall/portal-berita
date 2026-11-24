<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Upload an image and convert it to WebP format.
     */
    public static function uploadAsWebp(UploadedFile $file, string $destinationDir = 'uploads', int $quality = 85): string
    {
        $targetDir = public_path($destinationDir);
        if (!File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true, true);
        }

        $baseName = time() . '_' . Str::random(8);
        $webpFilename = $baseName . '.webp';
        $fullPath = $targetDir . DIRECTORY_SEPARATOR . $webpFilename;

        // Try WebP conversion via GD if supported
        if (function_exists('imagewebp') && function_exists('imagecreatefromstring')) {
            $fileData = file_get_contents($file->getRealPath());
            $imageResource = @imagecreatefromstring($fileData);

            if ($imageResource !== false) {
                // Preserve transparency for PNG/WebP
                imagealphablending($imageResource, false);
                imagesavealpha($imageResource, true);

                $success = imagewebp($imageResource, $fullPath, $quality);
                imagedestroy($imageResource);

                if ($success) {
                    return $webpFilename;
                }
            }
        }

        // Fallback to normal upload if conversion isn't supported
        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $fallbackFilename = $baseName . '.' . $extension;
        $file->move($targetDir, $fallbackFilename);

        return $fallbackFilename;
    }

    /**
     * Safely delete an existing image.
     */
    public static function delete(string $filename, string $destinationDir = 'uploads'): void
    {
        if (empty($filename)) {
            return;
        }

        $fullPath = public_path($destinationDir . DIRECTORY_SEPARATOR . $filename);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
