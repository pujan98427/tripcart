<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\FaqRequest;
use App\Http\Resources\Tour\TourFaqResource;
use App\Models\Faq;
use App\Models\Trip;
use App\Models\TripFaq;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class FaqController extends Controller
{
    public function index(string $slug)
    {
        $trip = Trip::with(['faqs.faqable'])
            ->where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->where('initial_factory', false)
            ->first(['id', 'faq_section_title']);

        if (!$trip) {
            return response()->json(['error' => 'Trip not found'], 404);
        }

        return response()->json([
            'title' => $trip->faq_section_title,
            'faqs'  => TourFaqResource::collection($trip->faqs)->resolve(),
        ]);
    }

    public function store(string $slug, FaqRequest $request): JsonResponse
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            ApiResponse::error([], 'Tour not found', Response::HTTP_NOT_FOUND);
        }
        updatePublishedOn($request->has('published_on') ? $request->published_on : '', $trip->id);
        try {
            DB::beginTransaction();

            $faqs = $trip->faqs()->get();

            $faqs->each(function ($faq) {
                $faq->faqable_type::where('id', $faq->id)->delete();
                $faq->delete();
            });

            $index = 1;
            foreach ($request->faqs as $faq) {
                $persistedFaq = Faq::create([
                    'title' => $faq['title'],
                    'description' => in_array($faq['description'], [null, '']) ? null : json_encode($faq['description']),
                    'agency_id' => userAgency('id'),
                    'type' => $faq['type'],
                    'user_id' => auth()->id(),
                ]);

                TripFaq::create([
                    'trip_id' => $trip->id,
                    'faqable_type' => Faq::class,
                    'faqable_id' => $persistedFaq->id,
                    'order' => $index
                ]);
                $index++;
            }

            $trip->faq_section_title = $request->title;
            $trip->is_published = booleanValToNum($request->is_published);
            $trip->save();
            DB::commit();

            return ApiResponse::created('Created successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return ApiResponse::error(message: 'Unable to save/update trip faqs.', statusCode: 400);
        }
    }

    public function update(FaqRequest $request, TripFaq $faq): JsonResponse
    {
        $faq->update($request->validated());

        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy(TripFaq $faq): JsonResponse
    {
        $faq->delete();

        return ApiResponse::noContent();
    }
}
