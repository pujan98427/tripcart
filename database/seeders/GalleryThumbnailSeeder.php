<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class GalleryThumbnailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gallereis = Gallery::all();
        foreach ($gallereis as $gallery) {
            if(!$gallery->thumbnail){
                $path = storageOrigin('gallery', $gallery->user_id) . DIRECTORY_SEPARATOR . $gallery->image;
                if (Storage::disk('public')->exists($path)) {
                    $full_path = 'storage' . DIRECTORY_SEPARATOR . $path;
                    $thumbnailPath = $this->makeThumbnail($full_path, 'storage/thumbnails/', 300, null , $gallery->user_id);
                    $gallery->thumbnail = $thumbnailPath;
                    $gallery->save();
                }
            }

            if (!$gallery->mobile_thumbnail) {
                $path = storageOrigin('gallery', $gallery->user_id) . DIRECTORY_SEPARATOR . $gallery->image;
                if (Storage::disk('public')->exists($path)) {
                    $mobileThumbnailPath = $this->makeThumbnail($path, 'storage/mobile-thumbnails/', 500, 340);
                    $gallery->mobile_thumbnail = $mobileThumbnailPath;
                    $gallery->save();
                }
            }
        }
    }

    public static function makeThumbnail($image, $storagePath, $scaleWidth, $scaleHeigtht = null){
        $fileLocation = $image;
        \Log::info($fileLocation);
        file_exists( $storagePath) || mkdir( $storagePath,  775, true);
        $manager = new ImageManager(new Driver());
        $thumbnailImage = $manager->read($fileLocation);
        if($scaleHeigtht){
            $thumbnailImage->resize($scaleWidth, $scaleHeigtht, function ($constraint) {
                $constraint->aspectRatio();
            });
        }else{
            $thumbnailImage->scale(width: $scaleWidth);
        }
        $thumbnailPath = $storagePath . $image;
        if (!file_exists(dirname($thumbnailPath))) {
            mkdir(dirname($thumbnailPath), 775, true);
        }
        $thumbnailImage->save($thumbnailPath);
        return $thumbnailPath;
    }
}
