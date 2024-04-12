<?php

namespace App\Services;

define('URI_SEPARATOR', '/');

use App\Models\Gallery;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;

class GalleryService
{
    public static function getImageStoragePath(): string
    {
        return 'public' . DIRECTORY_SEPARATOR . 'user-' . auth()->id() . '-gallery';
    }

    public static function getFullImagePath(string $imageName): string
    {
        return asset('storage' . DIRECTORY_SEPARATOR . 'user-' . auth()->id() . '-gallery' . DIRECTORY_SEPARATOR . $imageName);
    }

    public static function getFullImagePathWithUser(string $imageName, $userId): string
    {
        $imagePath = public_path('storage' . DIRECTORY_SEPARATOR . 'user-' . $userId . '-gallery' . DIRECTORY_SEPARATOR . $imageName);
        if (file_exists($imagePath)) {
            if (App::Environment() === 'local') {
                return asset('storage' . URI_SEPARATOR . 'user-' . $userId . '-gallery' . URI_SEPARATOR . $imageName);
            }
            return secure_asset('storage' . URI_SEPARATOR . 'user-' . $userId . '-gallery' . URI_SEPARATOR . $imageName);
            // return "data:image/jpeg;base64," . base64_encode(file_get_contents($imagePath));
        }
        return "";
    }

    public static function storeBlobImages(Request $request): void
    {
        foreach ($request->file('images') as $image) {

            $filename = $image->hashName();
            $originalName = $image->getClientOriginalName();
            $extension = $image->getClientOriginalExtension();

            $image->storeAs(self::getImageStoragePath(), $filename);
            if (in_array($extension, ["jpeg", "jpg", "png"])) {
                $webp = public_path('storage' . DIRECTORY_SEPARATOR . 'user-' . auth()->id() . '-gallery' . DIRECTORY_SEPARATOR . $filename);
                $size = getimagesize($image->getRealPath());
                $file_size = round(filesize($image->getRealPath())/(1024*1024),3);
                $im = imagecreatefromstring(file_get_contents($webp));
                imagepalettetotruecolor($im);
                $new_webp = preg_replace('"\.(jpg|jpeg|png|webp)$"', '.webp', $webp);
                unlink($webp);
                $info = pathinfo($filename);
                $image_name = $info['filename'] . '.webp';
                imagewebp($im, $new_webp, 50);
            }
            Gallery::create([
                'image' => $image_name,
                'user_id' => auth()->id(),
                'title' => $originalName,
                'alt_text' => $originalName,
                'width' => $size[0],
                'height' => $size[1],
                'size' => $file_size . 'MB',
            ]);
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
        Galleryable::where([
            ['gallery_id', '=', $galleryId],
            ['galleryable_id', '=', $galleryableId],
            ['galleryable_type', '=', $model],
        ])?->first()->delete();
    }

    public static function updateOrCreateGalleryAssociations($attributes): void
    {
        Galleryable::updateOrCreate(
            $attributes,
            $attributes
        );
    }
}
