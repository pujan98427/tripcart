<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TourTabs;
use App\Response\ApiResponse;
use App\Http\Resources\Tour\TourTabResource;
use App\Http\Requests\Tour\TourTabRequest;
use App\Http\Resources\Tour\CustomTourSettingResource;
use App\Models\CustomTourTab;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class GlobalTourTabController extends Controller
{
    /**
     * Display a listing of the tour tabs.
     */
    public function index()
    {
        $tourTabs = TourTabs::where('agency_id', userAgency('id'))->orderBy('order')->get();
        return ApiResponse::successObject(TourTabResource::collection($tourTabs), 'Tour tabs loaded successfully');
    }

    /**
     * Store or update tour tabs.
     */
    public function store(TourTabRequest $request)
    {
        $agencyId = userAgency('id');
        $tabs = $request->validated()['tabs'];

        foreach ($tabs as $index => $tab) {
            $slug = $tab['slug'] ?: Str::slug($tab['name']);
            
            TourTabs::updateOrCreate(
                [
                    'slug' => $slug,
                    'agency_id' => $agencyId
                ],
                [
                    'name' => $tab['name'],
                    'order' => $index + 1,
                    'status' => $tab['status'] ?? true,
                    'target_id' => $tab['target_id'] ?? $slug . '-' . rand(0, 99999),
                ]
            );
        }

        return ApiResponse::created('Tour tabs created successfully');
    }

    /**
     * Remove the specified tour tab.
     */
    public function destroy(string $slug)
    {
        try {
            $tourTab = TourTabs::where('slug', $slug)
                ->where('agency_id', userAgency('id'))
                ->first();

            if (!$tourTab) {
                return ApiResponse::error([], 'Tour tab not found', Response::HTTP_NOT_FOUND);
            }
            CustomTourTab::where('tour_tab_id', $tourTab->id)->delete();
            $tourTab->delete();
            return ApiResponse::created('Tour tab deleted successfully', Response::HTTP_OK);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') { // SQLSTATE code for foreign key constraint violation
                return ApiResponse::error([], 'This tour tab cannot be deleted because it is associated with other records.', Response::HTTP_CONFLICT);
            }
            return ApiResponse::error([], 'An error occurred while deleting the tour tab', Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            return ApiResponse::error([], 'An error occurred while deleting the tour tab', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getTourExtraTabs()
    {
        $tourTabs = TourTabs::where('agency_id', userAgency('id'))->where(['status'=> true,'is_default'=> false])->orderBy('order')->get();
        return ApiResponse::successObject(CustomTourSettingResource::collection($tourTabs), 'Tour tabs loaded successfully');
    }
}
