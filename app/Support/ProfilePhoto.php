<?php

namespace App\Support;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class ProfilePhoto
{
    private const MAX_DIMENSION = 320;
    private const MAX_SOURCE_PIXELS = 40000000;

    public static function thumbnailPath(string $originalPath): string
    {
        return $originalPath . '.thumb.webp';
    }

    public static function hasThumbnail(string $originalPath): bool
    {
        return Storage::disk('local')->exists(self::thumbnailPath($originalPath));
    }

    public static function generateThumbnail(string $originalPath, bool $overwrite = false): bool
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return false;
        }

        $disk = Storage::disk('local');
        $thumbnailPath = self::thumbnailPath($originalPath);

        if (! $overwrite && $disk->exists($thumbnailPath)) {
            return true;
        }

        if (! $disk->exists($originalPath)) {
            return false;
        }

        $originalContents = $disk->get($originalPath);
        $imageInfo = @getimagesizefromstring($originalContents);

        if (! $imageInfo || $imageInfo[0] * $imageInfo[1] > self::MAX_SOURCE_PIXELS) {
            return false;
        }

        $sourceImage = @imagecreatefromstring($originalContents);

        if (! $sourceImage) {
            return false;
        }

        $sourceWidth = imagesx($sourceImage);
        $sourceHeight = imagesy($sourceImage);
        $scale = min(1, self::MAX_DIMENSION / max($sourceWidth, $sourceHeight));
        $thumbnailWidth = max(1, (int) round($sourceWidth * $scale));
        $thumbnailHeight = max(1, (int) round($sourceHeight * $scale));
        $thumbnailImage = imagecreatetruecolor($thumbnailWidth, $thumbnailHeight);

        imagealphablending($thumbnailImage, false);
        imagesavealpha($thumbnailImage, true);
        imagefill($thumbnailImage, 0, 0, imagecolorallocatealpha($thumbnailImage, 0, 0, 0, 127));

        $resampled = imagecopyresampled(
            $thumbnailImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $thumbnailWidth,
            $thumbnailHeight,
            $sourceWidth,
            $sourceHeight,
        );

        ob_start();
        $encoded = $resampled && imagewebp($thumbnailImage, null, 78);
        $thumbnailContents = ob_get_clean();

        imagedestroy($sourceImage);
        imagedestroy($thumbnailImage);

        if (! $encoded || ! is_string($thumbnailContents) || $thumbnailContents === '') {
            return false;
        }

        return $disk->put($thumbnailPath, $thumbnailContents);
    }

    public static function temporaryUrl(?string $originalPath, int $expirationMinutes = 5): ?string
    {
        if (! $originalPath) {
            return null;
        }

        $disk = Storage::disk('local');
        if (! $disk instanceof FilesystemAdapter) {
            return null;
        }
        $thumbnailPath = self::thumbnailPath($originalPath);

        try {
            $path = $disk->exists($thumbnailPath) ? $thumbnailPath : $originalPath;

            return $disk->temporaryUrl($path, now()->addMinutes($expirationMinutes));
        } catch (\Throwable) {
            return null;
        }
    }

    public static function deleteThumbnail(?string $originalPath): void
    {
        if ($originalPath) {
            Storage::disk('local')->delete(self::thumbnailPath($originalPath));
        }
    }
}
