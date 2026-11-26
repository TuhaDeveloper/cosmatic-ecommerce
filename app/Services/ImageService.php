<?php

namespace App\Services;

use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ImageService
{
    /**
     * Scale down and compress an uploaded image, saving it to the specified public directory.
     * If the image processing fails or requirements are missing, falls back to direct raw file upload.
     *
     * @param UploadedFile $file The uploaded file object
     * @param string $directory Relative directory from public_path() (e.g., 'uploads/products')
     * @param string|null $filename Custom file name (generates unique name if null)
     * @param int|null $maxWidth Maximum width (null to skip width scale down)
     * @param int|null $maxHeight Maximum height (null to skip height scale down)
     * @param int $quality Quality factor for saving (1-100)
     * @param bool $cropSquare Whether to center-crop to a 1:1 square
     * @param bool $convertToWebp Whether to convert raster images to WebP when supported
     * @return string Relative path to public_path() for database storage (e.g., 'uploads/products/xyz.webp')
     */
    public static function compressAndSave(
        UploadedFile $file,
        string $directory,
        ?string $filename = null,
        ?int $maxWidth = 1200,
        ?int $maxHeight = 1200,
        int $quality = 80,
        bool $cropSquare = false,
        bool $convertToWebp = true
    ): string {
        // Normalize directory path to not have leading/trailing slashes
        $directory = trim($directory, '/');
        $absoluteDir = public_path($directory);

        // Ensure target directory exists
        if (!file_exists($absoluteDir)) {
            mkdir($absoluteDir, 0755, true);
        }

        // Generate filename if not provided
        $extension = strtolower($file->getClientOriginalExtension());
        if (!$filename) {
            $filename = time() . '_' . uniqid() . '.' . $extension;
        }

        $relativePath = $directory . '/' . $filename;

        // Skip raster compression for vector, icon, and animated GIF formats
        if (in_array($extension, ['svg', 'ico', 'gif'], true)) {
            $file->move($absoluteDir, $filename);
            return $relativePath;
        }

        $useWebp = $convertToWebp && function_exists('imagewebp');
        $targetFilename = $useWebp
            ? pathinfo($filename, PATHINFO_FILENAME) . '.webp'
            : $filename;
        $fullPath = $absoluteDir . '/' . $targetFilename;

        try {
            // Read image via Intervention Image
            $img = Image::read($file);

            // If 1:1 square crop is requested, use cover to resize and crop to square
            if ($cropSquare) {
                $size = min($maxWidth ?? 800, $maxHeight ?? 800);
                $img->cover($size, $size);
            } elseif ($maxWidth || $maxHeight) {
                // Scale down to max dimensions if provided, maintaining aspect ratio without upscaling
                $img->scaleDown(width: $maxWidth, height: $maxHeight);
            }

            if ($useWebp) {
                $img->toWebp($quality)->save($fullPath);
            } else {
                $img->save($fullPath, quality: $quality);
            }

            return $directory . '/' . $targetFilename;
        } catch (\Throwable $e) {
            // Log fallback warning and move original raw file directly
            Log::warning('Image compression failed: ' . $e->getMessage() . '. Falling back to raw file move.', [
                'file' => $file->getClientOriginalName(),
                'directory' => $directory
            ]);

            $file->move($absoluteDir, $filename);
            return $relativePath;
        }
    }
}
