<?php

namespace App\Http\Controllers;

use App\Http\Requests\GalleryInfoRequest;
use App\Http\Requests\ImageGalleryRequest;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use App\Models\Galleryable;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class GalleryController extends Controller
{
    public function uploadImage(ImageGalleryRequest $request): JsonResponse
    {
        if ($request->hasfile('images')) {
            $agency = userAgency();
            if (isExceeded('storage', $agency->id)) {
                return ApiResponse::error([], 'You have exceeded the storage limit..');
            }
            $image = GalleryService::storeBlobImages($request);
            return ApiResponse::successObject(new GalleryResource($image), 'Files uploaded successfully.');
        }
        return ApiResponse::error([], 'Could not upload files.');
    }

    public function getImages(): AnonymousResourceCollection
    {
        return GalleryResource::collection(
            Gallery::query()->select(['id', 'image', 'caption', 'title', 'alt_text', 'width', 'height', 'size', 'created_at', 'agency_id', 'mobile_thumbnail','full_path'])
                ->where('user_id', auth()->id())
                ->where('agency_id', userAgency('id'))
                ->get()
        );
    }

    public function getImagesForGallery(Request $request)
    {
        $filter = $request->filter;
        $query = Gallery::query();
        $query->select(['id', 'image', 'caption', 'title', 'alt_text', 'width', 'height', 'size', 'created_at', 'thumbnail', 'mobile_thumbnail','full_path']);
        $query->where('user_id', auth()->id());
        $query->where('agency_id', userAgency('id'));
        $query->orderBy('id', 'desc');
        if (!blank($filter)) {
            $query->where(function ($q) use ($filter) {
                $q->where('title', 'like', '%' . $filter . '%')
                    ->orWhere('alt_text', 'like', '%' . $filter . '%')
                    ->orWhere('caption', 'like', '%' . $filter . '%');
            });
        }
        $result = $query->get();
        return GalleryResource::collection($result);
    }

    public function deleteImage($id): JsonResponse
    {
        Gallery::where('user_id', auth()->id())->where('agency_id', userAgency('id'))->where('id', $id)->first()->delete();
        return ApiResponse::noContent(200);
    }
    public function deletegalleryableImage($id): JsonResponse
    {
        if ($galleryable = Galleryable::find($id)) {
            $galleryable->delete();
        }
        return ApiResponse::noContent();
    }

    public function updateImageInfo(GalleryInfoRequest $request, $id): JsonResponse
    {
        Gallery::query()->where('user_id', auth()->id())->where('agency_id', userAgency('id'))->where('id', $id)->update([
            'title' => $request->title,
            'caption' => $request->caption,
            'alt_text' => $request->alt_text,
        ]);

        return ApiResponse::success([], "Image information updated");
    }

    public function deleteSelectedImages(Request $request): JsonResponse
    {
        try {
            $galleries = Gallery::where('user_id', auth()->id())->where('agency_id', userAgency('id'))->whereIn('id', $request->image_ids)->get();
            foreach ($galleries as $gallery) {
                $gallery->delete();
            }
            return ApiResponse::success([], "Images deleted successfully");
        } catch (\Exception $e) {
            return ApiResponse::error([], "Could not delete images");
        }
    }

    public function generateThumbnail(): JsonResponse
    {
        // Get all gallery images
        $gallery = Gallery::get();
        File::deleteDirectory('storage/thumbnails');
        mkdir('storage/thumbnails');
        foreach ($gallery as $image) {
            $fileLocation = 'storage/' . storageOrigin('gallery', auth()->user()->id) . '/' . $image->image;
            if (file_exists($fileLocation)) {
                $file = file_get_contents($fileLocation);
                $manager = new ImageManager(new Driver());
                $thumbnailImage = $manager->read($file);
                $thumbnailImage->scale(width: 200);
                $thumbnailPath = 'storage/thumbnails/' . $image->image;
                $thumbnailImage->save($thumbnailPath);

                $image->thumbnail = $thumbnailPath;
            } else {
                $image->thumbnail = null;
            }
            $image->save();
        }
        return ApiResponse::success([], "Thumbnail generated successfully");
    }

    public function generateMissingThumbnail()
    {
        // Get all gallery images
        $gallery = Gallery::get();
        foreach ($gallery as $image) {
            $fileLocation = 'storage/' . storageOrigin('gallery', $image->user_id) . '/' . $image->image;
            if(!$image->thumbnail){
                if (file_exists($fileLocation)) {
                    $file = file_get_contents($fileLocation);
                    $manager = new ImageManager(new Driver());
                    $thumbnailImage = $manager->read($file);
                    $thumbnailImage->scale(width: 300);
                    $thumbnailPath = 'storage/thumbnails/' . $image->image;
                    $thumbnailImage->save($thumbnailPath);
                    $image->thumbnail = $thumbnailPath;
                } else {
                    $image->thumbnail = null;
                }
                $image->save();
            }
            if (file_exists($fileLocation)) {
                if (file_exists('storage/mobile-thumbnails/' . $image->image)) {
                    unlink('storage/mobile-thumbnails/' . $image->image);
                }
                $file = file_get_contents($fileLocation);
                $manager = new ImageManager(new Driver());
                $thumbnailImage = $manager->read($file);
                $targetWidth = 500;
                $targetHeight = 375;
                $thumbnailImage->resize($targetWidth, $targetHeight, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                $cropX = ($thumbnailImage->width() - $targetWidth) / 2;
                $cropY = ($thumbnailImage->height() - $targetHeight) / 2;

                // Crop the image to the exact target size
                $thumbnailImage->crop($targetWidth, $targetHeight, (int)$cropX, (int)$cropY);
                $thumbnailPath = 'storage/mobile-thumbnails/' . $image->image;
                $thumbnailImage->save($thumbnailPath);

                $image->mobile_thumbnail = $thumbnailPath;
            } else {
                $image->mobile_thumbnail = null;
            }
            $image->save();
        }
        return ApiResponse::success([], "Missing Thumbnail generated successfully");
    }
}
