<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CustomTourCategory;
use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class CustomTourCategoryController extends Controller
{
    public function index()
{
    try {
        $categories = CustomTourCategory::where('agency_id', userAgency('id'))
            ->orderBy('order')
            ->get();
            
        return ApiResponse::success($categories);
    } catch (\Exception $e) {
        return ApiResponse::error([], 'Failed to fetch categories');
    }
}

 
public function store(Request $request)
{
    $request->validate([
        'categories' => 'required|array',
        'categories.*.title' => 'required|string|max:255',
        'categories.*.order' => 'nullable|integer'
    ]);

    try {
        DB::beginTransaction();

        // Delete existing categories
        CustomTourCategory::where('agency_id', userAgency('id'))->delete();

        // Create new categories
        $newCategories = collect($request->categories)->map(function ($category, $index) {
            return CustomTourCategory::create([
                'title' => $category['title'],
                'order' => $category['order'] ?? $index,
                'agency_id' => userAgency('id')
            ]);
        });

        DB::commit();
        
        // Return the newly created categories
        return ApiResponse::success($newCategories, 'Categories updated successfully');
    } catch (\Exception $e) {
        DB::rollBack();
        return ApiResponse::error([], 'Failed to update categories: ' . $e->getMessage());
    }
}
}