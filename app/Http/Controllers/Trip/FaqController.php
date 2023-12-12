<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\FaqRequest;
use App\Models\TripFaq;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'faqs' => TripFaq::query()
                ->select(['title', 'description'])
                ->whereTripId(request('trip_id'))
                ->latest()
                ->get()
        ], 'Faq fetched successfully');
    }

    public function store(FaqRequest $request): JsonResponse
    {
        TripFaq::create($request->validated());

        return ApiResponse::created('Faq created successfully');
    }

    public function update(FaqRequest $request, TripFaq $faq): JsonResponse
    {
        $faq->update($request->validated());

        return ApiResponse::created('Faq updated successfully', Response::HTTP_OK);
    }

    public function destroy(TripFaq $faq): JsonResponse
    {
        $faq->delete();

        return ApiResponse::noContent();
    }
}
