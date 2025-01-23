<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class TestController extends Controller
{
    public function asdaaa(){
        $path = 'storage/NWRKYUwzc042SnVWdHh3cVFWS2FubGFrSUpoZE50Y0g4MlkvRmYvemZaaz0/JJSaHVfrus1bPBhw27qEkPfT59bDcmatFGCTdsPg.webp';
        $manager = new ImageManager(new Driver());

        // read image from file system
        $image = $manager->read($path);

        // resize image proportionally to 300px width
        $image->scale(width: 300);

        dd($image);

    }

    public function gallery(){
        $fileLocation = 'storage/NWRKYUwzc042SnVWdHh3cVFWS2FubGFrSUpoZE50Y0g4MlkvRmYvemZaaz0/JJSaHVfrus1bPBhw27qEkPfT59bDcmatFGCTdsPg.webp';
        \Log::info('fileLocation: ' . $fileLocation);
        // file_exists( $storagePath) || mkdir( $storagePath,  775, true);
        $manager = new ImageManager(new Driver());
        \Log::info($fileLocation);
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
