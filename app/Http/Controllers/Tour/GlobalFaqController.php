<?php

namespace App\Http\Controllers\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\GlobalFaqRequest;
use App\Http\Resources\Tour\GlobalFaqResource;
use App\Models\Faq;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Symfony\Component\HttpFoundation\Response;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GlobalFaqController extends Controller
{
    public function index()
    {
        try {
            $faqs = Faq::select('id', 'title', 'description','order')->where(['agency_id'=> userAgency('id'), 'type' => 'global-faq'])->orderBy('order')->get();
            $faqs = GlobalFaqResource::collection($faqs)->resolve();
            return ApiResponse::success($faqs, "Global FAQ data fetched successfully.", Response::HTTP_OK);
        } catch (\Exception $e) {
            Log::error('Failed to fetch global FAQ data: ' . $e->getMessage());
            return ApiResponse::error([], 'Failed to fetch global FAQ data.');
        }
    }

    public function store(GlobalFaqRequest $request)
    {
        try {
            return DB::transaction(function() use ($request) {
                $agency = userAgency();
                if (isset($request->faqs) && is_array($request->faqs)) {
                    foreach ($request->faqs as $index => $faqData) {
                        Faq::updateOrCreate(
                            [
                                'id' => $faqData['id'] ?? null,
                                'agency_id' => $agency->id,
                            ],
                            [
                                'title' => $faqData['question'],
                                'description' => isset($faqData['answer']) ? json_encode($faqData['answer']) : null,
                                'type' => 'global-faq',
                                'order' => $index + 1,
                                'user_id' => $agency->user_id,
                            ]
                        );
                    }
                }                
                return ApiResponse::success([], "Global FAQ saved successfully.", Response::HTTP_OK);
            });
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $faqDeleted = Faq::userAgency()->globalFaq()->where('id', $id)->delete();

            if ($faqDeleted) {
                return ApiResponse::success([], "Global FAQ deleted successfully.", Response::HTTP_OK);
            } else {
                return ApiResponse::error([], "Global FAQ not found.", Response::HTTP_NOT_FOUND);
            }
        } catch (Exception $e) {
            Log::error('Failed to delete global FAQ: ' . $e->getMessage());
            return ApiResponse::error([], 'Failed to delete global FAQ.');
        }
    }    
}
