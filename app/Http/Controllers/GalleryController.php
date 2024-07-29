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

class GalleryController extends Controller
{
    public function uploadImage(ImageGalleryRequest $request): JsonResponse
    {
        if ($request->hasfile('images')) {
            $image = GalleryService::storeBlobImages($request);
            return ApiResponse::successObject(new GalleryResource($image), 'Files uploaded successfully.');
        }
        return ApiResponse::error([], 'Could not upload files.');
    }

    public function getImages(): AnonymousResourceCollection
    {
        return GalleryResource::collection(
            Gallery::query()->select(['id', 'image','caption','title','alt_text','width','height','size','created_at', 'agency_id'])
                ->where('user_id', auth()->id())
                ->where('agency_id', userAgency('id'))
                ->get()
        );
    }

    public function getImagesForGallery(Request $request)
    {
        $filter = $request->filter;
        $query = Gallery::query();
        $query->select(['id', 'image','caption','title','alt_text','width','height','size','created_at', 'thumbnail']);
        $query->where('user_id', auth()->id());
        $query->orderBy('id', 'desc');
        if (!blank($filter)){
            $query->where(function($q) use($filter){
                $q->where('title','like','%' . $filter . '%')
                    ->orWhere('alt_text','like','%' . $filter . '%')
                    ->orWhere('caption','like','%' . $filter . '%');
            });
        }
        $result = $query->get();
        return GalleryResource::collection($result);
    }

    public function deleteImage($id): JsonResponse
    {
        Gallery::where('user_id', auth()->id())->where('agency_id', userAgency('id'))->where('id', $id)->first()->delete();
        return ApiResponse::noContent();
    }
    public function deletegalleryableImage($id): JsonResponse
    {
        if($galleryable = Galleryable::find($id)){
            $galleryable->delete();
        }
        return ApiResponse::noContent();
    }

    public function updateImageInfo(GalleryInfoRequest $request, $id): JsonResponse
    {
        Gallery::query()->where('user_id', auth()->id())->where('agency_id', userAgency('id'))->where('id', $id)->update([
            'title' => $request->title,
            'caption' => $request->caption,
            'alt_text'=>$request->alt_text,
        ]);

        return ApiResponse::success([], "Image information updated");
    }

    public function deleteSelectedImages(Request $request): JsonResponse
    {
        try{
            $galleries = Gallery::where('user_id', auth()->id())->where('agency_id', userAgency('id'))->whereIn('id', $request->image_ids)->get();
            foreach ($galleries as $gallery){
                $gallery->delete();
            }
            return ApiResponse::success([], "Images deleted successfully");
        }catch (\Exception $e){
            return ApiResponse::error([], "Could not delete images");
        }
    }
}
