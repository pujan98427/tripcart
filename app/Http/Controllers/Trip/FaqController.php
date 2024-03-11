<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\FaqRequest;
use App\Models\Faq;
use App\Models\Trip;
use App\Models\TripFaq;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class FaqController extends Controller
{
    public function index(string $slug)
    {
        $trip = Trip::with('faqs')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->where('initial_factory', 0)
            ->first('id');

        $faqs = collect();

        $trip->faqs->each(function ($tripFaq) use (&$faqs) {
            $faq = $tripFaq->faqable_type::where('id', $tripFaq->faqable_id)->first();

            $faqs->push([
                'title' => $faq->title,
                'description' => json_decode($faq->description),
                'type' => $faq->type
            ]);
        });

        return response()->json([
            'faqs' => $faqs,
            'title' => $trip->faqs->count() ? $trip->faqs[0]->section_title : ""
        ], 200);
    }

    public function store(string $slug, FaqRequest $request): JsonResponse
    {
        $trip = Trip::where('slug', $slug)->first();

        if (!$trip) {
            ApiResponse::error([], 'Trip not found', Response::HTTP_NOT_FOUND);
        }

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
                'type' => $faq['type'],
                'user_id' => auth()->id()
            ]);

            TripFaq::create([
                'trip_id' => $trip->id,
                'faqable_type' => Faq::class,
                'faqable_id' => $persistedFaq->id,
                'section_title' => $request->title,
                'order' => $index
            ]);
            $index++;
        }


        return ApiResponse::created('Created successfully');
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
