<?php

namespace App\Services;

use App\Models\Gallery;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            return "data:image/jpeg;base64," . base64_encode(file_get_contents($imagePath));
        }
        return "";
    }

    public static function storeBlobImages(Request $request): void
    {
        foreach ($request->file('images') as $image) {

            $filename = $image->hashName();
            $originalName = $image->getClientOriginalName();

            $image->storeAs(self::getImageStoragePath(), $filename);

            Gallery::create([
                'image' => $filename,
                'user_id' => auth()->id(),
                'title' => $originalName,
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
