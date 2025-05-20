<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReusableBlockRequest;
use App\Http\Resources\ReusableBlockResource;
use App\Models\BlogPage;
use App\Models\Galleryable;
use App\Models\ReusableBlock;
use App\Response\ApiResponse;
use App\Services\Feature\BulkImportRedirectionService;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReusableBlockController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ReusableBlockResource::collection(ReusableBlock::filteredReusableBlockList());
    }

    public function getReusableBlocks()
    {
        $reusableBlocks = ReusableBlock::query()
            ->where('agency_id', userAgency('id'))
            ->where('published', true)
            ->get();

        return ApiResponse::successObject($reusableBlocks);
    }

    public function store(ReusableBlockRequest $request): JsonResponse
    {
        $validatedData                 = $request->validated();
        $validatedData["agency_id"]    = userAgency('id');
        try {
            DB::beginTransaction();
            $reusableBlock = ReusableBlock::create($validatedData);

            DB::commit();

            return ApiResponse::success([
                'id'    => $reusableBlock->id,
                'label' => $reusableBlock->title,
            ], 'Created successfully');

        } catch (\Exception $exception) {
            DB::rollBack();
            return ApiResponse::error([], 'Error Occurred, try system admin.');
        }
    }

    public function show(string $slug, CustomFormService $customFormService): JsonResponse
    {
        $reusableBlock = ReusableBlock::query()
            ->whereSlug($slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        $reusableBlock->content = $customFormService->decodeDescription(data_get($reusableBlock, 'content'));
        return ApiResponse::successObject(new ReusableBlockResource($reusableBlock));
    }

    public function update(ReusableBlockRequest $request, string $slug): JsonResponse
    {
        $reusableBlock                   = ReusableBlock::whereSlug($slug)->where('agency_id', userAgency('id'))->first();
        $validatedData              = $request->validated();
        // Create redirection if the slug is changed
        if ($reusableBlock && $reusableBlock->slug != $validatedData['slug']) {
            BulkImportRedirectionService::addNewRediretcion($reusableBlock->slug, $validatedData['slug']);
        }
        $reusableBlock->update($validatedData);

        return ApiResponse::success(['page' => $reusableBlock], 'Blog page updated successfully');
    }

    public function clone(Request $request)
    {
        $oldBlogReusableBlock = ReusableBlock::query()
            ->where('agency_id', userAgency('id'))
            ->whereSlug($request["slug"])
            ->first();
        if ($oldBlogReusableBlock) {
            try {
                DB::beginTransaction();
                $reusableBlock = $oldBlogReusableBlock->replicate()->fill([
                    "title"     => $oldBlogReusableBlock->title . " Copy",
                    "slug"      => Str::slugify(ReusableBlock::class, $oldBlogReusableBlock->title),
                    "published" => false,
                ]);
                $reusableBlock->save();

                DB::commit();

                return ApiResponse::success([], 'Cloned successfully!!!');

            } catch (\Exception $e) {
                DB::rollBack();
            }

        }

        return ApiResponse::error([], 'Could not clone!!!');
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($reusableBlock = ReusableBlock::whereSlug($slug)->where('agency_id', userAgency('id'))->first()) {

            $reusableBlock->delete();
        }

        return ApiResponse::noContent();
    }

    public function deleteSelectedReusableBlocks(Request $request): JsonResponse
    {
        $agency = userAgency();
        ReusableBlock::whereIn('slug', $request->reusable_blocks_slugs)->where('agency_id', $agency->id)->delete();

        return ApiResponse::noContent();
    }
}
