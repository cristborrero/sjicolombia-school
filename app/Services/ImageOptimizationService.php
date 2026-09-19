<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ImageOptimizationService
{
    private const WEBP_QUALITY   = 82;
    private const MAX_WIDTH      = 2400;
    private const STORAGE_DISK   = 'public';
    private const HERO_DIRECTORY = 'hero';

    /**
     * Receive a raw uploaded path (relative to storage/app/public),
     * convert it to optimised WebP and store it under hero/.
     *
     * @param  string  $sourcePath  Relative path inside the public disk.
     * @return string  New relative path inside the public disk (e.g. "hero/abc123.webp").
     */
    public function optimiseHeroImage(string $sourcePath): string
    {
        // Resolve the absolute filesystem path
        $absolutePath = Storage::disk(self::STORAGE_DISK)->path($sourcePath);

        // intervention/image v4: pass the FQCN driver class
        $manager = ImageManager::usingDriver(GdDriver::class);
        $image   = $manager->decode($absolutePath);

        // Downscale only if wider than MAX_WIDTH; never upscale
        if ($image->width() > self::MAX_WIDTH) {
            $image->scaleDown(width: self::MAX_WIDTH);
        }

        // Build the destination path
        $filename     = pathinfo($absolutePath, PATHINFO_FILENAME);
        $destRelative = self::HERO_DIRECTORY . '/' . $filename . '.webp';
        $destAbsolute = Storage::disk(self::STORAGE_DISK)->path($destRelative);

        // Ensure the target directory exists
        Storage::disk(self::STORAGE_DISK)->makeDirectory(self::HERO_DIRECTORY);

        // Encode to WebP and save (v4 API)
        $image->encode(new WebpEncoder(quality: self::WEBP_QUALITY))->save($destAbsolute);

        // Remove the raw upload if it differs from the destination
        if ($sourcePath !== $destRelative && Storage::disk(self::STORAGE_DISK)->exists($sourcePath)) {
            Storage::disk(self::STORAGE_DISK)->delete($sourcePath);
        }

        return $destRelative;
    }
}
