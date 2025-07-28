<?php

namespace App\Services;

define('URI_SEPARATOR', '/');

use App\Models\Gallery;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use kornrunner\Blurhash\Blurhash;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GalleryService
{
    public static function getImageStoragePath(): string
    {
        return 'public' . DIRECTORY_SEPARATOR . storageOrigin('gallery', auth()->id());
    }

    public static function getFullImagePath(string $imageName): string
    {
        return asset('storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', auth()->id()) . DIRECTORY_SEPARATOR . $imageName);
    }

    public static function getFullStorageImagePath(string $imageName): string
    {
        return asset($imageName);
    }

    public static function getFullImagePathWithUser(string $imageName, $userId): string
    {
        $imagePath = public_path('storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', $userId) . DIRECTORY_SEPARATOR . $imageName);
        if (file_exists($imagePath)) {
            if (App::Environment() === 'local') {
                return asset('storage' . URI_SEPARATOR . storageOrigin('gallery', $userId) . URI_SEPARATOR . $imageName);
            }
            return secure_asset('storage' . URI_SEPARATOR . storageOrigin('gallery', $userId) . URI_SEPARATOR . $imageName);
            // return "data:image/jpeg;base64," . base64_encode(file_get_contents($imagePath));
        }
        return "";
    }

    public static function makeThumbnail($image, $storagePath, $scaleWidth, $scaleHeight = null)
    {
        try {
            $fileLocation = 'storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', auth()->user()->id) . DIRECTORY_SEPARATOR . $image;
            
            // Ensure the source file exists
            if (!file_exists($fileLocation)) {
                throw new \Exception("Source image not found: {$fileLocation}");
            }
            
            // Create storage directory if it doesn't exist
            if (!file_exists($storagePath)) {
                mkdir($storagePath, 0755, true);
            }
            
            $manager = new ImageManager(new Driver());
            $thumbnailImage = $manager->read($fileLocation);
            
            // Get original dimensions
            $originalWidth = $thumbnailImage->width();
            $originalHeight = $thumbnailImage->height();
            
            if ($scaleHeight) {
                // Both width and height specified - use coverDown for best quality
                // This maintains aspect ratio and prevents upscaling
                $thumbnailImage->coverDown($scaleWidth, $scaleHeight);
            } else {
                // Only width specified - scale proportionally
                // Calculate height to maintain aspect ratio
                $aspectRatio = $originalWidth / $originalHeight;
                $calculatedHeight = (int) ($scaleWidth / $aspectRatio);
                
                // Use scaleDown to prevent upscaling if the calculated size is larger than original
                if ($scaleWidth > $originalWidth || $calculatedHeight > $originalHeight) {
                    $thumbnailImage->scaleDown($scaleWidth);
                } else {
                    $thumbnailImage->scale(width: $scaleWidth);
                }
            }
            
            $thumbnailPath = $storagePath . $image;
            $thumbnailDir = dirname($thumbnailPath);
            
            // Create thumbnail directory if it doesn't exist
            if (!file_exists($thumbnailDir)) {
                mkdir($thumbnailDir, 0755, true);
            }
            
            // Save with quality optimization
            $thumbnailImage->save($thumbnailPath, quality: 85);
            
            return $thumbnailPath;
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Thumbnail creation failed: ' . $e->getMessage(), [
                'image' => $image,
                'storagePath' => $storagePath,
                'scaleWidth' => $scaleWidth,
                'scaleHeight' => $scaleHeight
            ]);
            
            // Return false or throw the exception based on your error handling strategy
            return false;
        }
    }

    public static function storeBlobImages(Request $request)
    {
        foreach ($request->file('images') as $image) {
            /**
             * Initialize variables
             */
            $fullPath = $fileSize = $imageName = '';
            $size = [];

            /**
             * Get image details
             */
            $filename = $image->hashName();
            $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->getClientOriginalExtension();

            /**
             * Store image
             */
            $image->storeAs(self::getImageStoragePath(), $filename);

            if (in_array($extension, ["jpeg", "jpg", "png", "webp", "JPEG", "JPG", "PNG", "WEBP"])) {
                /**
                 * Convert image to webp
                 */
                $fullPath = 'storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', auth()->id()) . DIRECTORY_SEPARATOR . $filename;
                $webp = public_path($fullPath);

                /**
                 * Get image Size
                 */
                $size = getimagesize($image->getRealPath());
                $fileSize = round(filesize($image->getRealPath()) / (1024 * 1024), 3);

                $im = imagecreatefromstring(file_get_contents($webp));
                imagepalettetotruecolor($im);
                $new_webp = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $webp);
                unlink($webp);
                $info = pathinfo($filename);
                $imageName = $info['filename'] . '.webp';
                imagewebp($im, $new_webp, 50);

                $fullPathName = 'storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', auth()->id()) . DIRECTORY_SEPARATOR . $imageName;

                /**
                 * Create Blur hash
                 */
                $imageHash = self::getImageHash($imageName);

                /**
                 * Create Thumbnail
                 */
                $thumbnailPath = self::makeThumbnail($imageName, 'storage/thumbnails/', 300);

                /**
                 * Create mobile thumbnail
                 */
                $mobileThumbnailPath = self::makeThumbnail($imageName, 'storage/mobile-thumbnails/', 500, 340);

                $image = Gallery::create([
                    'image' => $imageName,
                    'user_id' => auth()->id(),
                    'agency_id' => userAgency('id'),
                    'title' => $originalName,
                    'alt_text' => $originalName,
                    'width' => $size[0],
                    'height' => $size[1],
                    'size' => $fileSize . 'MB',
                    'full_path' => $fullPathName,
                    'blur_hash' => $imageHash,
                    'thumbnail' => $thumbnailPath,
                    'mobile_thumbnail' => $mobileThumbnailPath,
                ]);

                return $image;
            }
            return false;
        }
    }

    public static function storeUrlImages($imagesUrl)
    {
        try {
            /**
             * Initialize variables
             */
            $fullPath = $fileSize = $imageName = '';
            $size = [];

            /**
             * Get image details
             */
            $image = file_get_contents($imagesUrl);

            $filename = basename($imagesUrl);
            $originalName = pathinfo($filename, PATHINFO_FILENAME);
            $extension = pathinfo($imagesUrl, PATHINFO_EXTENSION);
            /**
             * Store image
             */
            Storage::put(self::getImageStoragePath() . DIRECTORY_SEPARATOR . $filename, $image);

            if (in_array($extension, ["jpeg", "jpg", "png", "webp", "JPEG", "JPG", "PNG", "WEBP"])) {
                /**
                 * Convert image to webp
                 */
                $fullPath = 'storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', auth()->id()) . DIRECTORY_SEPARATOR . $filename;
                $webp = public_path($fullPath);
                /**
                 * Get image Size
                 */
                $size = getimagesizefromstring($image);
                $fileSize = 0;
                $im = imagecreatefromstring(file_get_contents($webp));
                imagepalettetotruecolor($im);
                $new_webp = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $webp);
                unlink($webp);
                $info = pathinfo($filename);
                $imageName = $info['filename'] . '.webp';
                imagewebp($im, $new_webp, 50);

                $fullPathName = 'storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', auth()->id()) . DIRECTORY_SEPARATOR . $imageName;
                /**
                 * Create Blur hash
                 */
                // $imageHash = self::getImageHash($imageName);

                /**
                 * Create Thumbnail
                 */
                $thumbnailPath = self::makeThumbnail($imageName, 'storage/thumbnails/', 300);

                /**
                 * Create mobile thumbnail
                 */
                $mobileThumbnailPath = self::makeThumbnail($imageName, 'storage/mobile-thumbnails/', 500, 340);

                $image = Gallery::create([
                    'image' => $imageName,
                    'user_id' => auth()->id(),
                    'agency_id' => userAgency('id'),
                    'title' => $originalName,
                    'alt_text' => $originalName,
                    'width' => $size[0],
                    'height' => $size[1],
                    'size' => $fileSize . 'MB',
                    'full_path' => $fullPathName,
                    'blur_hash' => null,
                    'thumbnail' => $thumbnailPath,
                    'mobile_thumbnail' => $mobileThumbnailPath,
                ]);

                return $image;
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public static function storeGalleryAssociations($galleryId, $modelId, $model): void
    {
        if (!Gallery::query()->find($galleryId)) {
            ApiResponse::error([], 'Gallery not found');
        }

        DB::table('galleryables')->insert([
            'gallery_id' => $galleryId,
            'galleryable_id' => $modelId,
            'galleryable_type' => $model,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function removeGalleryAssociations($galleryId, $galleryableId, $model): void
    {
        Galleryable::where(['gallery_id' => $galleryId, 'galleryable_id' => $galleryableId, 'galleryable_type' => $model])->delete();
    }

    public static function removeAllGalleryAssociations($galleryableId, $model): void
    {
        Galleryable::where(['galleryable_id' => $galleryableId, 'galleryable_type' => $model])->delete();
    }

    public static function updateOrCreateGalleryAssociations($attributes): void
    {
        Galleryable::updateOrCreate(
            $attributes,
            $attributes
        );
    }

    private static function getImageHash($img): string
    {
        $path = Storage::disk('public')->path(storageOrigin('gallery', auth()->id()) . DIRECTORY_SEPARATOR . $img);
        $fullPath = file_get_contents($path);

        $image = imagecreatefromstring($fullPath);
        $width = imagesx($image);
        $height = imagesy($image);

        $max_width = 20;
        if ($width > $max_width) {
            $image = imagescale($image, $max_width);
            $width = imagesx($image);
            $height = imagesy($image);
        }

        $pixels = [];
        for ($y = 0; $y < $height; ++$y) {
            $row = [];
            for ($x = 0; $x < $width; ++$x) {
                $index = imagecolorat($image, $x, $y);
                $colors = imagecolorsforindex($image, $index);

                $row[] = [$colors['red'], $colors['green'], $colors['blue']];
            }
            $pixels[] = $row;
        }

        $components_x = 4;
        $components_y = 3;
        return Blurhash::encode($pixels, $components_x, $components_y);
    }
}
