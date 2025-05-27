<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\Tour\TourCategoryResource;
use App\Models\CustomTourCategory;
use App\Models\CustomTourSubCategory;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CustomTourCategoryController extends Controller
{
    public function index()
    {
        try {
            $categories = CustomTourCategory::userAgency()->orderBy('order')->select('id', 'title', 'icon', 'slug')->get();
            return ApiResponse::success($categories);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'Failed to fetch categories');
        }
    }

    public function lists()
    {
        $categories = CustomTourCategory::userAgency()->with(['subCategories' => function ($query) {
            $query->orderBy('order');
        }])->get();
        $categories = TourCategoryResource::collection($categories)->resolve();
        return ApiResponse::success($categories);
    }

    public function show($slug)
    {
        $category = CustomTourCategory::userAgency()->with(['subCategories' => function ($query) {
            $query->orderBy('order');
        }])->where('slug', $slug)->first();
        if (!$category) {
            return ApiResponse::error([], 'Category not found');
        }
        $category = TourCategoryResource::collection([$category])->resolve();
        return ApiResponse::successObject($category[0]);
    }


    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $category = CustomTourCategory::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'icon' => $request->icon,
                'agency_id' => userAgency('id'),
                'order' => CustomTourCategory::max('order') + 1
            ]);
            $category->subCategories()->createMany($request->subCategories);
            DB::commit();
            return ApiResponse::successObject($category, 'Category created successfully');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
            return ApiResponse::error([], 'Failed to create category');
        }
    }

    public function arrange(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->categories as $index => $category) {
                CustomTourCategory::where('id', $category['id'])->update(['order' => $index + 1]);
            }
            DB::commit();
            return ApiResponse::success([], 'Categories arranged successfully');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
            return ApiResponse::error([], 'Failed to arrange categories');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $category = CustomTourCategory::userAgency()->find($id);
            if (!$category) {
                return ApiResponse::error([], 'Category not found');
            }
            $category->update([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'icon' => $request->icon,
            ]);
            foreach ($request->subCategories as $index => $subCategory) {
                CustomTourSubCategory::updateOrCreate([
                    'id' => $subCategory['id'],
                    'custom_tour_category_id' => $category->id,
                ], [
                    'title' => $subCategory['title'],
                    'order' => $subCategory['order'] ?? $index + 1,
                ]);
            }
            return ApiResponse::successObject($category, 'Category updated successfully');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'Failed to update category');
        }
    }

    public function destroy($id)
    {
        try {
            $category = CustomTourCategory::userAgency()->find($id);
            if (!$category) {
                return ApiResponse::error([], 'Category not found');
            }
            $category->delete();
            return ApiResponse::success([], 'Category deleted successfully');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'Failed to delete category');
        }
    }

    public function subCategoryDestroy($id)
    {
        try {
            $subCategory = CustomTourSubCategory::whereHas('customTourCategory', function ($query) {
                $query->userAgency();
            })->find($id);
            if (!$subCategory) {
                return ApiResponse::error([], 'Sub category not found');
            }
            $subCategory->delete();
            return ApiResponse::success([], 'Sub category deleted successfully');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'Failed to delete sub category');
        }
    }
}
