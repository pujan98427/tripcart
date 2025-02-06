<?php

namespace App\Jobs;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use App\Models\Gallery;
use App\Models\Galleryable;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ResizeGalleryImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $image;
    protected $layout;

    /**
     * Create a new job instance.
     *
     * @param Gallery $image
     * @param string $layout
     */
    public function __construct(Gallery $image, string $layout)
    {
        $this->image = $image;
        $this->layout = $layout;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $fileLocation = 'storage/' . storageOrigin('gallery', $this->image->agency_id) . '/' . $this->image->image;
            if (file_exists($fileLocation)) {
                if (file_exists('storage/tour-thumbnails/' . $this->image->image)) {
                    unlink('storage/tour-thumbnails/' . $this->image->image);
                }
                $file = file_get_contents($fileLocation);
                $manager = new ImageManager(new Driver());
                $thumbnailImage = $manager->read($file);

                if ($this->layout == 'trip-gallery-three') {
                    $targetWidth = 363;
                    $targetHeight = 371;
                } else {
                    $targetWidth = 500;
                    $targetHeight = 500;
                }

                $thumbnailImage->resize($targetWidth, $targetHeight, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $thumbnailPath = 'storage/tour-thumbnails/' . $this->image->image;
                $thumbnailImage->save($thumbnailPath);
                Galleryable::whereGalleryId($this->image->id)->update(['thumbnail_path' => $thumbnailPath]);
            }
        } catch (Exception $e) {
            // Handle exception
        }
    }
}
